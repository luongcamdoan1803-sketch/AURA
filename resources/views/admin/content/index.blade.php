@extends('admin.layouts.app')

@section('title', 'Quản lý Nội dung')
@section('header_title', 'Quản lý Nội dung')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1" style="color: var(--aura-primary-dark); font-family: var(--aura-font-serif);">Quản lý Nội dung</h4>
    <p class="text-muted small mb-0">Quản lý banner trang chủ và xem lời nhắn khách hàng gửi từ trang Liên hệ</p>
</div>

<ul class="nav nav-tabs aura-tabs mb-4" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $tab !== 'messages' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tabBanner" type="button" role="tab">
            <i class="fa-solid fa-image me-2"></i>Banner trang chủ
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $tab === 'messages' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tabMessages" type="button" role="tab">
            <i class="fa-solid fa-envelope me-2"></i>Lời nhắn khách hàng
            @if($newCount > 0)
                <span class="badge bg-danger rounded-pill ms-1">{{ $newCount }}</span>
            @endif
        </button>
    </li>
</ul>

<div class="tab-content">

    {{-- ================= TAB 1: DANH SÁCH BANNER ================= --}}
    <div class="tab-pane fade {{ $tab !== 'messages' ? 'show active' : '' }}" id="tabBanner" role="tabpanel">

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <p class="text-muted small mb-0">
                Banner đang bật sẽ hiển thị trên trang chủ theo thứ tự. Có nhiều banner đang bật thì trang chủ tự chạy slider.
            </p>
            <button type="button" class="btn btn-aura shadow-sm" data-bs-toggle="modal" data-bs-target="#createBannerModal">
                <i class="fa-solid fa-plus"></i>
                <span>Thêm banner mới</span>
            </button>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h5 class="admin-card-title">
                    <i class="fa-solid fa-images me-2 text-muted"></i>Danh sách banner ({{ $banners->count() }})
                </h5>
            </div>
            <div class="admin-card-body p-0">
                <div class="admin-table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th style="width: 80px;">Thứ tự</th>
                                <th>Ảnh</th>
                                <th>Nội dung</th>
                                <th>Trạng thái</th>
                                <th style="width: 170px;" class="text-end">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($banners as $b)
                                <tr>
                                    <td class="text-muted fw-semibold">{{ $b->sort_order }}</td>
                                    <td><img src="{{ $b->image_url }}" alt="{{ $b->title }}" class="banner-thumb"></td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $b->title }}</div>
                                        @if($b->message)
                                            <div class="text-muted small">{{ \Illuminate\Support\Str::limit($b->message, 70) }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($b->is_active)
                                            <span class="status-badge status-completed">
                                                <i class="fa-solid fa-eye"></i>Đang hiển thị
                                            </span>
                                        @else
                                            <span class="status-badge status-hidden">
                                                <i class="fa-solid fa-eye-slash"></i>Đang ẩn
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <form action="{{ route('admin.content.banners.toggle', $b->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                        title="{{ $b->is_active ? 'Ẩn banner' : 'Hiển thị banner' }}">
                                                    <i class="fa-solid {{ $b->is_active ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                                </button>
                                            </form>
                                            <button type="button" class="btn btn-sm btn-outline-secondary" title="Chỉnh sửa"
                                                    data-bs-toggle="modal" data-bs-target="#editBannerModal{{ $b->id }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <form action="{{ route('admin.content.banners.destroy', $b->id) }}" method="POST"
                                                  onsubmit="return confirm('Xóa banner này?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-image fs-1 mb-3 text-secondary d-block"></i>
                                        Chưa có banner nào. Trang chủ đang dùng banner mặc định.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- MODAL THÊM BANNER --}}
        <div class="modal fade" id="createBannerModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header" style="background-color: var(--aura-section); border-bottom: 1px solid var(--aura-border);">
                        <h5 class="modal-title fw-bold" style="color: var(--aura-primary-dark); font-family: var(--aura-font-serif);">Thêm Banner Mới</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    @include('admin.content._banner_form', [
                        'banner' => null,
                        'isEdit' => false,
                        'formAction' => route('admin.content.banners.store'),
                    ])
                </div>
            </div>
        </div>

        {{-- MODAL SỬA BANNER --}}
        @foreach($banners as $b)
            <div class="modal fade" id="editBannerModal{{ $b->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-header" style="background-color: var(--aura-section); border-bottom: 1px solid var(--aura-border);">
                            <h5 class="modal-title fw-bold" style="color: var(--aura-primary-dark); font-family: var(--aura-font-serif);">Cập nhật Banner</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        @include('admin.content._banner_form', [
                            'banner' => $b,
                            'isEdit' => true,
                            'formAction' => route('admin.content.banners.update', $b->id),
                        ])
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ================= TAB 2: LỜI NHẮN KHÁCH HÀNG ================= --}}
    <div class="tab-pane fade {{ $tab === 'messages' ? 'show active' : '' }}" id="tabMessages" role="tabpanel">

        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('admin.content.index', ['tab' => 'messages']) }}"
               class="btn btn-sm {{ !$status ? 'btn-aura' : 'btn-aura-outline' }}">Tất cả</a>
            <a href="{{ route('admin.content.index', ['tab' => 'messages', 'status' => 'new']) }}"
               class="btn btn-sm {{ $status === 'new' ? 'btn-aura' : 'btn-aura-outline' }}">Chưa liên hệ</a>
            <a href="{{ route('admin.content.index', ['tab' => 'messages', 'status' => 'contacted']) }}"
               class="btn btn-sm {{ $status === 'contacted' ? 'btn-aura' : 'btn-aura-outline' }}">Đã liên hệ</a>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h5 class="admin-card-title">
                    <i class="fa-solid fa-envelope-open-text me-2 text-muted"></i>Lời nhắn từ khách hàng ({{ $messages->total() }})
                </h5>
            </div>
            <div class="admin-card-body p-0">
                <div class="admin-table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Khách hàng</th>
                                <th>Số điện thoại</th>
                                <th>Cần hỗ trợ về</th>
                                <th>Lời nhắn</th>
                                <th>Thời gian</th>
                                <th>Trạng thái</th>
                                <th style="width: 150px;" class="text-end">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($messages as $msg)
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $msg->name }}</div>
                                        <div class="text-muted small">{{ $msg->email }}</div>
                                    </td>
                                    <td>{{ $msg->phone ?: '—' }}</td>
                                    <td>{{ $msg->subject_label }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($msg->message, 60) }}</td>
                                    <td class="text-muted small">{{ $msg->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if($msg->contacted_at)
                                            <span class="status-badge status-completed">
                                                <i class="fa-solid fa-circle-check"></i>Đã liên hệ
                                            </span>
                                        @else
                                            <span class="status-badge status-pending">
                                                <i class="fa-solid fa-clock"></i>Chưa liên hệ
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <button type="button" class="btn btn-sm btn-aura"
                                                    data-bs-toggle="modal" data-bs-target="#messageModal{{ $msg->id }}">
                                                <i class="fa-solid fa-paper-plane"></i>
                                                <span>Liên hệ</span>
                                            </button>
                                            <form action="{{ route('admin.content.messages.destroy', $msg->id) }}" method="POST"
                                                  onsubmit="return confirm('Xóa lời nhắn của khách hàng {{ addslashes($msg->name) }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-inbox fs-1 mb-3 text-secondary d-block"></i>
                                        Chưa có lời nhắn nào từ khách hàng.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($messages->hasPages())
                <div class="admin-card-footer p-3 border-top d-flex justify-content-end" style="background-color: var(--aura-bg);">
                    {{ $messages->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

        {{-- MODAL CHI TIẾT + LIÊN HỆ --}}
        @foreach($messages as $msg)
            <div class="modal fade" id="messageModal{{ $msg->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-header" style="background-color: var(--aura-section); border-bottom: 1px solid var(--aura-border);">
                            <h5 class="modal-title fw-bold" style="color: var(--aura-primary-dark); font-family: var(--aura-font-serif);">
                                Lời nhắn từ {{ $msg->name }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="row mb-3">
                                <div class="col-md-6 mb-2">
                                    <div class="text-muted small">Email</div>
                                    <div class="fw-semibold">{{ $msg->email }}</div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="text-muted small">Số điện thoại</div>
                                    <div class="fw-semibold">{{ $msg->phone ?: 'Không cung cấp' }}</div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="text-muted small">Cần hỗ trợ về</div>
                                    <div class="fw-semibold">{{ $msg->subject_label }}</div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="text-muted small">Gửi lúc</div>
                                    <div class="fw-semibold">{{ $msg->created_at->format('d/m/Y H:i') }}</div>
                                </div>
                            </div>
                            <div class="text-muted small mb-1">Nội dung lời nhắn</div>
                            <div class="message-text-box">{!! nl2br(e($msg->message)) !!}</div>

                            @if($msg->contacted_at)
                                <div class="mt-3 small text-success">
                                    <i class="fa-solid fa-circle-check me-1"></i>
                                    Đã liên hệ lúc {{ $msg->contacted_at->format('d/m/Y H:i') }}
                                </div>
                            @endif
                        </div>
                        <div class="modal-footer d-flex flex-wrap gap-2" style="background-color: var(--aura-bg); border-top: 1px solid var(--aura-border);">
                            <button type="button" class="btn btn-outline-secondary me-auto" data-bs-dismiss="modal">Đóng</button>

                            @if(!$msg->contacted_at)
                                <form action="{{ route('admin.content.messages.contacted', $msg->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-aura">
                                        <i class="fa-solid fa-check"></i>
                                        <span>Đánh dấu đã liên hệ</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Xem trước ảnh banner ngay khi chọn file (cho cả form Thêm và Sửa)
    document.querySelectorAll('[data-banner-image]').forEach(function (input) {
        input.addEventListener('change', function () {
            const preview = this.closest('form').querySelector('[data-banner-preview]');
            if (preview && this.files && this.files[0]) {
                preview.src = URL.createObjectURL(this.files[0]);
                preview.classList.remove('d-none');
            }
        });
    });
</script>
@endpush