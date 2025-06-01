<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Models\Slider;
use App\Models\CatePost;
use App\Models\Customer;
use App\Models\Coupon;
use Mockery\Exception\InvalidCountException;
use Carbon\Carbon;
use Illuminate\Support\Str;

class MailController extends Controller
{
    public function send_mail(){
        $to_name = "Huân Vũ";
        $to_email = "vuhuan140619@gmail.com";
        $data = array("name"=>"Mail từ tài khoản khách hàng", "body"=>"Mail gửi về vấn đề hàng hóa");
    
        Mail::send('pages.mail.send_mail', $data, function($message) use ($to_name, $to_email) {
            $message->to($to_email)->subject('Test mail nhé');
            $message->from(config('mail.from.address'), config('mail.from.name'));
        });
        
        echo "Gửi Email thành công";   
        
    }    

    public function forget_password(Request $request){
        $category_post = CatePost::orderBy('cate_post_id', 'DESC')->get();
        $slider = Slider::orderBy('slider_id', 'DESC')->where('slider_status', '1')->take(4)->get();
        $meta_desc = "Quên mật khẩu";
        $meta_keywords = "Quên mật khẩu";
        $meta_title = "Quên mật khẩu";
        $url_canonical = $request->url();
        $category_product = DB::table('tbl_category_product')->where('category_status', '0')->orderby('category_id', 'desc')->get();
        $brand_product = DB::table('tbl_brand_product')->where('brand_status', '0')->orderby('brand_id', 'desc')->get();
        $all_product = DB::table('tbl_product')->where('product_status', '1')->orderby('product_id', 'desc')->limit(3)->get();
        return view('pages.checkout.forget_pass')->with('category_product', $category_product)->with('brand_product', $brand_product)->with('all_product', $all_product)->with(compact('meta_desc', 'meta_keywords', 'meta_title', 'url_canonical', 'category_post', 'slider'))->with('category_post', $category_post);
    }   

    public function recover_pass(Request $request) {
        $data = $request->all();
        $now = Carbon::now('Asia/Ho_Chi_Minh')->format('d-m-Y');
        $title_mail = "Lấy lại mật khẩu FriendsBook " . $now;
        $customer = Customer::where('customer_email', '=', $data['email_account'])->get();
        foreach ($customer as $key => $value) {
            $customer_id = $value->customer_id;
        }
        if ($customer) {
            $count_customer = $customer->count();
            if ($count_customer == 0) {
                return redirect()->back()->with('error', 'Email chưa được đăng ký để khôi phục mật khẩu');
            } else {
                $token_random = Str::random();
                $customer = Customer::find($customer_id);
                $customer->customer_token = $token_random;
                $customer->save();
    
                // Gửi mail
                $to_email = $data['email_account'];
                $link_reset_pass = url('/update-new-pass?email=' . $to_email . '&token=' . $token_random);
                $data = array(
                    "name" => $title_mail,
                    "body" => $link_reset_pass,
                    "email" => $data['email_account']
                ); 
                Mail::send('pages.checkout.forget_pass_notify', ['data' => $data], function($message) use ($title_mail, $data) {
                    $message->to($data['email'])->subject($title_mail);
                    $message->from($data['email'], $title_mail);
                });
                return redirect()->back()->with('message', 'Gửi mail thành công, vui lòng vào email để đặt lại mật khẩu');
            }
        }
    }
    
    public function update_new_pass(Request $request) {
        $category_post = CatePost::orderBy('cate_post_id', 'DESC')->get();
        $slider = Slider::orderBy('slider_id', 'DESC')->where('slider_status', '1')->take(4)->get();
        $meta_desc = "Quên mật khẩu";
        $meta_keywords = "Quên mật khẩu";
        $meta_title = "Quên mật khẩu";
        $url_canonical = $request->url();
        $category_product = DB::table('tbl_category_product')->where('category_status', '0')->orderby('category_id', 'desc')->get();
        $brand_product = DB::table('tbl_brand_product')->where('brand_status', '0')->orderby('brand_id', 'desc')->get();
        $all_product = DB::table('tbl_product')->where('product_status', '1')->orderby('product_id', 'desc')->limit(3)->get();
        return view('pages.checkout.new_pass')->with('category_product', $category_product)->with('brand_product', $brand_product)->with('all_product', $all_product)->with(compact('meta_desc', 'meta_keywords', 'meta_title', 'url_canonical', 'category_post', 'slider'))->with('category_post', $category_post);
    }

    public function reset_new_pass(Request $request){
    $data = $request->all();
    $token_random = Str::random();
    
    $customer = Customer::where('customer_email', '=', $data['email'])
        ->where('customer_token', '=', $data['token'])
        ->get();

    $count = $customer->count();

        if($count > 0){
            foreach($customer as $key => $cus){
                $customer_id = $cus->customer_id;
            }

            $reset = Customer::find($customer_id);
            $reset->customer_password = md5($data['password_account']); 
            $reset->customer_token = $token_random;
            $reset->save();

            return redirect('login-user')->with('message', 'Mật khẩu đã được cập nhật thành công');
        } else {
            return redirect('forget-password')->with('error', 'Vui lòng nhập lại email vì link đã quá hạn hoặc ko hợp lệ');
        }
    }

}