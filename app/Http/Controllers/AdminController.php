<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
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
    public function show_dashboard()
    {
        $this->AuthLogin();
        return view('admin.dashboard');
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
public function showOrderDetail($order_id)
{
    $order = DB::table('tbl_order')
                    ->where('order_id', $order_id)
                    ->first();

    $order_details = DB::table('tbl_order_details')
                       ->where('order_id', $order_id)
                       ->get();

    $total_price = 0; // Biến này chứa tổng tiền bạn đã tính toán
    foreach ($order_details as $detail) {
        $total_price += $detail->product_base_price * $detail->product_sales_quantity;
    }

    if (!$order) {
        return redirect()->back()->with('error', 'Không tìm thấy đơn hàng.');
    }

    // Truyền biến $total_price vào view VỚI CHÍNH CÁI TÊN total_price
    return view('admin.order.view_order')
                 ->with('order', $order)
                 ->with('order_details', $order_details)
                 ->with('total_price', $total_price); // <-- Đổi tên biến truyền sang view thành 'total_price'
}

}