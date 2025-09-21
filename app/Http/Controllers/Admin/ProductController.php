<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Pagination\Paginator;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(){

        $products=Product::paginate(6);

        return view('admin.bages.products.index' ,compact('products'));


    }

    public function create(){
        $catgories= Category::all();

        return view('admin.bages.products.create',compact('catgories'));

    }

    // public function store(Request $request)
    // {
    //     $data = $request->validate([
    //         'name' => ['required','string'],
    //         'price' => ['required','string'],
    //         'description' => ['required','max:80'],
            
    //     ]);
    
    //     $product = new Product();
    //     $product->name = $request->name;
    //     $product->price = $request->price;
    //     $product->description = $request->description;
    //     $product->category_id = $request->Category;
    //     $product->save();
    
    //     return redirect()->route('product.index')->with('success','تم إضافة المنتج بنجاح');
    // }


    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required','string'],
            'price'       => ['required','string'],
            'description' => ['required','max:200'],
            'image'       => ['nullable','image','mimes:jpg,jpeg,png,gif,webp','max:2048'],
            'Category'    => ['required','integer']
        ]);
    
        $product = new Product();
        $product->name= $request->name;
        $product->price= $request->price;
        $product->description= $request->description;
        $product->category_id= $request->Category;
    
        if ($request->hasFile('image')) {
            $fileName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $fileName);
            $product->image = $fileName; 
        }
    
        $product->save();
    
        return redirect()->route('product.index')->with('success','تم إضافة المنتج بنجاح');
    }
    









    
    public function edit($id){
  
        $products = Product::findOrFail($id);
        $categories = Category::all();
        
        return view('admin.bages.products.edit', compact('products', 'categories'));
        

    }


    // public function update(Request $request ,$id){
    //     $data = $request->validate([
    //         'name' => ['required','string'],
    //         'price' => ['required','string'],
    //         'description' => ['required','max:80'],
    //             'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:3048',

            
            
    //     ]);

  

    //     $product=Product::findOrFail($id);

                
    //     if ($request->hasFile('image')) {
    //         $fileName = time().'.'.$request->image->extension();
    //         $request->image->move(public_path('images'), $fileName);
    //         $product->image = $fileName; 
    //     }

    //     $product->name = $request->name;
    //     $product->price = $request->price;
    //     $product->description = $request->description;
    //     $product->category_id = $request->Category;

    //     $product->update(); 
    //     return redirect()->route('product.index')->with('update','تم تعديل المنتج بنجاح');


 

    // }

    public function update(Request $request, $id){
        $data = $request->validate([
            'name'        => ['required','string'],
            'price'       => ['required','string'],
            'description' => ['required','max:200'],
            'Category'    => ['required','integer'],
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,gif|max:3048',
        ]);
    
        $product = Product::findOrFail($id);
    
        // حذف الصورة القديمة لو فيه صورة جديدة
        if ($request->hasFile('image')) {
            if ($product->image && file_exists(public_path('images/' . $product->image))) {
                unlink(public_path('images/' . $product->image));
            }
    
            $fileName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $fileName);
            $product->image = $fileName;
        }
    
        // تحديث باقي البيانات
        $product->name = $data['name'];
        $product->price = $data['price'];
        $product->description = $data['description'];
        $product->category_id = $data['Category'];
    
        $product->save();
    
        return redirect()->route('product.index')->with('update','تم تعديل المنتج بنجاح');
    }
    

        public function destroy($id){

            $product=Product::find($id);
            $product->delete();
            return redirect()->route('product.index')->with('error','تم حذف المنتج بنجاح');


        }




}