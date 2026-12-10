<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\SiteBanner;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class AdminContentController extends Controller
{
    /* Trang Quản lý nội dung: tab Banner + tab Lời nhắn khách hàng */
    public function index(Request $request)
    {
        $banners = SiteBanner::orderBy('sort_order')->orderBy('id')->get();
        $status = $request->get('status');

        $messages = ContactMessage::query()
            ->when($status === 'new', fn ($q) => $q->whereNull('contacted_at'))
            ->when($status === 'contacted', fn ($q) => $q->whereNotNull('contacted_at'))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $newCount = ContactMessage::whereNull('contacted_at')->count();
        $tab = $request->get('tab', 'banner');

        return view('admin.content.index', compact('banners', 'messages', 'newCount', 'status', 'tab'));
    }

    /* ==================== BANNER ==================== */

    /* Thêm banner mới */
    public function storeBanner(Request $request)
    {
        $validated = $request->validate($this->bannerRules(true), $this->bannerMessages());

        $banner = new SiteBanner();
        $banner->fill($this->bannerData($request, $validated));
        $banner->image = $this->saveImage($request->file('image'));
        $banner->save();

        return redirect()->route('admin.content.index', ['tab' => 'banner'])
            ->with('success', 'Đã thêm banner mới.');
    }

    /* Sửa banner */
    public function updateBanner(Request $request, $id)
    {
        $banner = SiteBanner::findOrFail($id);
        $validated = $request->validate($this->bannerRules(false), $this->bannerMessages());

        $banner->fill($this->bannerData($request, $validated));

        if ($request->hasFile('image')) {
            $this->deleteCustomImage($banner);
            $banner->image = $this->saveImage($request->file('image'));
        }

        $banner->save();

        return redirect()->route('admin.content.index', ['tab' => 'banner'])
            ->with('success', 'Đã cập nhật banner.');
    }

    /* Bật / tắt hiển thị banner trên trang chủ */
    public function toggleBanner($id)
    {
        $banner = SiteBanner::findOrFail($id);
        $banner->is_active = !$banner->is_active;
        $banner->save();

        return redirect()->route('admin.content.index', ['tab' => 'banner'])
            ->with('success', $banner->is_active ? 'Banner đã được bật hiển thị.' : 'Banner đã được ẩn khỏi trang chủ.');
    }

    /* Xóa banner */
    public function destroyBanner($id)
    {
        $banner = SiteBanner::findOrFail($id);
        $this->deleteCustomImage($banner);
        $banner->delete();

        return redirect()->route('admin.content.index', ['tab' => 'banner'])
            ->with('success', 'Đã xóa banner.');
    }

    /* ==================== LỜI NHẮN KHÁCH HÀNG ==================== */

    /* Đánh dấu đã liên hệ lại với khách */
    public function markContacted($id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->contacted_at = now();
        $message->save();

        return redirect()->route('admin.content.index', ['tab' => 'messages'])
            ->with('success', 'Đã đánh dấu liên hệ với khách hàng ' . $message->name . '.');
    }

    /* Xóa lời nhắn */
    public function destroyMessage($id)
    {
        ContactMessage::findOrFail($id)->delete();

        return redirect()->route('admin.content.index', ['tab' => 'messages'])
            ->with('success', 'Đã xóa lời nhắn.');
    }

    /* ==================== HÀM PHỤ ==================== */

    private function bannerRules(bool $imageRequired): array
    {
        return [
            'image'       => ($imageRequired ? 'required' : 'nullable') . '|image|mimes:jpeg,png,jpg,webp|max:5120',
            'small_text'  => 'nullable|string|max:100',
            'title'       => 'required|string|max:100',
            'message'     => 'nullable|string|max:200',
            'description' => 'nullable|string|max:500',
            'button_text' => 'required|string|max:60',
            'button_link' => ['nullable', 'string', 'max:255', 'regex:/^(\/|https?:\/\/)/'],
            'sort_order'  => 'nullable|integer|min:0|max:9999',
        ];
    }

    private function bannerMessages(): array
    {
        return [
            'image.required'       => 'Vui lòng chọn ảnh cho banner.',
            'image.image'          => 'File tải lên phải là hình ảnh.',
            'image.mimes'          => 'Ảnh banner chỉ chấp nhận định dạng jpeg, png, jpg, webp.',
            'image.max'            => 'Ảnh banner không được lớn hơn 5MB.',
            'title.required'       => 'Vui lòng nhập tiêu đề banner.',
            'button_text.required' => 'Vui lòng nhập chữ trên nút bấm.',
            'button_link.regex'    => 'Đường dẫn nút bấm phải bắt đầu bằng / hoặc http(s)://',
            'sort_order.integer'   => 'Thứ tự phải là số nguyên.',
        ];
    }

    private function bannerData(Request $request, array $validated): array
    {
        return [
            'small_text'  => $validated['small_text'] ?? null,
            'title'       => $validated['title'],
            'message'     => $validated['message'] ?? null,
            'description' => $validated['description'] ?? null,
            'button_text' => $validated['button_text'],
            'button_link' => $validated['button_link'] ?? null,
            'sort_order'  => $validated['sort_order'] ?? ((int) SiteBanner::max('sort_order') + 1),
            'is_active'   => $request->boolean('is_active'),
        ];
    }

    private function saveImage(UploadedFile $file): string
    {
        $imageName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images/banners'), $imageName);

        return 'images/banners/' . $imageName;
    }

    /* Chỉ xóa ảnh do admin upload (nằm trong images/banners), không xóa ảnh gốc của dự án */
    private function deleteCustomImage(SiteBanner $banner): void
    {
        if ($banner->image && str_starts_with($banner->image, 'images/banners/')) {
            $path = public_path($banner->image);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}