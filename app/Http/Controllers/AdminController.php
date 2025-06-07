<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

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

    
    
    private function cleanAndConvertVietnameseCurrencyToFloat($currencyString) {
        if (is_numeric($currencyString)) {
            return (float) $currencyString;
        }
        $currencyString = str_replace('.', '', $currencyString); 
        $currencyString = str_replace(',', '.', $currencyString);
        return (float) $currencyString;
    }

    public function show_dashboard(Request $request)
    {
        $this->AuthLogin();

        
        $total_orders = DB::table('tbl_order')->count();
        $total_products = DB::table('tbl_product')->count();
        $total_users = DB::table('tbl_customer')->count(); 
        
        
        $overall_revenue = DB::table('tbl_order')
                            ->whereIn('order_status', ['Đã xử lý: Đã giao hàng', 'Đã thanh toán'])
                            ->sum(DB::raw("CAST(REPLACE(REPLACE(order_total, '.', ''), ',', '.') AS DECIMAL(15,2))"));


       
        $revenue_result = 0; 
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        
        if (!$start_date && !$end_date) { 
            $start_date = Carbon::now()->subDays(30)->toDateString(); 
            $end_date = Carbon::now()->toDateString();
        }

        
        $query_for_revenue_result = DB::table('tbl_order')
                                        ->whereIn('order_status', ['Đã xử lý: Đã giao hàng', 'Đã thanh toán']);

        if ($start_date && $end_date) {
            $start_date_carbon = Carbon::parse($start_date)->startOfDay();
            $end_date_carbon = Carbon::parse($end_date)->endOfDay();
           
            $query_for_revenue_result->whereBetween('created_at', [$start_date_carbon, $end_date_carbon]);
        }
        
        
        $revenue_result = $query_for_revenue_result->sum(DB::raw("CAST(REPLACE(REPLACE(order_total, '.', ''), ',', '.') AS DECIMAL(15,2))"));


        
        $chartLabels = [];
        $chartSalesData = [];
        $chartProfitData = [];

        $chart_query = DB::table('tbl_order')
                        ->whereIn('order_status', ['Đã xử lý: Đã giao hàng', 'Đã thanh toán']);

        
        if ($start_date && $end_date) { 
            $start_date_carbon = Carbon::parse($start_date)->startOfDay();
            $end_date_carbon = Carbon::parse($end_date)->endOfDay();
           
            $chart_query->whereBetween('created_at', [$start_date_carbon, $end_date_carbon]);
        }

        $dailySales = $chart_query->select(
            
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


        
        $recent_orders = DB::table('tbl_order')
                            ->join('tbl_customer', 'tbl_order.customer_id', '=', 'tbl_customer.customer_id') 
                            // **Sử dụng 'created_at' cho ORDER BY**
                            ->orderBy('tbl_order.created_at', 'desc') 
                            ->select('tbl_order.*', 'tbl_customer.customer_name') 
                            ->limit(5)
                            ->get();

       
        $recent_orders = $recent_orders->map(function($order) {
            $order->order_total = $this->cleanAndConvertVietnameseCurrencyToFloat($order->order_total);
            
            if (is_null($order->created_at)) {
                $order->created_at = $order->updated_at; // Dùng updated_at nếu created_at null
            }
            return $order;
        });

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
        $admin_email = $request->admin_email;
        $admin_password = md5($request->admin_password); 

        $result = DB::table('tbl_admin')
            ->where('admin_email', $admin_email)
            ->where('admin_password', $admin_password)
            ->first();

        if ($result) {
            session()->put('admin_id', $result->admin_id);
            session()->put('admin_name', $result->admin_name);
            session()->put('admin_email', $result->admin_email);
            session()->put('admin_phone', $result->admin_phone); 
            return redirect('/Dashboard');
        } else {
            return redirect('/Admin')->with('message', 'Email hoặc mật khẩu không hợp lệ');
        }
    }

    public function logout()
    {
        $this->AuthLogin();
        session()->forget('admin_name');
        session()->forget('admin_id');
        return redirect('/Admin');
    }   
    
     public function profile()
    {
        $this->AuthLogin(); 

        $admin_id = Session::get('admin_id');
        $admin = DB::table('tbl_admin')->where('admin_id', $admin_id)->first();

        return view('admin.profile')->with('admin', $admin);
    }
   
}