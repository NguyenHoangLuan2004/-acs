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

}
