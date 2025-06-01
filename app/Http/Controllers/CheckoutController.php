<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Gloudemans\Shoppingcart\Facades\Cart; 
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;


class CheckoutController extends Controller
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

    public function login_checkout()
    {
        $category_product = DB::table('tbl_category_product')->where('category_status', '0')->orderby('category_id', 'desc')->get();
        $brand_product = DB::table('tbl_brand_product')->where('brand_status', '0')->orderby('brand_id', 'desc')->get();
        return view('pages.checkout.login_checkout')->with('category_product', $category_product)->with('brand_product', $brand_product);
    }

    public function add_customer(Request $request)
    {
        $data = array();
        $data['customer_name'] = $request->customer_name;
        $data['customer_email'] = $request->customer_email;
        $data['customer_password'] = md5($request->customer_password);
        $data['customer_phone'] = $request->customer_phone;   
        $data['customer_birthday'] = $request->customer_birthday;  
        $customer_id = DB::table('tbl_customer')->insertGetId($data);
        session()->put('customer_id', $customer_id);
        session()->put('customer_name', $request->customer_name);
        return redirect('/checkout');
    }

    public function checkout()
    {
        $category_product = DB::table('tbl_category_product')->where('category_status', '0')->orderby('category_id', 'desc')->get();
        $brand_product = DB::table('tbl_brand_product')->where('brand_status', '0')->orderby('brand_id', 'desc')->get();
        $total_after = (int) str_replace(',', '', Cart::total());
        // return view('pages.checkout.show_checkout')->with('category_product', $category_product);
        return view('pages.checkout.show_checkout', compact('total_after'))->with('category_product', $category_product)->with('brand_product', $brand_product)->with('customer_name', Session::get('customer_name'));
    }


    public function logout()
    {
        session()->forget('customer_id');
        session()->forget('customer_name');
        return redirect('/login-checkout');
    }

    public function login_customer(Request $request)
    {
        $email = $request->customer_email;   
        $password = md5($request->customer_password); // Hash the password using md5
        $result = DB::table('tbl_customer')->where('customer_email', $email)->where('customer_password', $password)->first();
        if ($result) {
            Session::put('customer_id', $result->customer_id);       
            return redirect('/checkout'); // Redirect to the homepage after successful login
        } else {
            return redirect('/login-checkout');
        }
        
    }

    public function order_place(Request $request)
    {
       // 1. Lưu thông tin shipping vào tbl_shipping
        $data = array();
        $data['shipping_name'] = $request->shipping_name;
        $data['shipping_email'] = $request->shipping_email;
        $data['shipping_phone'] = $request->shipping_phone;
        $data['shipping_address'] = $request->shipping_address;
        $data['shipping_provinces'] = $request->shipping_provinces;
        $data['shipping_notes'] = $request->shipping_notes;

        $shipping_id = DB::table('tbl_shipping')->insertGetId($data);
        Session::put('shipping_id', $shipping_id);

        // 2. Sau đó xử lý tiếp thanh toán & đơn hàng
        Log::info('Giá trị payment_option từ request:', ['payment_option' => $request->payment_option]);
        $payment_data = array();
        $payment_data['payment_method'] = $request->payment_option;
        $payment_data['payment_status'] = 'Đang chờ xử lý';
        $payment_id = DB::table('tbl_payment')->insertGetId($payment_data);

        $order_data = array();
        $order_data['customer_id'] = Session::get('customer_id');
        $order_data['shipping_id'] = $shipping_id;
        $order_data['payment_id'] = $payment_id;
        $order_data['created_at'] = Carbon::now(); // Sử dụng Carbon để lấy thời gian hiện tại
        $order_data['order_total'] = str_replace(',', '', Cart::total()); // dùng thư viện Cart
        $order_data['order_status'] = 'Đang xử lý';

        $order_id = DB::table('tbl_order')->insertGetId($order_data);

        // 3. Lưu chi tiết giỏ hàng
        $content = Cart::content();
        foreach($content as $v_content){
            $order_d_data = array();
            $order_d_data['order_id'] = $order_id;
            $order_d_data['product_id'] = $v_content->id;
            $order_d_data['product_name'] = $v_content->name;
            $order_d_data['product_price'] = $v_content->price;
            $order_d_data['product_sales_quantity'] = $v_content->qty;
            DB::table('tbl_order_details')->insert($order_d_data);
        }
        if ($request->payment_option == 1) {
            cart::destroy(); // Xóa giỏ hàng sau khi đặt hàng thành công
            $category_product = DB::table('tbl_category_product')->where('category_status', '0')->orderby('category_id', 'desc')->get();
            $brand_product = DB::table('tbl_brand_product')->where('brand_status', '0')->orderby('brand_id', 'desc')->get();
            return view('pages.checkout.handcash')->with('category_product', $category_product)->with('brand_product', $brand_product)->with('customer_name', Session::get('customer_name'));
        } elseif ($request->payment_option == 2) {
        
        return redirect('/momo_payment')->with('total_momo', str_replace(',', '', Cart::total()));
        }
    }

    public function execPostRequest($url, $data)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen($data))
        );
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
        // Execute request
        $result = curl_exec($ch);
        // Close connection
        curl_close($ch);
        return $result;
    }


    public function momo_payment(Request $request)
    {

        $endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";

        $partnerCode = 'MOMOBKUN20180529';
        $accessKey = 'klm05TvNBzhg7h7j';
        $secretKey = 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa';
        $orderInfo = "Thanh toán qua QR MoMo";
        $amount = $request->input('total_momo'); 
        $orderId = time() . "";
        $redirectUrl = "http://127.0.0.1:8000/checkout";  
        $ipnUrl = "http://127.0.0.1:8000/checkout";      
        $extraData = "";
        $requestId = time() . "";
        $requestType = "captureWallet";

        $rawHash = "accessKey=" . $accessKey
            . "&amount=" . $amount
            . "&extraData=" . $extraData
            . "&ipnUrl=" . $ipnUrl
            . "&orderId=" . $orderId
            . "&orderInfo=" . $orderInfo
            . "&partnerCode=" . $partnerCode
            . "&redirectUrl=" . $redirectUrl
            . "&requestId=" . $requestId
            . "&requestType=" . $requestType;

        $signature = hash_hmac("sha256", $rawHash, $secretKey);

        $data = array(
            'partnerCode' => $partnerCode,
            'partnerName' => "Test",
            "storeId" => "MomoTestStore",
            'requestId' => $requestId,
            'amount' => $amount,
            'orderId' => $orderId,
            'orderInfo' => $orderInfo,
            'redirectUrl' => $redirectUrl,
            'ipnUrl' => $ipnUrl,
            'lang' => 'vi',
            'extraData' => $extraData,
            'requestType' => $requestType,
            'signature' => $signature
        );

        // Gửi request
        $result = $this->execPostRequest($endpoint, json_encode($data));
        $jsonResult = json_decode($result, true);
        dd($jsonResult);
        // Chuyển hướng người dùng đến mã QR để thanh toán
        return redirect()->to($jsonResult['payUrl']);
        }

    // Admin

    public function manage_order()
    {
        $this->AuthLogin();
        $all_order = DB::table('tbl_order')
            ->join('tbl_customer', 'tbl_order.customer_id', '=', 'tbl_customer.customer_id')
            ->select('tbl_order.*', 'tbl_customer.customer_name')
            ->orderby('tbl_order.order_id', 'desc')
            ->get();
        $manager_order = view('admin.order.manage_order')->with('all_order', $all_order);
        return view('admin_layout')->with('admin.order.manage_order', $manager_order);
    }

    public function view_order($order_id)
    {
        $this->AuthLogin();
        $order_by_id = DB::table('tbl_order')
            ->join('tbl_customer', 'tbl_order.customer_id', '=', 'tbl_customer.customer_id')
            ->join('tbl_shipping', 'tbl_order.shipping_id', '=', 'tbl_shipping.shipping_id')
            ->join('tbl_order_details', 'tbl_order.order_id', '=', 'tbl_order_details.order_id')
            ->select('tbl_order.*', 'tbl_customer.*', 'tbl_shipping.*', 'tbl_order_details.*')
            ->where('tbl_order.order_id', $order_id)
            ->first();
        $manager_order_by_id = view('admin.order.view_order')->with('order_by_id', $order_by_id);
        return view('admin_layout')->with('admin.order.view_order', $manager_order_by_id);
        
    }
    public function delete_order($order_id)
    {
        $this->AuthLogin();
        DB::table('tbl_order')->where('order_id', $order_id)->delete();
        DB::table('tbl_order_details')->where('order_id', $order_id)->delete();
        return redirect()->back()->with('message', 'Xóa đơn hàng thành công!');
    }

    public function showCustomerDetail($customer_id)
    {
    $customer = DB::table('tbl_customer')->where('customer_id', $customer_id)->first();

    return view('admin.order.customer_detail')->with('customer', $customer);
    }

}
