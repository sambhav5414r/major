<x-admin-layout title="Dashboard">
    <style>
        .quick-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(0,0,0,0.05);
        }
        .quick-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1) !important;
            border-color: rgba(23, 49, 82, 0.1);
        }
        .icon-circle {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.25rem;
        }
    </style>

    <div class="app-content-header px-4 py-3">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h3 class="mb-0 fw-black text-[#173152]">Dashboard Overview</h3>
                    <p class="text-muted small m-0">Welcome back, {{ Auth::user()->name }}</p>
                </div>
                <div class="col-sm-6 text-end">
                    <span class="badge bg-light text-primary border px-3 py-2 rounded-pill">
                        <i class="bi bi-clock-history me-1"></i> {{ now()->format('D, d M Y') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <!-- Top Metric Cards -->
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-4 d-flex align-items-center">
                            <div class="icon-circle bg-primary bg-opacity-10 text-primary me-3">
                                <i class="bi bi-cart-check"></i>
                            </div>
                            <div>
                                <h6 class="text-muted small fw-bold text-uppercase mb-1">Total Orders</h6>
                                <h3 class="fw-black m-0">{{ $totalOrders }}</h3>
                            </div>
                        </div>
                        <a href="{{ route('admin.payments.index') }}" class="card-footer bg-light border-0 py-2 px-4 text-decoration-none small fw-bold text-primary">
                            Details <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-4 d-flex align-items-center">
                            <div class="icon-circle bg-success bg-opacity-10 text-success me-3">
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <div>
                                <h6 class="text-muted small fw-bold text-uppercase mb-1">Active Products</h6>
                                <h3 class="fw-black m-0">{{ $products }}</h3>
                            </div>
                        </div>
                        <a href="{{ route('admin.products.index') }}" class="card-footer bg-light border-0 py-2 px-4 text-decoration-none small fw-bold text-success">
                            Inventory <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-4 d-flex align-items-center">
                            <div class="icon-circle bg-warning bg-opacity-10 text-warning me-3">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div>
                                <h6 class="text-muted small fw-bold text-uppercase mb-1">Inquiries</h6>
                                <h3 class="fw-black m-0">{{ $unreadContacts }}</h3>
                            </div>
                        </div>
                        <a href="{{ route('admin.contacts.index') }}" class="card-footer bg-light border-0 py-2 px-4 text-decoration-none small fw-bold text-warning">
                            Messages <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-4 d-flex align-items-center">
                            <div class="icon-circle bg-danger bg-opacity-10 text-danger me-3">
                                <i class="bi bi-shield-exclamation"></i>
                            </div>
                            <div>
                                <h6 class="text-muted small fw-bold text-uppercase mb-1">Failed Pay</h6>
                                <h3 class="fw-black m-0">{{ $paymentStats['failed'] }}</h3>
                            </div>
                        </div>
                        <a href="{{ route('admin.payments.index') }}" class="card-footer bg-light border-0 py-2 px-4 text-decoration-none small fw-bold text-danger">
                            Audit logs <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row mt-4 g-4">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-header bg-white border-bottom border-gray-100 py-3 px-4 d-flex align-items-center justify-content-between">
                            <h5 class="card-title fw-bold m-0"><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Revenue Analytics</h5>
                            <span class="text-muted small">Last 7 Days</span>
                        </div>
                        <div class="card-body p-4">
                            @if($salesData->isEmpty())
                                <div class="text-center py-5">
                                    <div class="bg-light rounded-circle w-16 h-16 d-flex align-items-center justify-content-center mx-auto mb-3">
                                        <i class="bi bi-bar-chart fs-3 text-muted"></i>
                                    </div>
                                    <p class="text-muted">No transaction data available for the selected period.</p>
                                </div>
                            @else
                                <div id="admin-main-sales-chart" style="width: 100%; height: 350px;"></div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-header bg-white border-bottom border-gray-100 py-3 px-4">
                            <h5 class="card-title fw-bold m-0"><i class="bi bi-truck me-2 text-secondary"></i>Logistics pipeline</h5>
                        </div>
                        <div class="card-body p-4">
                            <div id="admin-shipping-distribution-chart" style="width: 100%; height: 350px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Row: Payment & Quick Actions -->
            <div class="row mt-4 g-4 mb-5">
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 rounded-4 h-100">
                        <div class="card-header bg-white border-bottom border-gray-100 py-3 px-4">
                            <h5 class="card-title fw-bold m-0"><i class="bi bi-credit-card me-2 text-success"></i>Payment Status</h5>
                        </div>
                        <div class="card-body d-flex align-items-center justify-content-center p-4">
                            <div id="admin-payment-health-chart" style="width: 100%;"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-header bg-white border-bottom border-gray-100 py-3 px-4">
                            <h5 class="card-title fw-bold m-0"><i class="bi bi-grid-3x3-gap me-2 text-primary"></i>Quick Management</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <a href="{{ route('admin.menus.index') }}" class="quick-card p-3 bg-white rounded-4 d-block text-decoration-none group">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="text-muted text-uppercase small fw-black tracking-widest">Menus</span>
                                            <div class="w-8 h-8 bg-primary bg-opacity-10 rounded-2 d-flex align-items-center justify-content-center text-primary transition-colors group-hover:bg-primary group-hover:text-white">
                                                <i class="bi bi-list"></i>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-baseline gap-2">
                                            <h3 class="fw-black m-0 text-dark">{{ $menus }}</h3>
                                            <span class="text-success small fw-bold">Active</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="{{ route('admin.hero.index') }}" class="quick-card p-3 bg-white rounded-4 d-block text-decoration-none group">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="text-muted text-uppercase small fw-black tracking-widest">Banners</span>
                                            <div class="w-8 h-8 bg-warning bg-opacity-10 rounded-2 d-flex align-items-center justify-content-center text-warning transition-colors group-hover:bg-warning group-hover:text-white">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-baseline gap-2">
                                            <h3 class="fw-black m-0 text-dark">{{ $heroes }}</h3>
                                            <span class="text-warning small fw-bold">Live</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="{{ route('admin.headers.index') }}" class="quick-card p-3 bg-white rounded-4 d-block text-decoration-none group">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="text-muted text-uppercase small fw-black tracking-widest">Headers</span>
                                            <div class="w-8 h-8 bg-info bg-opacity-10 rounded-2 d-flex align-items-center justify-content-center text-info transition-colors group-hover:bg-info group-hover:text-white">
                                                <i class="bi bi-layout-text-window"></i>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-baseline gap-2">
                                            <h3 class="fw-black m-0 text-dark">{{ $headers }}</h3>
                                            <span class="text-info small fw-bold">Active</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="{{ route('admin.footers.index') }}" class="quick-card p-3 bg-white rounded-4 d-block text-decoration-none group">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="text-muted text-uppercase small fw-black tracking-widest">Footers</span>
                                            <div class="w-8 h-8 bg-secondary bg-opacity-10 rounded-2 d-flex align-items-center justify-content-center text-secondary transition-colors group-hover:bg-secondary group-hover:text-white">
                                                <i class="bi bi-layout-text-window-reverse"></i>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-baseline gap-2">
                                            <h3 class="fw-black m-0 text-dark">{{ $footers }}</h3>
                                            <span class="text-secondary small fw-bold">Active</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="{{ route('admin.categories.index') }}" class="quick-card p-3 bg-white rounded-4 d-block text-decoration-none group">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="text-muted text-uppercase small fw-black tracking-widest">Categories</span>
                                            <div class="w-8 h-8 bg-success bg-opacity-10 rounded-2 d-flex align-items-center justify-content-center text-success transition-colors group-hover:bg-success group-hover:text-white">
                                                <i class="bi bi-folder"></i>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-baseline gap-2">
                                            <h3 class="fw-black m-0 text-dark">{{ $categories ?? 0 }}</h3>
                                            <span class="text-success small fw-bold">Active</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="{{ route('admin.products.index') }}" class="quick-card p-3 bg-white rounded-4 d-block text-decoration-none group">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="text-muted text-uppercase small fw-black tracking-widest">Products</span>
                                            <div class="w-8 h-8 bg-danger bg-opacity-10 rounded-2 d-flex align-items-center justify-content-center text-danger transition-colors group-hover:bg-danger group-hover:text-white">
                                                <i class="bi bi-box-seam"></i>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-baseline gap-2">
                                            <h3 class="fw-black m-0 text-dark">{{ $products }}</h3>
                                            <span class="text-danger small fw-bold">Active</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="{{ route('admin.contacts.index') }}" class="quick-card p-3 bg-white rounded-4 d-block text-decoration-none group">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="text-muted text-uppercase small fw-black tracking-widest">Enquiries</span>
                                            <div class="w-8 h-8 bg-warning bg-opacity-10 rounded-2 d-flex align-items-center justify-content-center text-warning transition-colors group-hover:bg-warning group-hover:text-white">
                                                <i class="bi bi-envelope"></i>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-baseline gap-2">
                                            <h3 class="fw-black m-0 text-dark">{{ $unreadContacts }}</h3>
                                            <span class="text-warning small fw-bold">Unread</span>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-md-4">
                                    <a href="{{ route('admin.payments.index') }}" class="quick-card p-3 bg-white rounded-4 d-block text-decoration-none group">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="text-muted text-uppercase small fw-black tracking-widest">Orders</span>
                                            <div class="w-8 h-8 bg-info bg-opacity-10 rounded-2 d-flex align-items-center justify-content-center text-info transition-colors group-hover:bg-info group-hover:text-white">
                                                <i class="bi bi-cart-check"></i>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-baseline gap-2">
                                            <h3 class="fw-black m-0 text-dark">{{ $totalOrders }}</h3>
                                            <span class="text-info small fw-bold">Total</span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function renderSafe(selector, options) {
                const element = document.querySelector(selector);
                if (element && !element.hasAttribute('data-rendered')) {
                    const chart = new ApexCharts(element, options);
                    chart.render();
                    element.setAttribute('data-rendered', 'true');
                }
            }

            @if(!$salesData->isEmpty())
            var salesOptions = {
                series: [{
                    name: 'Revenue',
                    data: @json($salesData->pluck('total'))
                }],
                chart: {
                    height: 350,
                    type: 'area',
                    toolbar: { show: false },
                    fontFamily: 'Inter, sans-serif'
                },
                colors: ['#F67325'],
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 3 },
                xaxis: {
                    categories: @json($salesData->pluck('date')),
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    labels: {
                        formatter: function (val) { return "₹" + val.toLocaleString() }
                    }
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.45,
                        opacityTo: 0.05,
                        stops: [20, 100]
                    }
                },
                grid: { borderColor: '#f8f9fa' }
            };
            renderSafe("#admin-main-sales-chart", salesOptions);
            @endif

            var shippingOptions = {
                series: @json(array_values($orderStats)),
                chart: {
                    height: 350,
                    type: 'donut',
                    fontFamily: 'Inter, sans-serif'
                },
                labels: ['Processing', 'Shipped', 'On the Way', 'Delivered'],
                colors: ['#173152', '#F67325', '#FFA366', '#28a745'],
                plotOptions: {
                    pie: {
                        donut: {
                            size: '75%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Total',
                                    formatter: function (w) {
                                        return w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                                    }
                                }
                            }
                        }
                    }
                },
                dataLabels: { enabled: false },
                legend: { position: 'bottom' },
                stroke: { width: 0 }
            };
            renderSafe("#admin-shipping-distribution-chart", shippingOptions);

            var paymentOptions = {
                series: @json(array_values($paymentStats)),
                chart: {
                    type: 'pie',
                    height: 300,
                    fontFamily: 'Inter, sans-serif'
                },
                labels: ['Completed', 'Pending', 'Failed'],
                colors: ['#28a745', '#ffc107', '#dc3545'],
                legend: { position: 'bottom' },
                stroke: { width: 2, colors: ['#fff'] }
            };
            renderSafe("#admin-payment-health-chart", paymentOptions);
        });
    </script>
    @endpush
</x-admin-layout>
