<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryProduct extends Controller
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
    public function add_category_product()
    {
        $this->AuthLogin();
        return view('admin.add_category_product');
    }
    public function all_category_product()
    {
        $this->AuthLogin();
        $all_category_product = DB::table('tbl_category_product')->get();
        $manager_category_product = view('admin.all_category_product')->with('all_category_product', $all_category_product);
        return view('admin_layout')->with('admin.all_category_product', $manager_category_product);
    }
    public function save_category_product(Request $request)
    {
        $this->AuthLogin();
        $data = array();
        $data['category_name'] = $request->category_product_name;
        $data['category_desc'] = $request->category_product_desc;
        $data['category_status'] = $request->category_product_status;

        DB::table('tbl_category_product')->insert($data);

        session()->put('message', 'Thêm danh mục sản phẩm thành công');
        return redirect()->route('add_category_product');
    }
    public function Unactive_category_product($category_product_id)
    {
        $this->AuthLogin();
        DB::table('tbl_category_product')->where('category_id', $category_product_id)->update(['category_status' => 1]);
        session()->put('message', 'Ẩn danh mục sản phẩm thành công');
        return redirect()->route('all_category_product');
    }
    public function Active_category_product($category_product_id)
    {
        $this->AuthLogin();
        DB::table('tbl_category_product')->where('category_id', $category_product_id)->update(['category_status' => 0]);
        session()->put('message', 'Hiện danh mục sản phẩm thành công');
        return redirect()->route('all_category_product');
    }
    public function edit_category_product($category_product_id)
    {
        $this->AuthLogin();
        $edit_category_product = DB::table('tbl_category_product')->where('category_id', $category_product_id)->get();
        $manager_category_product = view('admin.edit_category_product')->with('edit_category_product', $edit_category_product);
        return view('admin_layout')->with('admin.edit_category_product', $manager_category_product);
    }
    public function update_category_product(Request $request, $category_product_id)
    {
        $this->AuthLogin();
        $data = array();
        $data['category_name'] = $request->category_product_name;
        $data['category_desc'] = $request->category_product_desc;

        DB::table('tbl_category_product')->where('category_id', $category_product_id)->update($data);
        session()->put('message', 'Cập nhật danh mục sản phẩm thành công');
        return redirect()->route('all_category_product');
    }
    public function delete_category_product($category_product_id)
    {
        $this->AuthLogin();
        DB::table('tbl_category_product')->where('category_id', $category_product_id)->delete();
        session()->put('message', 'Xóa danh mục sản phẩm thành công');
        return redirect()->route('all_category_product');
    }    

    // End function Admin page
    
    public function show_category_home($category_id)
{
    $sort_by = request()->get('sort_by');

    // Lấy tất cả danh mục sản phẩm (cho sidebar hoặc menu)
    $category_product = DB::table('tbl_category_product')
        ->where('category_status', '0')
        ->orderBy('category_id', 'desc')
        ->get();

    // Lấy tất cả thương hiệu sản phẩm (cho sidebar hoặc menu)
    $brand_product = DB::table('tbl_brand_product')
        ->where('brand_status', '0')
        ->orderBy('brand_id', 'desc')
        ->get();

    // Truy vấn danh sách sản phẩm thuộc danh mục
    $products_query = DB::table('tbl_product')
        ->join('tbl_category_product', 'tbl_product.category_id', '=', 'tbl_category_product.category_id')
        ->where('tbl_product.category_id', $category_id)
        ->where('tbl_product.product_status', '1');

    // Áp dụng logic sắp xếp nếu có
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

    // Lấy danh sách sản phẩm (collection)
    $category_by_id = $products_query->get();

    // Lấy tên danh mục
    $category_info = DB::table('tbl_category_product')
        ->where('category_id', $category_id)
        ->select('category_name')
        ->first();

    $category_name = $category_info ? $category_info->category_name : 'Danh mục không tồn tại';

    return view('pages.category.show_category', [
        'category_product' => $category_product,
        'brand_product' => $brand_product,
        'category_id' => $category_id,
        'category_by_id' => $category_by_id,
        'category_name' => $category_name,
        'current_sort_by' => $sort_by,
    ]);
}

}