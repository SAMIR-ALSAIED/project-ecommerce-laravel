<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
   
    // public function index()
    // {

    //       $cartProducts = Product::paginate(1);

    

    //     return view('front.Cart',compact('cartProducts'));
    // }

   

    public function index()
{
    $userId = Auth::id();
    // $Products = Cart::with('product')->where('user_id', $userId)->get();
$Products= Cart::with('product')->where('user_id', Auth::id())->get();


    return view('front.Cart', compact('Products'));
}


    
public function AddProductCart(Request $request, $productId)
{
    $userId = Auth::id();

    // لو المنتج موجود بالفعل في الكارت
    $cartItem = Cart::where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->first();

    if($cartItem){
        $cartItem->quantity++;
        $cartItem->save();
    } else {
        Cart::create([
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => 1
        ]);
    }

    return redirect()->route('product.cart')->with('success', 'Product added to cart!');
}

public function updateQuantity(Request $request, $id)
{
    $cartItem = Cart::findOrFail($id);

    // التحقق من القيمة المرسلة
    $quantity = max(1, (int)$request->quantity);

    $cartItem->quantity = $quantity;
    $cartItem->save();

    return redirect()->back()->with('success', 'تم تحديث سلة المشتريات بنجاح');
}



public function removeProduct($id)
{
    // جلب عنصر الكارت حسب الـ id
    $cartItem = Cart::findOrFail($id);

    // حذف العنصر
    $cartItem->delete();

    // إعادة التوجيه مع رسالة نجاح
    return redirect()->back()->with('success', 'تم حذف المنتج من سلة الشراء');
}






}





    

