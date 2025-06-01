<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Models\Customer;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $sort_by = $request->query('sort_by');

        $products_query = DB::table('tbl_product')
                            ->where('product_status', '1');

        switch ($sort_by) {
            case 'tang_dan':
                $products_query->orderBy('product_price', 'asc');
                break;
            case 'giam_dan':
                $products_query->orderBy('product_price', 'desc');
                break;
            case 'kytu_az':
                $products_query->orderBy('product_name', 'asc');
                break;
            case 'kytu_za':
                $products_query->orderBy('product_name', 'desc');
                break;
            default:
                $products_query->orderBy('product_id', 'desc');
                break;
        }

        $all_product = $products_query->get();

        $category_product = DB::table('tbl_category_product')->where('category_status', '0')->orderBy('category_id', 'desc')->get();
        $brand_product = DB::table('tbl_brand_product')->where('brand_status', '0')->orderBy('brand_id', 'desc')->get();

        // CHỈ GIỮ LẠI DÒNG RETURN NÀY VÀ XÓA DÒNG RETURN BÊN DƯỚI
        return view('pages.home')
                    ->with('all_product', $all_product)
                    ->with('category_product', $category_product)
                    ->with('brand_product', $brand_product)
                    ->with('current_sort_by', $sort_by);
    }

    public function search(Request $request)
    {
        $keywords = $request->keywords_submit;
        $category_product = DB::table('tbl_category_product')->where('category_status', '0')->orderby('category_id', 'desc')->get();
        $brand_product = DB::table('tbl_brand_product')->where('brand_status', '0')->orderby('brand_id', 'desc')->get();
        $search_product = DB::table('tbl_product')->where('product_name', 'like', '%' . $keywords . '%')->get();
        return view('pages.sanpham.search')->with('category_product', $category_product)->with('brand_product', $brand_product)->with('search_product', $search_product);
    }

    public function login_user()
    {
        $category_product = DB::table('tbl_category_product')->where('category_status', '0')->orderby('category_id', 'desc')->get();
        $brand_product = DB::table('tbl_brand_product')->where('brand_status', '0')->orderby('brand_id', 'desc')->get();
        return view('pages.user.login_user')->with('category_product', $category_product)->with('brand_product', $brand_product);
    }

    public function login_cus(Request $request)
    {
        $email = $request->customer_email;   
        $password = md5($request->customer_password); // Hash the password using md5
        $result = DB::table('tbl_customer')->where('customer_email', $email)->where('customer_password', $password)->first();
        if ($result) {
            Session::put('customer_id', $result->customer_id);       
            return redirect('/Trang-chu'); // Redirect to the homepage after successful login
        } else {
            return redirect('/login-user');
        }
        
    }

    public function show_user()
    {
    // Lấy danh sách danh mục sản phẩm
    $category_product = DB::table('tbl_category_product')
        ->where('category_status', '0')
        ->orderBy('category_id', 'desc')
        ->get();
    // Lấy danh sách nhà xuất bản
    $brand_product = DB::table('tbl_brand_product')
        ->where('brand_status', '0')
        ->orderBy('brand_id', 'desc')
        ->get();
    // Lấy customer_id từ session
    $customer_id = Session::get('customer_id');
    // Kiểm tra xem người dùng đã đăng nhập chưa
    if (!$customer_id) {
        return redirect()->route('login-checkout')->with('error', 'Vui lòng đăng nhập để xem thông tin cá nhân!');
    }
    // Lấy thông tin người dùng từ bảng tbl_customer
    $customer = DB::table('tbl_customer')
        ->where('customer_id', $customer_id)
        ->first();
    // Kiểm tra xem người dùng có tồn tại không
    if (!$customer) {
        return redirect()->route('login-checkout')->with('error', 'Không tìm thấy thông tin người dùng!');
    }
    // Trả về view với dữ liệu
    return view('pages.user.show_user')
        ->with('category_product', $category_product)
        ->with('brand_product', $brand_product)
        ->with('customer', $customer);
    }
 
    public function show_favorite()
    {
       echo "show_favorite";
    }

    public function all_products(Request $request)
{
    $sort_by = $request->query('sort_by');

    if ($sort_by == 'asc') {
        $all_product = DB::table('tbl_product')
            ->where('product_status', 1)
            ->orderBy('product_price', 'asc')
            ->get();
    } elseif ($sort_by == 'desc') {
        $all_product = DB::table('tbl_product')
            ->where('product_status', 1)
            ->orderBy('product_price', 'desc')
            ->get();
    } else {
        $all_product = DB::table('tbl_product')
            ->where('product_status', 1)
            ->get();
    }

    return view('pages.home')->with('all_product', $all_product);
}
    protected function AuthCustomerLogin()
    {
        $customer_id = Session::get('customer_id');
        if (empty($customer_id)) {
            return redirect('/login-user')->with('message', 'Vui lòng đăng nhập để xem thông tin này.')->send();
        }
    }
    public function history(Request $request)
    {
        $this->AuthCustomerLogin(); // Kiểm tra đăng nhập khách hàng

        $customer_id = Session::get('customer_id');

        // Lấy danh sách các đơn hàng của khách hàng hiện tại
        // Join với tbl_customer để lấy tên khách hàng nếu cần
        $order_history = DB::table('tbl_order')
                            ->join('tbl_customer', 'tbl_order.customer_id', '=', 'tbl_customer.customer_id')
                            ->where('tbl_order.customer_id', $customer_id)
                            ->orderBy('tbl_order.created_at', 'desc') // Sắp xếp theo ngày tạo mới nhất
                            ->get();

        return view('pages.history.show_history')
                    ->with('order_history', $order_history);
    }

    /**
     * Hiển thị chi tiết của một đơn hàng cụ thể trong lịch sử mua hàng của khách hàng.
     *
     * @param Request $request
     * @param int $order_id ID của đơn hàng cần xem chi tiết.
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function viewOrderHistoryDetail(Request $request, $order_id)
    {
        $this->AuthCustomerLogin(); // Kiểm tra đăng nhập khách hàng

        $customer_id = Session::get('customer_id');

        // Lấy thông tin chi tiết đơn hàng, khách hàng, vận chuyển và thanh toán
        $order_detail = DB::table('tbl_order')
                            ->join('tbl_customer', 'tbl_order.customer_id', '=', 'tbl_customer.customer_id')
                            ->join('tbl_shipping', 'tbl_order.shipping_id', '=', 'tbl_shipping.shipping_id')
                            ->join('tbl_payment', 'tbl_order.payment_id', '=', 'tbl_payment.payment_id')
                            ->select('tbl_order.*', 'tbl_customer.*', 'tbl_shipping.*', 'tbl_payment.*')
                            ->where('tbl_order.order_id', $order_id)
                            ->where('tbl_order.customer_id', $customer_id) // Đảm bảo chỉ xem đơn hàng của chính mình
                            ->first();

        // Nếu không tìm thấy đơn hàng hoặc đơn hàng không thuộc về khách hàng này
        if (!$order_detail) {
            return redirect()->route('history')->with('error', 'Đơn hàng không tồn tại hoặc bạn không có quyền truy cập.');
        }

        // Lấy chi tiết các sản phẩm trong đơn hàng
        $order_products = DB::table('tbl_order_details')
                            ->join('tbl_product', 'tbl_order_details.product_id', '=', 'tbl_product.product_id')
                            ->where('tbl_order_details.order_id', $order_id)
                            ->select(
                                'tbl_order_details.*',
                                'tbl_product.product_name',
                                'tbl_product.product_image',
                                'tbl_product.product_price as product_base_price' // Giá gốc của sản phẩm
                            )
                            ->get();

        return view('pages.history.view_order_history_detail')
                    ->with('order_detail', $order_detail)
                    ->with('order_products', $order_products);
    }

}
