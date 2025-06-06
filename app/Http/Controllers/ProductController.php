<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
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
    public function add_product()
    {
        $this->AuthLogin();
        $category_product = DB::table('tbl_category_product')->orderby('category_id', 'desc')->get();
        $brand_product = DB::table('tbl_brand_product')->orderby('brand_id', 'desc')->get();
        //$manager_category_product = view('admin.add_product')->with('category_product', $category_product);
        return view('admin.add_product')->with('category_product', $category_product)->with('brand_product', $brand_product);
    }
    
    public function all_product()
    {
        $this->AuthLogin();
        $all_product = DB::table('tbl_product')
            ->join('tbl_category_product', 'tbl_category_product.category_id', '=', 'tbl_product.category_id')
            ->join('tbl_brand_product', 'tbl_brand_product.brand_id', '=', 'tbl_product.brand_id')
            ->select(
                'tbl_product.*',
                'tbl_category_product.category_name',
                'tbl_brand_product.brand_name'
            )
            ->orderBy('tbl_product.product_id', 'desc')
            ->paginate(10); 

        $manager_product = view('admin.all_product')->with('all_product', $all_product);
        return view('admin_layout')->with('admin.all_product', $manager_product);
    }

    public function save_product(Request $request)
    {
        $this->AuthLogin();
        $data = array();
        $data['product_name'] = $request->product_name;
        $data['product_desc'] = $request->product_desc;
        $data['product_content'] = $request->product_content;
        $data['product_price'] = $request->product_price;
        $data['category_id'] = $request->product_category;
        $data['brand_id'] = $request->product_brand;
        $data['product_status'] = $request->product_status;
        $get_image = $request->file('product_image');
        if ($get_image) {
            $get_name_image = $get_image->getClientOriginalName();
            $name_image = current(explode('.', $get_name_image));
            $new_image = $name_image . rand(0, 99) . '.' . $get_image->getClientOriginalExtension();
            $get_image->move('uploads/product', $new_image);
            $data['product_image'] = $new_image;
            DB::table('tbl_product')->insert($data);
            session()->put('message', 'Thêm sản phẩm thành công');
            return redirect()->route('add_product');
        }
        $data['product_image'] = '';
        DB::table('tbl_product')->insert($data);
        session()->put('message', 'Thêm sản phẩm thành công');
        return redirect()->route('add_product');      
    }
    public function Unactive_product($product_id)
    {
        $this->AuthLogin();
        DB::table('tbl_product')->where('product_id', $product_id)->update(['product_status' => 1 ]);
        session()->put('message', 'Hiện sản phẩm thành công');
        return redirect()->route('all_product');
    }
    public function Active_product($product_id)
    {
        $this->AuthLogin();
        DB::table('tbl_product')->where('product_id', $product_id)->update(['product_status' => 0]);
        session()->put('message', 'Ẩn sản phẩm thành công');
        return redirect()->route('all_product');
    }
    public function edit_product($product_id)
    {
        $this->AuthLogin();
    $edit_product = DB::table('tbl_product')
        ->join('tbl_category_product', 'tbl_product.category_id', '=', 'tbl_category_product.category_id')
        ->join('tbl_brand_product', 'tbl_product.brand_id', '=', 'tbl_brand_product.brand_id')
        ->where('product_id', $product_id)
        ->select('tbl_product.*', 'tbl_category_product.category_name', 'tbl_brand_product.brand_name')
        ->get();
    $category_product = DB::table('tbl_category_product')->orderby('category_id', 'desc')->get();
    $brand_product = DB::table('tbl_brand_product')->orderby('brand_id', 'desc')->get();

    $manager_product = view('admin.edit_product')
        ->with('edit_product', $edit_product)
        ->with('category_product', $category_product)
        ->with('brand_product', $brand_product);

    return view('admin_layout')->with('admin.edit_product', $manager_product);
    }

    public function update_product(Request $request, $product_id)
    {
        $this->AuthLogin();
        $data = array();
        $data['product_name'] = $request->product_name;
        $data['product_desc'] = $request->product_desc;
        $data['product_content'] = $request->product_content;
        $data['product_price'] = $request->product_price;
        $data['category_id'] = $request->product_category;
        $data['brand_id'] = $request->product_brand;
        $get_image = $request->file('product_image');
        if ($get_image) {
            $get_name_image = $get_image->getClientOriginalName();
            $name_image = current(explode('.', $get_name_image));
            $new_image = $name_image . rand(0, 99) . '.' . $get_image->getClientOriginalExtension();
            $get_image->move('uploads/product', $new_image);
            $data['product_image'] = $new_image;
            DB::table('tbl_product')->where('product_id', $product_id)->update($data);
            session()->put('message', 'Cập nhật sản phẩm thành công');
            return redirect()->route('all_product');
        }
        DB::table('tbl_product')->where('product_id', $product_id)->update($data);
        session()->put('message', 'Cập nhật sản phẩm thành công');
        return redirect()->route('all_product');
    }

    public function delete_product($product_id)
    {
        $this->AuthLogin();
        DB::table('tbl_product')->where('product_id', $product_id)->delete();
        session()->put('message', 'Xóa sản phẩm thành công');
        return redirect()->route('all_product');    
    }
    
    // End function Admin page

    public function details_product($product_id)
{
    $category_product = DB::table('tbl_category_product')
        ->where('category_status', 0)
        ->orderBy('category_id', 'desc')
        ->get();

    $brand_product = DB::table('tbl_brand_product') 
        ->where('brand_status', 0)
        ->orderBy('brand_id', 'desc')
        ->get();

    $details_product = DB::table('tbl_product')
        ->join('tbl_category_product', 'tbl_category_product.category_id', '=', 'tbl_product.category_id')
        ->join('tbl_brand_product', 'tbl_brand_product.brand_id', '=', 'tbl_product.brand_id')
        ->where('tbl_product.product_id', $product_id)
        ->get();

    $category_id = null;
    foreach ($details_product as $value) {
        $category_id = $value->category_id;
    }

    $relate_product = DB::table('tbl_product')
        ->join('tbl_category_product', 'tbl_category_product.category_id', '=', 'tbl_product.category_id')
        ->where('tbl_category_product.category_id', $category_id)
        ->whereNotIn('tbl_product.product_id', [$product_id])
        ->limit(40)
        ->get();

    return view('pages.sanpham.show_details', [
        'category_product' => $category_product,
        'brand_product' => $brand_product,
        'product_id' => $product_id,
        'product_details' => $details_product,
        'relate' => $relate_product,
    ]);
}
}

