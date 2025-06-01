<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Gloudemans\Shoppingcart\Facades\Cart; // Import the Cart facade
use Illuminate\Support\Facades\Redirect;

class FavoriteController extends Controller
{
    public function save_favorite(Request $request){
        $productId = $request->productid_hidden;
        $quantity = $request->qty; // Default quantity to 1 if not provided
        $category_product = DB::table('tbl_category_product')->where('category_status', '0')->orderby('category_id', 'desc')->get();
        $brand_product = DB::table('tbl_brand_product')->where('brand_status', '0')->orderby('brand_id', 'desc')->get();
        $product_info = DB::table('tbl_product')->where('product_id', $productId)->first();
        // Cart::add('293ad', 'Product 1', 1, 9.99, 550);
        $data['id'] = $product_info->product_id;
        $data['qty'] = $quantity;
        $data['name'] = $product_info->product_name;
        $data['price'] = $product_info->product_price;
        $data['weight'] = '123';
        $data['options']['image'] = $product_info->product_image;
        Cart::add($data); 
        // Cart::destroy(); // Clear the cart before adding new items
        return Redirect::to('/show-favorite');
        // return view('pages.cart.show_cart')->with('category_product', $category_product);
    }

    public function show_favorite(Request $request){
        $category_product = DB::table('tbl_category_product')->where('category_status', '0')->orderby('category_id', 'desc')->get();
        $brand_product = DB::table('tbl_brand_product')->where('brand_status', '0')->orderby('brand_id', 'desc')->get();
        return view('pages.sanpham.show_favorite')->with('category_product', $category_product)->with('brand_product', $brand_product)->with('cart_content', Cart::content())->with('total', Cart::total())->with('subtotal', Cart::subtotal())->with('tax', Cart::tax());
    }
    
    public function delete_favorite($rowId){
        Cart::update($rowId, 0); // Set the quantity to 0 to remove the item from the cart
        return Redirect::to('/show-favorite');
    }

}
