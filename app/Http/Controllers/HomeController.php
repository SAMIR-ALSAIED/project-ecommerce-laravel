<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    // الصفحة الرئيسية
    public function Homepage()
    {
        $categories = Category::all(); 
        $products = Product::paginate(8);
        return view('front.home', compact('categories', 'products'));
    }






    
    // صفحة المنتجات
    public function Getproducts()
    {
        $categories = Category::withCount('products')->get();
        $products = Product::paginate(9);
        return view('front.product', compact('categories', 'products'));
    }

    // تفاصيل المنتج
    public function productdetail($id)
    {
        $products = Product::findOrFail($id);
        return view('front.productdetail', compact('products'));
    }

  
}
