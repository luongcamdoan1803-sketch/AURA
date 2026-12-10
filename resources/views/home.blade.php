@extends('layouts.app')

@section('title', 'AURA FLORIST - Trang Chủ Hoa Tươi')

@section('content')

    <div class="container">

               <!-- 1. HERO BANNER (có thể nhiều banner → tự chạy slider) -->
        @php
            $homeBanners = \App\Models\SiteBanner::forHome();
        @endphp
        <div class="aura-banner-slider" id="auraBannerSlider">

            @foreach($homeBanners as $banner)
                <div class="aura-full-banner {{ $loop->first ? 'is-active' : '' }}"
                    style="background-image: url('{{ $banner->image_url }}');">

                    <div class="aura-banner-overlay"></div>

                    <div class="aura-banner-content">

                        <div class="aura-banner-line"></div>

                        @if($banner->small_text)
                            <p class="aura-banner-small">
                                {{ $banner->small_text }}
                            </p>
                        @endif

                        <h1>
                            {{ $banner->title }}
                        </h1>

                        @if($banner->message)
                            <p class="aura-banner-message">
                                {{ $banner->message }}
                            </p>
                        @endif

                        @if($banner->description)
                            <p class="aura-banner-description">
                                {{ $banner->description }}
                            </p>
                        @endif

                        <a href="{{ $banner->button_link ?: route('products.all') }}" class="hero-btn">
                            {{ $banner->button_text }}
                            <i class="bi bi-arrow-right ms-2"></i>
                        </a>

                    </div>

                </div>
            @endforeach

            @if($homeBanners->count() > 1)
                <button type="button" class="aura-slider-arrow aura-slider-prev" aria-label="Banner trước">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button type="button" class="aura-slider-arrow aura-slider-next" aria-label="Banner sau">
                    <i class="bi bi-chevron-right"></i>
                </button>
                <div class="aura-slider-dots">
                    @foreach($homeBanners as $banner)
                        <button type="button" class="aura-slider-dot {{ $loop->first ? 'is-active' : '' }}"
                            aria-label="Banner {{ $loop->iteration }}"></button>
                    @endforeach
                </div>
            @endif

        </div>
        <!-- 2. THÔNG ĐIỆP / GIỚI THIỆU SHOP -->
        <div class="aura-features mb-5">

            <div class="row g-4">

                <!-- ITEM 01 -->
                <div class="col-md-4">

                    <div class="aura-feature-box aura-feature-box-1">

                        <div class="aura-feature-top">

                            <span class="aura-feature-number">01</span>

                            <div class="aura-feature-icon">
                                <i class="bi bi-flower1"></i>
                            </div>

                        </div>

                        <div class="aura-feature-content">

                            <h5>Hoa tươi mỗi ngày</h5>

                            <p>
                                Tuyển chọn những đóa hoa tươi mới,
                                đẹp và chất lượng mỗi ngày.
                            </p>

                        </div>

                    </div>

                </div>


                <!-- ITEM 02 -->
                <div class="col-md-4">

                    <div class="aura-feature-box aura-feature-box-2">

                        <div class="aura-feature-top">

                            <span class="aura-feature-number">02</span>

                            <div class="aura-feature-icon">
                                <i class="bi bi-truck"></i>
                            </div>

                        </div>

                        <div class="aura-feature-content">

                            <h5>Giao hoa nhanh chóng</h5>

                            <p>
                                Đóng gói cẩn thận, giao tận tay
                                để hoa luôn giữ được vẻ đẹp ban đầu.
                            </p>

                        </div>

                    </div>

                </div>


                <!-- ITEM 03 -->
                <div class="col-md-4">

                    <div class="aura-feature-box aura-feature-box-3">

                        <div class="aura-feature-top">

                            <span class="aura-feature-number">03</span>

                            <div class="aura-feature-icon">
                                <i class="bi bi-heart-fill"></i>
                            </div>

                        </div>

                        <div class="aura-feature-content">

                            <h5>Thiết kế theo yêu cầu</h5>

                            <p>
                                Mỗi bó hoa được chăm chút riêng
                                để phù hợp với câu chuyện của bạn.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- 3. SẢN PHẨM NỔI BẬT -->
        <div id="featured-products" class="aura-section-title">

            <div class="aura-title-top">
                <span></span>
                <i class="bi bi-flower1"></i>
                <span></span>
            </div>

            <p class="aura-title-label">
                AURA COLLECTION
            </p>

            <h2>
                SẢN PHẨM NỔI BẬT
            </h2>

            <p class="aura-title-description">
                Những thiết kế hoa được yêu thích và lựa chọn nhiều nhất tại Aura Florist
            </p>

        </div>


        <div class="row g-3 g-lg-4 mb-5">

            @foreach($featuredProducts as $product)

                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">

                    <div class="flower-card shadow-sm">

                        <div class="img-box">

                            <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}"
                                alt="{{ $product->name }}">

                        </div>

                        <div class="card-body">

                            <div>

                                <h5 class="flower-title" title="{{ $product->name }}">
                                    {{ $product->name }}
                                </h5>

                                <div class="star-box">

                                    <i class="fa-solid fa-star text-warning"></i>

                                    {{ $product->reviews->count() > 0 ? number_format($product->reviews->avg('rating'), 1) : '0.0' }}

                                    <span class="text-muted small">
                                        ({{ $product->reviews->count() }} đánh giá)
                                    </span>

                                </div>

                                <div class="flower-price">
                                    {{ number_format($product->price, 0, ',', '.') }}đ
                                </div>

                            </div>

                            <button class="btn btn-detail mt-2 btn-quick-view" data-id="{{ $product->id }}">
                                <i class="fa-regular fa-eye me-1"></i>
                                Xem chi tiết
                            </button>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>


        <!-- 4. SẢN PHẨM KHUYẾN MÃI -->
        <div class="aura-section-title">

            <div class="aura-title-top">
                <span></span>
                <i class="bi bi-flower1"></i>
                <span></span>
            </div>

            <p class="aura-title-label">
                AURA COLLECTION
            </p>

            <h2>
                SẢN PHẨM KHUYẾN MÃI
            </h2>

            <p class="aura-title-description">
                Những thiết kế hoa đang có ưu đãi đặc biệt tại Aura Florist
            </p>

        </div>

        <div class="row g-3 g-lg-4 mb-5">

            @forelse($saleProducts as $product)

                @php
                    $finalPrice = $product->price * (1 - ($product->discount_percent / 100));
                @endphp

                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">

                    <div class="flower-card shadow-sm">

                        <div class="img-box position-relative">

                            <!-- Nhãn khuyến mãi -->
                            <div class="position-absolute top-0 end-0 m-2 z-2">
                                <span class="badge rounded-pill shadow-sm px-2 py-1 text-white fw-bold promo-badge">
                                    <i class="fa-solid fa-bolt me-1"></i>Khuyến mãi
                                </span>
                            </div>

                            <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}"
                                alt="{{ $product->name }}">

                        </div>

                        <div class="card-body">

                            <div>

                                <h5 class="flower-title" title="{{ $product->name }}">
                                    {{ $product->name }}
                                </h5>

                                <div class="star-box">

                                    <i class="fa-solid fa-star text-warning"></i>

                                    {{ $product->reviews->count() > 0 ? number_format($product->reviews->avg('rating'), 1) : '0.0' }}

                                    <span class="text-muted small">
                                        ({{ $product->reviews->count() }} đánh giá)
                                    </span>

                                </div>

                                <!-- Giá khuyến mãi -->
                                <div class="flower-price-container mt-1">

                                    <div class="flower-price text-danger fw-bold lh-1 mb-1">
                                        {{ number_format($finalPrice, 0, ',', '.') }}đ
                                    </div>

                                    <div class="d-flex align-items-center gap-1" style="font-size: 0.75rem;">

                                        <span class="text-decoration-line-through text-muted">
                                            {{ number_format($product->price, 0, ',', '.') }}đ
                                        </span>

                                        <span class="text-danger fw-semibold">
                                            -{{ $product->discount_percent }}%
                                        </span>

                                    </div>

                                </div>

                            </div>

                            <button class="btn btn-detail mt-2 btn-quick-view" data-id="{{ $product->id }}">
                                <i class="fa-regular fa-eye me-1"></i>
                                Xem chi tiết
                            </button>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center py-4">
                    <p class="text-muted">Hiện chưa có sản phẩm khuyến mãi.</p>
                </div>

            @endforelse

        </div>

        <!-- 4. SẢN PHẨM MỚI -->
        <div class="aura-section-title">

            <div class="aura-title-top">
                <span></span>
                <i class="bi bi-flower1"></i>
                <span></span>
            </div>

            <p class="aura-title-label">
                AURA COLLECTION
            </p>

            <h2>
                SẢN PHẨM MỚI
            </h2>

            <p class="aura-title-description">
                Những sản phẩm mới nhất tại Aura Florist
            </p>

        </div>

        <div class="row g-3 g-lg-4 mb-5">

            @foreach($newProducts as $product)

                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                    <div class="flower-card shadow-sm">
                        <div class="img-box">
                            <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}"
                                alt="{{ $product->name }}">

                        </div>

                        <div class="card-body">

                            <div>

                                <h5 class="flower-title" title="{{ $product->name }}">
                                    {{ $product->name }}
                                </h5>

                                <div class="star-box">

                                    <i class="fa-solid fa-star text-warning"></i>

                                    {{ $product->reviews->count() > 0 ? number_format($product->reviews->avg('rating'), 1) : '0.0' }}

                                    <span class="text-muted small">
                                        ({{ $product->reviews->count() }} đánh giá)
                                    </span>

                                </div>

                                <div class="flower-price">
                                    {{ number_format($product->price, 0, ',', '.') }}đ
                                </div>

                            </div>

                            <button class="btn btn-detail mt-2 btn-quick-view" data-id="{{ $product->id }}">
                                <i class="fa-regular fa-eye me-1"></i>
                                Xem chi tiết
                            </button>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        <!-- 5. SẢN PHẨM BÁN CHẠY -->
        <div class="aura-section-title">

            <div class="aura-title-top">
                <span></span>
                <i class="bi bi-flower1"></i>
                <span></span>
            </div>

            <p class="aura-title-label">
                AURA COLLECTION
            </p>

            <h2>
                SẢN PHẨM BÁN CHẠY
            </h2>

            <p class="aura-title-description">
                Những thiết kế hoa được khách hàng lựa chọn nhiều tại Aura Florist
            </p>

        </div>


        <div class="row g-3 g-lg-4 mb-5">

            @foreach($bestSellers as $product)

                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">

                    <div class="flower-card shadow-sm">

                        <div class="img-box">

                            <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}"
                                alt="{{ $product->name }}">

                        </div>

                        <div class="card-body">

                            <div>

                                <h5 class="flower-title" title="{{ $product->name }}">
                                    {{ $product->name }}
                                </h5>

                                <div class="star-box">

                                    <i class="fa-solid fa-star text-warning"></i>

                                    {{ $product->reviews->count() > 0 ? number_format($product->reviews->avg('rating'), 1) : '0.0' }}

                                    <span class="text-muted small">
                                        ({{ $product->reviews->count() }} đánh giá)
                                    </span>

                                </div>

                                <div class="flower-price">
                                    {{ number_format($product->price, 0, ',', '.') }}đ
                                </div>

                            </div>

                            <button class="btn btn-detail mt-2 btn-quick-view" data-id="{{ $product->id }}">
                                <i class="fa-regular fa-eye me-1"></i>
                                Xem chi tiết
                            </button>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

@endsection
@push('scripts')
    <script>
        (function () {
            const slider = document.getElementById('auraBannerSlider');
            if (!slider) return;

            const slides = slider.querySelectorAll('.aura-full-banner');
            if (slides.length < 2) return;

            const dots = slider.querySelectorAll('.aura-slider-dot');
            let current = 0;
            let timer = null;

            function show(index) {
                current = (index + slides.length) % slides.length;
                slides.forEach(function (s, i) { s.classList.toggle('is-active', i === current); });
                dots.forEach(function (d, i) { d.classList.toggle('is-active', i === current); });
            }

            function start() {
                stop();
                timer = setInterval(function () { show(current + 1); }, 6000);
            }

            function stop() {
                if (timer) { clearInterval(timer); timer = null; }
            }

            slider.querySelector('.aura-slider-prev').addEventListener('click', function () { show(current - 1); start(); });
            slider.querySelector('.aura-slider-next').addEventListener('click', function () { show(current + 1); start(); });
            dots.forEach(function (d, i) {
                d.addEventListener('click', function () { show(i); start(); });
            });

            slider.addEventListener('mouseenter', stop);
            slider.addEventListener('mouseleave', start);

            start();
        })();
    </script>
@endpush