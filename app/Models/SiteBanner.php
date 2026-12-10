<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class SiteBanner extends Model
{
    protected $table = 'site_banners';

    protected $fillable = [
        'image',
        'small_text',
        'title',
        'message',
        'description',
        'button_text',
        'button_link',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /* Banner gốc dùng khi chưa có banner nào đang bật */
    public const DEFAULT_IMAGE = 'images/banner2.jpg';

    public const DEFAULTS = [
        'image'       => self::DEFAULT_IMAGE,
        'small_text'  => 'WELCOME TO',
        'title'       => 'AURA FLORIST',
        'message'     => 'Nơi những đóa hoa kể chuyện yêu thương',
        'description' => 'Những thiết kế hoa tinh tế, được tạo nên để lưu giữ những khoảnh khắc đẹp và gửi trao những cảm xúc chân thành.',
        'button_text' => 'KHÁM PHÁ BỘ SƯU TẬP',
    ];

    /* Các banner hiển thị trên trang chủ (theo thứ tự); rỗng thì dùng banner gốc */
    public static function forHome(): Collection
    {
        $banners = static::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return $banners->isNotEmpty() ? $banners : collect([new static(self::DEFAULTS)]);
    }

    public function getImageUrlAttribute(): string
    {
        return asset($this->image ?: self::DEFAULT_IMAGE);
    }
}