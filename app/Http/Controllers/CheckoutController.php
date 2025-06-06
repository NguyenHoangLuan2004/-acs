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

    public function processCheckout(Request $request)
{
    // Validate dữ liệu đầu vào
    $request->validate([
        'shipping_name'          => 'required|string|max:255',
        'shipping_email'         => 'required|email|max:255',
        'shipping_phone'         => 'required|string|max:20',
        'shipping_address_detail'=> 'required|string|max:255',
        'shipping_address'       => 'required|string|max:500', // Địa chỉ gộp (ẩn)
        'shipping_provinces'     => 'required|string|max:100', // Tỉnh/Thành phố (ẩn)
    ], [
        'shipping_address.required'    => 'Vui lòng chọn đầy đủ Phường/Xã, Quận/Huyện và nhập địa chỉ.',
        'shipping_provinces.required'  => 'Vui lòng chọn Tỉnh/Thành phố.',
    ]);

    // Lưu dữ liệu vào bảng tbl_shipping
    DB::table('tbl_shipping')->insert([
        'shipping_name'       => $request->shipping_name,
        'shipping_email'      => $request->shipping_email,
        'shipping_phone'      => $request->shipping_phone,
        'shipping_address'    => $request->shipping_address,      
        'shipping_provinces'  => $request->shipping_provinces,    
        'shipping_notes'      => $request->shipping_notes,
        'created_at'          => now(),
        'updated_at'          => now(),
    ]);

    return redirect()->back()->with('success', 'Thông tin giao hàng đã được lưu thành công!');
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
        $order_data['updated_at'] = Carbon::now(); // Cập nhật thời gian hiện tại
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

        $partnerCode = 'MOMOBKUN20180529';
        $accessKey = 'klm05TvNBzhg7h7j';
        $secretKey = 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa';
        $orderInfo = "Thanh toán qua MoMo"; 
        $amount = (int) str_replace(',', '', $request->input('total_momo', 0)); // Lấy total_momo từ request
        $orderId = time() . "";
        $requestId = time() . "";
        $redirectUrl = "http://laravel-web:8080/webbansach-laravel/public/checkout";
        $ipnUrl = "http://laravel-web:8080/webbansach-laravel/public/checkout";
        // $redirectPath = '/webbansach-laravel/public/order_success';
        // $ipnPath = '/webbansach-laravel/public/momo_ipn';

        // $redirectUrl = $ngrokPublicUrl . $redirectPath;
        // $ipnUrl = $ngrokPublicUrl . $ipnPath;
        $extraData = ""; 

        $requestType = "payWithATM";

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
        
        // Xử lý kết quả trả về từ MoMo
        if (isset($jsonResult['payUrl'])) {
            return redirect()->to($jsonResult['payUrl']);
        } else {
            Log::error('MoMo payment error: ' . json_encode($jsonResult));
            return back()->withErrors(['momo_error' => 'Không thể tạo yêu cầu thanh toán MoMo. Vui lòng thử lại.']);
        }
    }

    public function momoIpn(Request $request)
    {
        $payload = $request->all();
        Log::info('MoMo IPN (ATM) Received:', $payload);

        // Lấy thông tin cấu hình MoMo (phải khớp với lúc gửi request)
        $partnerCode = 'MOMOBKUN20180529';
        $accessKey = 'klm05TvNBzhg7h7j';
        $secretKey = 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa'; // Đảm bảo đúng SecretKey

        // 1. **Xác thực chữ ký của MoMo**
        // Chuỗi rawHash cho IPN (CẦN KIỂM TRA CHÍNH XÁC VỚI TÀI LIỆU MOBO ATM)
        // Đây là ví dụ chung, bạn cần điều chỉnh theo đúng tài liệu MoMo ATM.
        $rawHash = "accessKey=" . $accessKey .
                   "&amount=" . $payload['amount'] .
                   "&extraData=" . $payload['extraData'] .
                   "&message=" . $payload['message'] .
                   "&orderId=" . $payload['orderId'] .
                   "&orderInfo=" . $payload['orderInfo'] .
                   "&partnerCode=" . $partnerCode .
                   "&payType=" . $payload['payType'] .
                   "&requestId=" . $payload['requestId'] .
                   "&responseTime=" . $payload['responseTime'] .
                   "&resultCode=" . $payload['resultCode'] .
                   "&transId=" . $payload['transId'];
        
        $expectedSignature = hash_hmac('sha256', $rawHash, $secretKey);

        if ($expectedSignature === $payload['signature']) {
            // Chữ ký hợp lệ, tiếp tục xử lý
            $orderIdFromMomo = $payload['orderId'];
            $resultCode = $payload['resultCode'];
            $transId = $payload['transId']; 
            $amountPaid = $payload['amount']; // Số tiền thực tế đã thanh toán

            // Tìm đơn hàng trong DB của bạn
            $order = DB::table('tbl_order')->where('order_id', $orderIdFromMomo)->first();

            if ($order) {
                if ($resultCode == 0) {
                    // **Giao dịch thành công**
                    // Cập nhật trạng thái đơn hàng (đảm bảo không cập nhật lại nếu đã thành công)
                    if ($order->order_status != 'Đã thanh toán') {
                        DB::table('tbl_order')
                            ->where('order_id', $orderIdFromMomo)
                            ->update([
                                'order_status' => 'Đã thanh toán',
                                'payment_status' => 'Đã thanh toán',
                                'payment_method' => 'ATM MoMo', // Ghi rõ phương thức
                                'momo_trans_id' => $transId, // Lưu mã giao dịch MoMo
                                'amount_paid' => $amountPaid, // Lưu số tiền thực tế đã thanh toán
                                'updated_at' => Carbon::now()
                            ]);
                        Log::info('MoMo IPN (ATM): Order ' . $orderIdFromMomo . ' updated to success.');

                        // **Xóa giỏ hàng**
                        // Cần logic để xóa giỏ hàng của khách hàng cụ thể.
                        // Nếu bạn có customer_id trong bảng order:
                        // $customerId = $order->customer_id; 
                        // Cart::byCustomerId($customerId)->destroy(); // (Nếu thư viện Cart hỗ trợ)
                        // Hoặc bạn có thể lưu một flag vào session để trang return xóa giỏ hàng:
                        // Session::put('should_clear_cart', true); 
                    } else {
                        Log::info('MoMo IPN (ATM): Order ' . $orderIdFromMomo . ' already marked as paid. Skipping update.');
                    }
                } else {
                    // Giao dịch thất bại hoặc bị hủy
                    DB::table('tbl_order')
                        ->where('order_id', $orderIdFromMomo)
                        ->update([
                            'order_status' => 'Thanh toán thất bại',
                            'payment_status' => 'Thanh toán thất bại',
                            'momo_trans_id' => $transId,
                            'updated_at' => Carbon::now()
                        ]);
                    Log::info('MoMo IPN (ATM): Order ' . $orderIdFromMomo . ' updated to failed. Result code: ' . $resultCode);
                }
                // Trả về phản hồi cho MoMo
                return response()->json(['RspCode' => '00', 'Message' => 'Success']);
            } else {
                Log::warning('MoMo IPN (ATM): Order ' . $orderIdFromMomo . ' not found in DB.');
                return response()->json(['RspCode' => '01', 'Message' => 'Order not found']);
            }
        } else {
            // Chữ ký không hợp lệ
            Log::error('MoMo IPN (ATM): Invalid signature for Order ' . $payload['orderId']);
            return response()->json(['RspCode' => '97', 'Message' => 'Invalid signature']);
        }
    }

    /**
     * Xử lý Redirect URL từ MoMo (GET request)
     */
    public function orderSuccess(Request $request)
    {
        // Log dữ liệu khi người dùng quay lại
        Log::info('MoMo Redirect (ATM) Hit:', $request->all());

        $orderId = $request->input('orderId'); 
        $order = null;
        if ($orderId) {
            $order = DB::table('tbl_order')->where('order_id', $orderId)->first();
        }

        if ($order && $order->payment_status == 'Đã thanh toán') { // Dựa vào trạng thái trong DB
            Session::flash('message', 'Đơn hàng của bạn đã được thanh toán thành công!');
            // Nếu bạn đã đặt flag để xóa giỏ hàng trong IPN:
            // if (Session::has('should_clear_cart') && Session::get('should_clear_cart')) {
            //     Cart::destroy();
            //     Session::forget('should_clear_cart');
            // }
            // Hoặc bạn có thể gọi Cart::destroy() ở đây nếu nó an toàn và không gây lỗi.
        } elseif ($order && $order->payment_status == 'Thanh toán thất bại') {
            Session::flash('error', 'Thanh toán đơn hàng thất bại. Vui lòng thử lại!');
        } else {
            // Trường hợp này có thể do IPN chưa kịp cập nhật DB hoặc lỗi khác
            Session::flash('info', 'Đơn hàng của bạn đang chờ xử lý hoặc có lỗi xảy ra. Vui lòng kiểm tra lại trạng thái đơn hàng.');
        }

        // Load dữ liệu cho view
        $category_product = DB::table('tbl_category_product')->where('category_status', '0')->orderby('category_id', 'desc')->get();
        $brand_product = DB::table('tbl_brand_product')->where('brand_status', '0')->orderby('brand_id', 'desc')->get();
        
        return view('pages.checkout.handcash') // Hoặc view hiển thị trạng thái đơn hàng
            ->with('category_product', $category_product)
            ->with('brand_product', $brand_product)
            ->with('customer_name', Session::get('customer_name'));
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
