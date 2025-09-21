<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CatgoreyController extends Controller
{
    

        public function index(){


      $catgories= Category::all();

       return view('admin.bages.catgorey.i',compact('catgories'));


    }

        public function create(){
        $catgories= Category::all();

        return view('admin.bages.catgorey.create',compact('catgories'));

    }

public function store(Request $request)
{
    $data = $request->validate([
        'name'  => ['required', 'string', 'unique:categories,name'],
        // 'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif', 'max:2048'],
    ]);

    $category = new Category();
    $category->name = $data['name'];


    
    $category->save();

    return redirect()->route('catgorey.index')->with('success', 'تم إضافة القسم بنجاح');
             
}




    

        public function destroy($id){

            $catgorey=Category::find($id);
            $catgorey->delete();
            return redirect()->route('catgorey.index')->with('error','تم حذف القسم بنجاح');


        }




}
