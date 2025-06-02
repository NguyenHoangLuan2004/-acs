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
    /**
     * Xử lý thanh toán qua MoMo.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function momo_payment(Request $request)
    {
        // Định nghĩa endpoint của MoMo
        $endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";

        // Thông tin cấu hình MoMo (nên được lưu trong file .env hoặc config)
        $partnerCode = 'MOMOBKUN20180529';
        $accessKey = 'klm05TvNBzhg7h7j';
        $secretKey = 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa';

        // Lấy dữ liệu từ request và xác thực/làm sạch
        // Sử dụng $request->input() để lấy dữ liệu từ cả GET và POST, hoặc $request->post() nếu chỉ muốn POST
        // Hoặc $request->get() nếu chỉ muốn GET.
        // Tốt nhất nên dùng $request->validate() để xác thực dữ liệu đầu vào.
        $orderInfo = $request->input('orderInfo', "Thanh toán qua MoMo"); // Lấy orderInfo từ request, nếu không có thì dùng default
        $amount = (int) str_replace(',', '', $request->input('total_momo', 0)); // Lấy total_momo từ request
        $redirectUrl = $request->input('redirectUrl', "http://laravel-web:8080/webbansach-laravel/public/checkout");
        $ipnUrl = $request->input('ipnUrl', "http://laravel-web:8080/webbansach-laravel/public/checkout");
        $extraData = $request->input('extraData', ""); // Lấy extraData từ request

        // MoMo yêu cầu orderId là duy nhất cho mỗi giao dịch.
        $orderId = 'ORDER_' . time() . '_' . uniqid(); 
        $requestId = time() . rand(1000, 9999);

        $requestType = "captureWallet";

        // Chuỗi rawHash để ký HMAC SHA256
        $rawHash = "accessKey=" . $accessKey .
                   "&amount=" . $amount .
                   "&extraData=" . $extraData .
                   "&ipnUrl=" . $ipnUrl .
                   "&orderId=" . $orderId .
                   "&orderInfo=" . $orderInfo .
                   "&partnerCode=" . $partnerCode .
                   "&redirectUrl=" . $redirectUrl .
                   "&requestId=" . $requestId .
                   "&requestType=" . $requestType;

        // Tạo chữ ký HMAC SHA256
        Log::info($rawHash); 
        $signature = hash_hmac("sha256", $rawHash, $secretKey);
        // Dữ liệu gửi đi cho MoMo
        $data = array(
            'partnerCode' => $partnerCode,
            'partnerName' => "Test", // Tên đối tác hiển thị trên MoMo
            "storeId" => "MomoTestStore", // ID cửa hàng của bạn trên MoMo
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

        // Gửi yêu cầu POST đến MoMo
        $result = $this->execPostRequest($endpoint, json_encode($data));
        $jsonResult = json_decode($result, true);
        dd($jsonResult); // Dùng dd() để debug kết quả trả về từ MoMo
        // Xử lý kết quả trả về từ MoMo
        if (isset($jsonResult['payUrl'])) {
            return redirect()->to($jsonResult['payUrl']);
        } else {
            // Xử lý trường hợp có lỗi từ MoMo hoặc không nhận được payUrl
            // Log lỗi, hiển thị thông báo cho người dùng, v.v.
            Log::error('MoMo payment error: ' . json_encode($jsonResult));
            return back()->withErrors(['momo_error' => 'Không thể tạo yêu cầu thanh toán MoMo. Vui lòng thử lại.']);
        }
    }


    private function execPostRequest($url, $data)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen($data)
        ));
        curl_setopt($ch, CURLOPT_TIMEOUT, 30); // Thêm timeout
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); // Thêm connect timeout

        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            Log::error('cURL error: ' . curl_error($ch));
            return false; // Trả về false hoặc ném exception nếu có lỗi cURL
        }
        curl_close($ch);
        return $result;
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

    $order_info = DB::table('tbl_order')
                    ->join('tbl_customer', 'tbl_order.customer_id', '=', 'tbl_customer.customer_id')
                    ->join('tbl_shipping', 'tbl_order.shipping_id', '=', 'tbl_shipping.shipping_id')
                    ->select('tbl_order.*', 'tbl_customer.*', 'tbl_shipping.*')
                    ->where('tbl_order.order_id', $order_id)
                    ->first();

    $order_details_list = DB::table('tbl_order_details') // <-- BIẾN NÀY CHỨA DANH SÁCH CHI TIẾT
                           ->where('order_id', $order_id)
                           ->get();

    $calculated_total_price = 0;
    foreach ($order_details_list as $detail) {
        $calculated_total_price += $detail->product_price * $detail->product_sales_quantity;
    }

    if (!$order_info) {
        return redirect()->back()->with('error', 'Không tìm thấy đơn hàng.');
    }

    return view('admin.order.view_order')
                 ->with('order_info', $order_info)
                 ->with('order_details_list', $order_details_list) // <-- BIẾN NÀY ĐƯỢC TRUYỀN
                 ->with('total_price', $calculated_total_price);
}

    public function delete_order($order_id)
    {
        $this->AuthLogin();
        DB::table('tbl_order')->where('order_id', $order_id)->delete();
        DB::table('tbl_order_details')->where('order_id', $order_id)->delete();
        return redirect()->back()->with('message', 'Xóa đơn hàng thành công!');
    }

    public function updateOrderStatus(Request $request, $order_id)
    {
        $this->AuthLogin();

        // 1. Lấy trạng thái mới từ form
        $new_order_status = $request->input('order_status');

        // 2. Cập nhật trạng thái đơn hàng trong cơ sở dữ liệu
        try {
            DB::table('tbl_order')
                ->where('order_id', $order_id)
                ->update(['order_status' => $new_order_status]);

            // Thiết lập thông báo thành công
            Session::flash('message', 'Cập nhật trạng thái đơn hàng thành công!');
            Session::flash('alert-type', 'success'); // Để hiển thị thông báo đẹp hơn (nếu bạn dùng SweetAlert/Toastr)

        } catch (\Exception $e) {
            // Xử lý lỗi nếu có
            Session::flash('message', 'Có lỗi xảy ra khi cập nhật trạng thái: ' . $e->getMessage());
            Session::flash('alert-type', 'error');
        }

        // 3. Chuyển hướng người dùng trở lại trang chi tiết đơn hàng
        return redirect()->back(); // Hoặc redirect()->route('admin.order.detail', ['order_id' => $order_id]);
    }
    public function showCustomerDetail($customer_id)
    {
    $customer = DB::table('tbl_customer')->where('customer_id', $customer_id)->first();

    return view('admin.order.customer_detail')->with('customer', $customer);
    }

}
