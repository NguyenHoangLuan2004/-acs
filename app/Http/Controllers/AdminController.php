<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class AdminController extends Controller
{
    public function AuthLogin()
    {
        $admin_id = session()->get('admin_id');
        if($admin_id) {
            return redirect('/Dashboard');
        } else {
            return redirect('/Admin')->send();
        }
    }
    public function index()
    {
        return view('admin_login');
    }

    
    // Hàm trợ giúp để làm sạch và chuyển đổi chuỗi tiền tệ tiếng Việt sang float
    private function cleanAndConvertVietnameseCurrencyToFloat($currencyString) {
        if (is_numeric($currencyString)) {
            return (float) $currencyString;
        }
        $currencyString = str_replace('.', '', $currencyString); // Loại bỏ dấu chấm phân cách hàng nghìn
        $currencyString = str_replace(',', '.', $currencyString); // Thay thế dấu phẩy phân cách thập phân bằng dấu chấm
        return (float) $currencyString;
    }

    public function show_dashboard(Request $request)
    {
        $this->AuthLogin(); // Kiểm tra đăng nhập admin

        // Dữ liệu cho các card tổng quan
        $total_orders = DB::table('tbl_order')->count();
        $total_products = DB::table('tbl_product')->count();
        $total_users = DB::table('tbl_customer')->count(); 
        
        // Tổng doanh thu tất cả thời gian (chỉ đơn hàng đã hoàn thành/thanh toán)
        $overall_revenue = DB::table('tbl_order')
                            ->whereIn('order_status', ['Đã xử lý: Đã giao hàng', 'Đã thanh toán'])
                            ->sum(DB::raw("CAST(REPLACE(REPLACE(order_total, '.', ''), ',', '.') AS DECIMAL(15,2))"));


        // Logic tính toán doanh thu theo khoảng thời gian (từ form GET)
        $revenue_result = 0; 
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        // Thiết lập khoảng thời gian mặc định cho biểu đồ nếu không có bộ lọc
        if (!$start_date && !$end_date) { 
            $start_date = Carbon::now()->subDays(30)->toDateString(); 
            $end_date = Carbon::now()->toDateString();
        }

        // Truy vấn cho revenue_result (tổng doanh thu đã chọn)
        $query_for_revenue_result = DB::table('tbl_order')
                                        ->whereIn('order_status', ['Đã xử lý: Đã giao hàng', 'Đã thanh toán']);

        if ($start_date && $end_date) {
            $start_date_carbon = Carbon::parse($start_date)->startOfDay();
            $end_date_carbon = Carbon::parse($end_date)->endOfDay();
            // **Sử dụng 'created_at' cho lọc ngày**
            $query_for_revenue_result->whereBetween('created_at', [$start_date_carbon, $end_date_carbon]);
        }
        
        // Tính tổng doanh thu cho khoảng thời gian đã chọn
        $revenue_result = $query_for_revenue_result->sum(DB::raw("CAST(REPLACE(REPLACE(order_total, '.', ''), ',', '.') AS DECIMAL(15,2))"));


        // Lấy dữ liệu cho biểu đồ
        $chartLabels = [];
        $chartSalesData = [];
        $chartProfitData = []; // Nếu bạn có cột lợi nhuận

        $chart_query = DB::table('tbl_order')
                        ->whereIn('order_status', ['Đã xử lý: Đã giao hàng', 'Đã thanh toán']);

        // Áp dụng bộ lọc thời gian cho truy vấn biểu đồ
        if ($start_date && $end_date) { 
            $start_date_carbon = Carbon::parse($start_date)->startOfDay();
            $end_date_carbon = Carbon::parse($end_date)->endOfDay();
            // **Sử dụng 'created_at' cho lọc ngày**
            $chart_query->whereBetween('created_at', [$start_date_carbon, $end_date_carbon]);
        }

        $dailySales = $chart_query->select(
            // **Sử dụng 'created_at' cho GROUP BY ngày**
            DB::raw('DATE(created_at) as order_date'), 
            DB::raw("SUM(CAST(REPLACE(REPLACE(order_total, '.', ''), ',', '.') AS DECIMAL(15,2))) as total_sales") 
        )
        ->groupBy('order_date')
        ->orderBy('order_date', 'asc') 
        ->get();

        foreach ($dailySales as $day) {
            $chartLabels[] = $day->order_date;
            $chartSalesData[] = $day->total_sales;
        }


        // Lấy các đơn hàng gần đây (ví dụ 5 đơn hàng mới nhất)
        $recent_orders = DB::table('tbl_order')
                            ->join('tbl_customer', 'tbl_order.customer_id', '=', 'tbl_customer.customer_id') 
                            // **Sử dụng 'created_at' cho ORDER BY**
                            ->orderBy('tbl_order.created_at', 'desc') 
                            ->select('tbl_order.*', 'tbl_customer.customer_name') 
                            ->limit(5)
                            ->get();

        // Làm sạch order_total cho recent_orders để hiển thị đúng trong bảng
        $recent_orders = $recent_orders->map(function($order) {
            $order->order_total = $this->cleanAndConvertVietnameseCurrencyToFloat($order->order_total);
            // Xử lý created_at cho recent_orders nếu nó vẫn có thể là NULL
            // Đảm bảo created_at không null trước khi format
            if (is_null($order->created_at)) {
                $order->created_at = $order->updated_at; // Dùng updated_at nếu created_at null
            }
            return $order;
        });


        // === DÒNG DD() ĐỂ DEBUG - HÃY BỎ COMMENT NÓ SAU KHI DÁN VÀ LÀM MỚI TRANG ===
        // dd([
        //     'start_date_from_request' => $request->input('start_date'),
        //     'end_date_from_request' => $request->input('end_date'),
        //     'start_date_carbon_parsed' => isset($start_date_carbon) ? $start_date_carbon->toDateString() : 'N/A',
        //     'end_date_carbon_parsed' => isset($end_date_carbon) ? $end_date_carbon->toDateString() : 'N/A',
        //     'dailySales_raw_query' => $chart_query->toSql(),
        //     'dailySales_bindings' => $chart_query->getBindings(),
        //     'dailySales_result_from_db' => $dailySales,
        //     'chartLabels_to_blade' => $chartLabels,
        //     'chartSalesData_to_blade' => $chartSalesData,
        //     'overall_revenue_calculated' => $overall_revenue,
        //     'revenue_result_calculated' => $revenue_result,
        // ]);


        return view('admin.dashboard')
                    ->with('total_orders', $total_orders)
                    ->with('total_products', $total_products)
                    ->with('total_users', $total_users)
                    ->with('overall_revenue', $overall_revenue)
                    ->with('revenue_result', $revenue_result)
                    ->with('recent_orders', $recent_orders)
                    ->with('chartLabels', $chartLabels) 
                    ->with('chartSalesData', $chartSalesData); 
    }
    
    public function dashboard(Request $request)
{
    $this->AuthLogin(); // Nếu bạn có hàm này để kiểm tra session, vẫn giữ lại

    $admin_email = $request->admin_email;
    $admin_password = md5($request->admin_password); // Hash đúng theo DB

    $result = DB::table('tbl_admin')
        ->where('admin_email', $admin_email)
        ->where('admin_password', $admin_password)
        ->first();

    if ($result) {
        session()->put('admin_id', $result->admin_id);
        session()->put('admin_name', $result->admin_name);
        session()->put('admin_email', $result->admin_email);
        session()->put('admin_phone', $result->admin_phone); // Thêm dòng này nếu bạn cần hiện số điện thoại
        return redirect('/Dashboard');
    } else {
        return redirect('/Admin')->with('message', 'Email hoặc mật khẩu không hợp lệ');
    }
}

    public function logout(Request $request)
    {
        $this->AuthLogin();
        session()->forget('admin_name');
        session()->forget('admin_id');
        return redirect('/Admin');
    }   
    
     public function profile()
    {
        $this->AuthLogin(); // nếu bạn có hàm kiểm tra đăng nhập

        $admin_id = Session::get('admin_id');
        $admin = DB::table('tbl_admin')->where('admin_id', $admin_id)->first();

        return view('admin.profile')->with('admin', $admin);
    }
   
}