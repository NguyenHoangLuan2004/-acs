@extends('admin_layout') 
@section('admin_content')

<h3 class="mb-4">Thống kê tổng</h3>

{{-- KHỐI CARD THỐNG KÊ TỔNG QUAN (Sử dụng cấu trúc market-updates của bạn) --}}
<div class="market-updates">
    {{-- Card 1: Tổng đơn hàng --}}
    <div class="col-md-3 market-update-gd">
        <div class="market-update-block clr-block-4">
            <div class="col-md-4 market-update-right">
                <i class="fa fa-shopping-cart" aria-hidden="true"></i>
            </div>
            <div class="col-md-8 market-update-left">
                <h4>Đơn hàng</h4>
                <h3>{{ $total_orders ?? 'N/A' }}</h3>
                <p>Tổng số đơn hàng đã đặt</p>
            </div>
            <div class="clearfix"> </div>
        </div>
    </div>

    {{-- Card 2: Tổng sản phẩm --}}
    <div class="col-md-3 market-update-gd">
        <div class="market-update-block clr-block-2">
            <div class="col-md-4 market-update-right">
                <i class="fa-solid fa-box fa-3x" style="color: aliceblue"></i>
            </div>
            <div class="col-md-8 market-update-left">
                <h4>Sản phẩm</h4>
                <h3>{{ $total_products ?? 'N/A' }}</h3>
                <p>Tổng số sản phẩm hiện có</p>
            </div>
            <div class="clearfix"> </div>
        </div>
    </div>

    {{-- Card 3: Tổng người dùng --}}
    <div class="col-md-3 market-update-gd">
        <div class="market-update-block clr-block-1">
            <div class="col-md-4 market-update-right">
                <i class="fa fa-users" ></i>
            </div>
            <div class="col-md-8 market-update-left">
                <h4>Người dùng</h4>
                <h3>{{ $total_users ?? 'N/A' }}</h3>
                <p>Tổng số tài khoản khách hàng</p>
            </div>
            <div class="clearfix"> </div>
        </div>
    </div>

    {{-- Card 4: Tổng doanh thu (Tất cả thời gian) --}}
    <div class="col-md-3 market-update-gd">
        <div class="market-update-block clr-block-3">
            <div class="col-md-2 market-update-right">
                <i class="fa fa-usd"></i>
            </div>
            <div class="col-md-9 market-update-left">
                <h4>Doanh thu</h4>
                <h3>{{ number_format($overall_revenue ?? 0, 0, ',', '.') }} VNĐ</h3>
                <p>Tổng doanh thu từ các đơn hàng đã hoàn thành</p>
            </div>
            <div class="clearfix"> </div>
        </div>
    </div>
    <div class="clearfix"> </div>
</div>

{{-- KHỐI FORM THỐNG KÊ DOANH THU VÀ BIỂU ĐỒ --}}
<div class="card shadow mb-4 mt-4">
    <div class="card-header py-3">
        <h4 class="m-0 fw-bold dashboard-heading">Thống kê Doanh thu theo thời gian</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.dashboard.revenue') }}" method="GET" class="mb-4">
            <div class="row align-items-end">
                <div class="col-md-5 mb-3">
                    <label for="start_date" class="form-label form-label-margin-bottom">Từ ngày:</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date', $start_date ?? '') }}">
                </div>
                <div class="col-md-5 mb-3">
                    <label for="end_date" class="form-label form-label-margin-bottom">Đến ngày:</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request('end_date', $end_date ?? '') }}">
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-3 filter-button-container">
                    <button type="submit" class="btn btn-primary">Lọc Kết Quả</button>
                </div>
            </div>
        </form>

        {{-- Vị trí đặt biểu đồ --}}
        <div class="chart-area">
            <canvas id="salesAndOrderChart"></canvas>
        </div>

        {{-- Phần hiển thị tổng doanh thu đã chọn --}}
        @if(isset($revenue_result))
            <div class="mt-4">
                <p class="selected-revenue-text">Doanh thu đã chọn: <span class="text-success">{{ number_format($revenue_result ?? 0, 0, ',', '.') }} VND</span></p>
                <p class="text-dark date-range-text">
                    @if(request('start_date') && request('end_date'))
                        Từ ngày: {{ date('d/m/Y', strtotime(request('start_date'))) }} đến ngày: {{ date('d/m/Y', strtotime(request('end_date'))) }}
                    @endif
                </p>
            </div>
        @else
            <p class="text-muted">Chọn khoảng thời gian để xem biểu đồ doanh thu.</p>
        @endif
    </div>
</div>

{{-- ... Các phần khác của dashboard.blade.php (bao gồm script Chart.js ở @push('scripts')) ... --}}

{{-- Phần "Đơn hàng gần đây" --}}
<div class="table-agile-info mt-4">
    <div class="panel panel-default">
        <div class="panel-heading">
            Đơn hàng gần đây
        </div>
        <?php
        $message = Session::get('message');
        if ($message) {
            echo '<span class="text-alert">' . $message . '</span>';
            Session::put('message', null);
        }
        ?>
        <div class="table-responsive">
            <table class="table table-striped b-t b-light">
                <thead>
                    <tr>
                        {{-- <th style="width:20px;">
                            <label class="i-checks m-b-none">
                                <input type="checkbox"><i></i>
                            </label>
                        </th> --}}
                        <th>Mã đơn</th>
                        <th>Tên khách đặt hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        {{-- <th style="text-align: center;">Hành động</th> --}}
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_orders ?? [] as $order)
                    <tr>
                        {{-- <td><label class="i-checks m-b-none"><input type="checkbox" name="post[]"><i></i></label></td> --}}
                        <td>#{{ $order->order_id }}</td>
                        <td>{{ $order->customer_name }}</td>
                        {{-- Sử dụng updated_at nếu created_at bị lỗi --}}
                        <td>{{ $order->created_at ? date('d/m/Y', strtotime($order->created_at)) : 'N/A' }}</td> 
                        {{-- order_total đã được làm sạch trong Controller --}}
                        <td>{{ number_format($order->order_total, 0, ',', '.') }} đ</td> 
                        <td>
                            <span class="badge {{
                                $order->order_status == 'Đang xử lý' ? 'bg-warning text-dark' :
                                ($order->order_status == 'Đã xử lý: Đã giao hàng' ? 'bg-success text-white' :
                                ($order->order_status == 'Đã hủy' ? 'bg-danger text-white' : 'bg-secondary text-white'))
                            }}">
                                {{ $order->order_status }}
                            </span>
                        </td>
                        {{-- <td class="text-center">
                            <a href="{{ URL::to('/view-order/' . $order->order_id) }}" class="text-success" title="Chi tiết" style="display: inline-block; width: 20px; text-align: center; margin-right: 5px;">
                                <i class="fa fa-pencil-square-o"></i>
                            </a>
                            <a href="{{ URL::to('/delete-order/' . $order->order_id) }}" class="text-danger" title="Xoá" style="display: inline-block; width: 20px; text-align: center; margin-left: 5px;"
                                onclick="return confirm('Bạn có chắc chắn muốn xoá đơn hàng này không?')">
                                <i class="fa fa-times"></i>
                            </a>
                        </td> --}}
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Không có đơn hàng gần đây nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <footer class="panel-footer">
            <div class="row">
                <div class="col-sm-5 text-center">
                    <small class="text-muted inline m-t-sm m-b-sm"></small>
                </div>
                <div class="col-sm-7 text-right text-center-xs">
                    <ul class="pagination pagination-sm m-t-none m-b-none">
                        <li><a href=""><i class="fa fa-chevron-left"></i></a></li>
                        <li><a href="">1</a></li>
                        <li><a href="">2</a></li>
                        <li><a href="">3</a></li>
                        <li><a href="">4</a></li>
                        <li><a href=""><i class="fa fa-chevron-right"></i></a></li>
                    </ul>
                </div>
            </div>
        </footer>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
      
        const chartLabels = @json($chartLabels ?? []); // Nhãn ngày tháng
        const chartSalesData = @json($chartSalesData ?? []); // Dữ liệu doanh số
     

        const salesData = {
            labels: chartLabels, // Sử dụng dữ liệu nhãn động
            datasets: [
                {
                    label: 'Doanh số',
                    data: chartSalesData, // Sử dụng dữ liệu doanh số động
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    type: 'bar',
                    order: 1
                },
                // {
                //     label: 'Lợi nhuận',
                //     data: chartProfitData,
                //     backgroundColor: 'rgba(75, 192, 192, 0.6)',
                //     borderColor: 'rgba(75, 192, 192, 1)',
                //     borderWidth: 1,
                //     type: 'bar',
                //     order: 2
                // }
            ]
        };

        const config = {
            data: salesData,
            options: {
                responsive: true,
                maintainAspectRatio: false, // Để biểu đồ tự điều chỉnh kích thước theo div cha
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Số tiền (VNĐ)', // Đã đổi lại thành VNĐ
                            color: '#000000' // Màu đen cho tiêu đề trục Y
                        },
                        ticks: {
                            color: '#000000', // Màu đen cho các giá trị trên trục Y
                            callback: function(value) {
                                if (value === null || isNaN(value)) return '0 VNĐ';
                                // Định dạng số tiền thành "10.000 VNĐ"
                                return value.toLocaleString('vi-VN', {maximumFractionDigits: 0}) + ' VNĐ';
                            },
                            
                        }
                        
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Ngày',
                            color: '#000000' // Màu đen cho tiêu đề trục X
                        },
                        ticks: {
                            color: '#000000' // Màu đen cho các nhãn ngày trên trục X
                        }
                    }
                },
                plugins: {
                    legend: {
                        labels: {
                            color: '#000000' // Màu đen cho nhãn chú giải (Doanh số, Lợi nhuận)
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    // Định dạng tooltip theo kiểu "10.000 VNĐ"
                                    return label + context.parsed.y.toLocaleString('vi-VN', {maximumFractionDigits: 0}) + ' VNĐ';
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        };

        // Khởi tạo biểu đồ Doanh số
        const salesChartCtx = document.getElementById('salesAndOrderChart');
        if (salesChartCtx) {
            new Chart(salesChartCtx, config);
        }
    });
</script>
@endpush
