{{-- Biến: $banner (null = thêm mới), $formAction, $isEdit --}}
<form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="modal-body p-4">
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Ảnh banner @if(!$isEdit)<span class="text-danger">*</span>@endif
            </label>
            @if($isEdit && $banner->image)
                <div class="mb-2">
                    <img src="{{ $banner->image_url }}" alt="Banner" class="banner-form-preview" data-banner-preview>
                </div>
            @else
                <div class="mb-2">
                    <img src="" alt="" class="banner-form-preview d-none" data-banner-preview>
                </div>
            @endif
            <input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp"
                   data-banner-image {{ $isEdit ? '' : 'required' }}>
            <div class="form-text">
                {{ $isEdit ? 'Để trống nếu muốn giữ ảnh hiện tại. ' : '' }}Nên dùng ảnh ngang (khoảng 1920x700px), tối đa 5MB.
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Dòng chữ nhỏ phía trên</label>
                <input type="text" name="small_text" class="form-control" maxlength="100"
                       value="{{ $banner->small_text ?? '' }}" placeholder="Ví dụ: WELCOME TO">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Tiêu đề chính <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" maxlength="100" required
                       value="{{ $banner->title ?? '' }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Thông điệp</label>
            <input type="text" name="message" class="form-control" maxlength="200"
                   value="{{ $banner->message ?? '' }}">
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Mô tả ngắn</label>
            <textarea name="description" class="form-control" rows="3" maxlength="500">{{ $banner->description ?? '' }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Chữ trên nút bấm <span class="text-danger">*</span></label>
                <input type="text" name="button_text" class="form-control" maxlength="60" required
                       value="{{ $banner->button_text ?? 'KHÁM PHÁ BỘ SƯU TẬP' }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Đường dẫn khi bấm nút</label>
                <input type="text" name="button_link" class="form-control" maxlength="255"
                       value="{{ $banner->button_link ?? '' }}" placeholder="Để trống = trang Tất cả sản phẩm">
                <div class="form-text">Ví dụ: /hoa-cuoi hoặc /hoa-sinh-nhat</div>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <label class="form-label fw-semibold">Thứ tự hiển thị</label>
                <input type="number" name="sort_order" class="form-control" min="0" max="9999"
                       value="{{ $banner->sort_order ?? '' }}" placeholder="Số nhỏ hiện trước">
            </div>
            <div class="col-md-6">
                <div class="form-check form-switch mt-md-4">
                    <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1"
                           id="active{{ $isEdit ? $banner->id : 'New' }}"
                           {{ !$isEdit || $banner->is_active ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="active{{ $isEdit ? $banner->id : 'New' }}">
                        Hiển thị trên trang chủ
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="modal-footer" style="background-color: var(--aura-bg); border-top: 1px solid var(--aura-border);">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
        <button type="submit" class="btn btn-aura">{{ $isEdit ? 'Lưu thay đổi' : 'Thêm banner' }}</button>
    </div>
</form>