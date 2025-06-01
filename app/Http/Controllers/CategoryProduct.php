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
        session()->put('message', 'Hiện danh mục sản phẩm thành công');
        return redirect()->route('all_category_product');
    }
    public function Active_category_product($category_product_id)
    {
        $this->AuthLogin();
        DB::table('tbl_category_product')->where('category_id', $category_product_id)->update(['category_status' => 0]);
        session()->put('message', 'Ẩn danh mục sản phẩm thành công');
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
   // Lấy giá trị sắp xếp từ URL (query parameter 'sort_by')
        $sort_by = request()->get('sort_by');

        // Lấy thông tin chi tiết danh mục
        // Sử dụng first() thay vì get() nếu bạn chỉ muốn lấy 1 bản ghi
        $category_info = DB::table('tbl_category_product')
                            ->where('category_id', $category_id)
                            ->first();
        $category_name = $category_info ? $category_info->category_name : 'Danh mục không tồn tại';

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

        // Khởi tạo query builder cho sản phẩm trong danh mục hiện tại
        $products_query = DB::table('tbl_product')
                            ->where('product_status', '1') // Đảm bảo sản phẩm đang hoạt động
                            ->where('category_id', $category_id); // Lọc theo category_id

        // Áp dụng logic sắp xếp dựa trên giá trị $sort_by
        switch ($sort_by) {
            case 'tang_dan': // Giá tăng dần
                $products_query->orderBy('product_price', 'asc');
                break;
            case 'giam_dan': // Giá giảm dần
                $products_query->orderBy('product_price', 'desc');
                break;
            case 'kytu_az': // Tên A đến Z
                $products_query->orderBy('product_name', 'asc');
                break;
            case 'kytu_za': // Tên Z đến A
                $products_query->orderBy('product_name', 'desc');
                break;
            case 'none': // Không sắp xếp cụ thể, có thể là mặc định hoặc theo ID mới nhất
            default:
                $products_query->orderBy('product_id', 'desc'); // Mặc định sắp xếp theo ID mới nhất
                break;
        }

        // Lấy dữ liệu sản phẩm đã được lọc và sắp xếp
        $all_product = $products_query->get();

        // === CHỈ GIỮ LẠI DUY NHẤT DÒNG RETURN NÀY ===
        return view('pages.category.show_category', [
            'category_product' => $category_product, // Danh mục cho sidebar
            'brand_product' => $brand_product,       // Thương hiệu cho sidebar
            'category_id' => $category_id,           // ID danh mục hiện tại
            'category_by_id' => $category_by_id,      // Thông tin chi tiết danh mục (đã đổi tên biến để tránh nhầm lẫn)
            'category_name' => $category_name,       // Tên danh mục hiện tại
            'current_sort_by'=> $sort_by,           // Giá trị sắp xếp hiện tại (cho sticky dropdown)
            'all_product' => $all_product,           // DANH SÁCH SẢN PHẨM ĐÃ LỌC VÀ SẮP XẾP
        ]);
}

}