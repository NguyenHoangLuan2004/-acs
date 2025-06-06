<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BrandProduct extends Controller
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
    public function add_brand_product()
    {
        $this->AuthLogin();
        return view('admin.add_brand_product');
    }
    public function all_brand_product()
    {
        $this->AuthLogin();
        $all_brand_product = DB::table('tbl_brand_product')->get();
        $manager_brand_product = view('admin.all_brand_product')->with('all_brand_product', $all_brand_product);
        return view('admin_layout')->with('admin.all_brand_product', $manager_brand_product);
    }
    public function save_brand_product(Request $request)
    {
        $this->AuthLogin();
        $data = array();
        $data['brand_name'] = $request->brand_product_name;
        $data['brand_desc'] = $request->brand_product_desc;
        $data['brand_status'] = $request->brand_product_status;
        // dd($data);
        DB::table('tbl_brand_product')->insert($data);

        session()->put('message', 'Thêm nhà xuất bản thành công');
        return redirect()->route('add_brand_product');
    }
    public function Unactive_brand_product($brand_product_id)
    {
        $this->AuthLogin();
        DB::table('tbl_brand_product')->where('brand_id', $brand_product_id)->update(['brand_status' => 1]);
        session()->put('message', 'Ẩn nhà xuất bản thành công');
        return redirect()->route('all_brand_product');
    }
    public function Active_brand_product($brand_product_id)
    {
        $this->AuthLogin();
        DB::table('tbl_brand_product')->where('brand_id', $brand_product_id)->update(['brand_status' => 0]);
        session()->put('message', 'Hiện nhà xuất bản thành công');
        return redirect()->route('all_brand_product');
    }
    public function edit_brand_product($brand_product_id)
    {
        $this->AuthLogin();
        $edit_brand_product = DB::table('tbl_brand_product')->where('brand_id', $brand_product_id)->get();
        $manager_brand_product = view('admin.edit_brand_product')->with('edit_brand_product', $edit_brand_product);
        return view('admin_layout')->with('admin.edit_brand_product', $manager_brand_product);
    }
    public function update_brand_product(Request $request, $brand_product_id)
    {
        $this->AuthLogin();
        $data = array();
        $data['brand_name'] = $request->brand_product_name;
        $data['brand_desc'] = $request->brand_product_desc;

        DB::table('tbl_brand_product')->where('brand_id', $brand_product_id)->update($data);
        session()->put('message', 'Cập nhật nhà xuất bản thành công');
        return redirect()->route('all_brand_product');
    }
    public function delete_brand_product($brand_product_id)
    {
        $this->AuthLogin();
        DB::table('tbl_brand_product')->where('brand_id', $brand_product_id)->delete();
        session()->put('message', 'Xóa nhà xuất bản thành công');
        return redirect()->route('all_brand_product');
    }    

    // End function Admin page
    
        public function show_brand_home($brand_id)
    {
        $sort_by = request()->get('sort_by');

    // Danh sách tất cả brand để hiển thị sidebar/menu
    $brand_product = DB::table('tbl_brand_product')
        ->where('brand_status', '0')
        ->orderBy('brand_id', 'desc')
        ->get();

    // Query builder sản phẩm theo brand_id
    $brand_query = DB::table('tbl_product')
        ->join('tbl_brand_product', 'tbl_product.brand_id', '=', 'tbl_brand_product.brand_id')
        ->where('tbl_product.brand_id', $brand_id)
        ->where('product_status', '1'); // chỉ lấy sản phẩm đang hoạt động

    // Sắp xếp theo lựa chọn
    switch ($sort_by) {
        case 'tang_dan':
            $brand_query->orderBy('product_price', 'asc');
            break;
        case 'giam_dan':
            $brand_query->orderBy('product_price', 'desc');
            break;
        case 'kytu_az':
            $brand_query->orderBy('product_name', 'asc');
            break;
        case 'kytu_za':
            $brand_query->orderBy('product_name', 'desc');
            break;
        default:
            $brand_query->orderBy('product_id', 'desc');
            break;
    }

    // Lấy danh sách sản phẩm đã sắp xếp
    $brand_by_id = $brand_query->get();

    // Lấy tên brand
    $brand_name = DB::table('tbl_brand_product')
        ->where('brand_id', $brand_id)
        ->select('brand_name')
        ->first();

    return view('pages.brand.show_brand', [
        'brand_product' => $brand_product,
        'brand_id' => $brand_id,
        'brand_by_id' => $brand_by_id,
        'brand_name' => $brand_name,
        'current_sort_by' => $sort_by, // Gửi về để giữ lựa chọn dropdown
    ]);
    }

}