@extends('admin.layouts.app')

@section('title', 'Biểu Đồ Thống Kê Doanh Thu')
@section('header_title', 'Thống Kê Doanh Thu')

@section('content')
<!-- TIÊU ĐỀ & CHỌN NGÀY THÁNG TRÊN CÙNG 1 HÀNG GỌN GÀNG -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: var(--aura-primary-dark); font-family: var(--aura-font-serif);">
            Biểu Đồ Thống Kê Doanh Thu
        </h4>
        <p class="text-muted small mb-0">Thống kê trực quan theo thời gian, loại sản phẩm, sản phẩm và khách hàng</p>
    </div>

    <form action="{{ route('admin.revenue') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2 p-2 px-3 rounded-3" style="background-color: var(--aura-section); border: 1px solid var(--aura-border);">
        <span class="fw-semibold small" style="color: var(--aura-primary-dark);">Từ ngày:</span>
        <input type="date" name="from_date" class="form-control form-control-sm bg-white" style="width: 150px;" value="{{ $fromDateInput }}">
        <span class="fw-semibold small" style="color: var(--aura-primary-dark);">Đến ngày:</span>
        <input type="date" name="to_date" class="form-control form-control-sm bg-white" style="width: 150px;" value="{{ $toDateInput }}">
        <button type="submit" class="btn btn-sm btn-aura px-3">
            <i class="fa-solid fa-filter me-1"></i>Lọc
        </button>
        @if($fromDateInput || $toDateInput)
            <a href="{{ route('admin.revenue') }}" class="btn btn-sm btn-outline-secondary">
                Đặt lại
            </a>
        @endif
    </form>
</div>

<!-- 3 THẺ CHỈ SỐ TÓM TẮT THEO KHOẢNG NGÀY -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <div class="stat-label">Doanh thu hoàn tất</div>
                <div class="stat-value text-success">{{ number_format($completedRevenue, 0, ',', '.') }} <small style="font-size: 1rem;">đ</small></div>
            </div>
            <div class="stat-icon revenue shadow-sm">
                <i class="fa-solid fa-coins"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <div class="stat-label">Tổng doanh thu tạm tính</div>
                <div class="stat-value" style="color: var(--aura-primary-dark);">{{ number_format($allActiveRevenue, 0, ',', '.') }} <small style="font-size: 1rem;">đ</small></div>
            </div>
            <div class="stat-icon products shadow-sm">
                <i class="fa-solid fa-chart-line"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <div class="stat-label">Số đơn hàng hợp lệ</div>
                <div class="stat-value text-primary">{{ $totalOrders }}</div>
            </div>
            <div class="stat-icon orders shadow-sm">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
        </div>
    </div>
</div>

<!-- HÀNG 1: BIỂU ĐỒ DOANH THU THEO NGÀY & THEO LOẠI SẢN PHẨM -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h5 class="admin-card-title">
                    <i class="fa-solid fa-chart-line me-2 text-primary"></i>1. Biểu Đồ Doanh Thu Theo Ngày
                </h5>
            </div>
            <div class="admin-card-body d-flex align-items-center justify-content-center">
                @if(count($dailyChartData['labels']) > 0)
                    <div style="position: relative; height: 290px; width: 100%;">
                        <canvas id="dailyRevenueChart"></canvas>
                    </div>
                @else
                    <div class="text-muted small py-5">Không có dữ liệu trong khoảng ngày đã chọn.</div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h5 class="admin-card-title">
                    <i class="fa-solid fa-chart-pie me-2 text-danger"></i>2. Biểu Đồ Theo Loại Sản Phẩm
                </h5>
            </div>
            <div class="admin-card-body d-flex align-items-center justify-content-center">
                @if(collect($categoryChartData['revenues'])->sum() > 0)
                    <div style="position: relative; height: 290px; width: 100%;">
                        <canvas id="categoryPieChart"></canvas>
                    </div>
                @else
                    <div class="text-muted small py-5">Không có dữ liệu trong khoảng ngày đã chọn.</div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- HÀNG 2: BIỂU ĐỒ THEO SẢN PHẨM & THEO KHÁCH HÀNG -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h5 class="admin-card-title">
                    <i class="fa-solid fa-chart-column me-2 text-warning"></i>3. Biểu Đồ Theo Sản Phẩm (Top 5)
                </h5>
            </div>
            <div class="admin-card-body d-flex align-items-center justify-content-center">
                @if(count($productChartData['labels']) > 0)
                    <div style="position: relative; height: 280px; width: 100%;">
                        <canvas id="productBarChart"></canvas>
                    </div>
                @else
                    <div class="text-muted small py-5">Không có dữ liệu trong khoảng ngày đã chọn.</div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h5 class="admin-card-title">
                    <i class="fa-solid fa-chart-bar me-2 text-success"></i>4. Biểu Đồ Theo Khách Hàng (Top 5)
                </h5>
            </div>
            <div class="admin-card-body d-flex align-items-center justify-content-center">
                @if(count($customerChartData['labels']) > 0)
                    <div style="position: relative; height: 280px; width: 100%;">
                        <canvas id="customerBarChart"></canvas>
                    </div>
                @else
                    <div class="text-muted small py-5">Không có dữ liệu trong khoảng ngày đã chọn.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') return;

        Chart.defaults.font.family = '"Times New Roman", Times, serif';
        Chart.defaults.font.size = 13;
        Chart.defaults.color = '#3B2F2F';

        const categoryColors = ['#F43F5E', '#F59E0B', '#10B981', '#3B82F6', '#8B5CF6', '#EC4899'];
        const productColors  = ['#F43F5E', '#F59E0B', '#10B981', '#3B82F6', '#8B5CF6'];
        const customerColors = ['#8B5CF6', '#06B6D4', '#F97316', '#EC4899', '#22C55E'];

        const formatVnd = (val) => Number(val || 0).toLocaleString('vi-VN') + ' đ';
        const shortVnd = (val) => {
            const n = Number(val || 0);
            if (n >= 1000000) return (n / 1000000).toFixed(1).replace('.0', '') + 'tr';
            if (n >= 1000) return (n / 1000).toFixed(0) + 'k';
            return n;
        };

        // 1. Biểu đồ theo Ngày (Gradient xanh dương - ngọc tươi sáng, điểm nhấn cam/hồng)
        const dailyData = @json($dailyChartData);
        const dailyCtx = document.getElementById('dailyRevenueChart');
        if (dailyCtx) {
            const gCtx = dailyCtx.getContext('2d');
            const gradient = gCtx.createLinearGradient(0, 0, 0, 290);
            gradient.addColorStop(0, 'rgba(37, 99, 235, 0.38)');
            gradient.addColorStop(0.6, 'rgba(14, 165, 233, 0.14)');
            gradient.addColorStop(1, 'rgba(14, 165, 233, 0.01)');

            new Chart(dailyCtx, {
                type: 'line',
                data: {
                    labels: dailyData.labels,
                    datasets: [{
                        label: 'Doanh thu',
                        data: dailyData.revenues,
                        borderColor: '#2563EB',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        pointBackgroundColor: '#F43F5E',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        fill: true,
                        tension: 0.35
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: ctx => ` Doanh thu: ${formatVnd(ctx.parsed.y)} (${dailyData.counts[ctx.dataIndex]} đơn)`
                            }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#EFE7DC' }, ticks: { callback: shortVnd } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        // 2. Biểu đồ theo Loại SP (6 sắc hoa rực rỡ)
        const catData = @json($categoryChartData);
        const catCtx = document.getElementById('categoryPieChart');
        if (catCtx) {
            new Chart(catCtx, {
                type: 'doughnut',
                data: {
                    labels: catData.labels,
                    datasets: [{
                        data: catData.revenues,
                        backgroundColor: categoryColors,
                        borderColor: '#FFFFFF',
                        borderWidth: 2.5,
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 12, padding: 12 } },
                        tooltip: {
                            callbacks: {
                                label: ctx => {
                                    const total = catData.revenues.reduce((a, b) => a + b, 0);
                                    const pct = total > 0 ? ((ctx.parsed / total) * 100).toFixed(1) : 0;
                                    return ` ${ctx.label}: ${formatVnd(ctx.parsed)} (${pct}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }

        // 3. Biểu đồ theo Sản phẩm (Mỗi thanh một màu tươi riêng biệt)
        const prodData = @json($productChartData);
        const prodCtx = document.getElementById('productBarChart');
        if (prodCtx) {
            new Chart(prodCtx, {
                type: 'bar',
                data: {
                    labels: prodData.labels.map(name => name.length > 24 ? name.slice(0, 24) + '…' : name),
                    datasets: [{
                        data: prodData.revenues,
                        backgroundColor: productColors,
                        borderRadius: 6
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                title: items => prodData.labels[items[0].dataIndex] || '',
                                label: ctx => ` Doanh số: ${formatVnd(ctx.parsed.x)} (Đã bán: ${prodData.sold[ctx.dataIndex]})`
                            }
                        }
                    },
                    scales: {
                        x: { beginAtZero: true, grid: { color: '#EFE7DC' }, ticks: { callback: shortVnd } },
                        y: { grid: { display: false } }
                    }
                }
            });
        }

        // 4. Biểu đồ theo Khách hàng (Mỗi cột khách hàng một màu nổi bật)
        const custData = @json($customerChartData);
        const custCtx = document.getElementById('customerBarChart');
        if (custCtx) {
            new Chart(custCtx, {
                type: 'bar',
                data: {
                    labels: custData.labels,
                    datasets: [{
                        data: custData.spent,
                        backgroundColor: customerColors,
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: ctx => ` Chi tiêu: ${formatVnd(ctx.parsed.y)} (${custData.orders[ctx.dataIndex]} đơn)`
                            }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#EFE7DC' }, ticks: { callback: shortVnd } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
    });
</script>
@endpush
