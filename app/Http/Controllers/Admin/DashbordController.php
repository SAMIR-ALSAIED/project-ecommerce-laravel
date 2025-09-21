<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashbordController extends Controller
{

    

    public function index(){

        
      

            $productsCount = Product::count();
            $categoriesCount = Category::count();
            $usersCount = User::count();


        return view('admin.bages.dashbord', compact('productsCount','categoriesCount','usersCount'));
    }


}
