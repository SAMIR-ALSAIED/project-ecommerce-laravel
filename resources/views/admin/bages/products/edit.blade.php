@extends('admin.layouts.master')

@section('title') Add Product @endsection

@section('admin_content')
<div class="container mt-5 py-5">
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0 text-center">Edit Product</h4>
        </div>
        <div class="card-body">

            <form action="{{route('product.update',['id'=>$products->id])}}" method="POST" enctype="multipart/form-data">
                
                
                @csrf

              
        
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter product name" value="{{$products->name}} value="{{old('price')}}"">
                
                    @error('name')
                    <div class="alert alert-danger" role="alert">

                        {{$message}}
                      </div> 
                    @enderror
                
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" name="price" class="form-control" placeholder="Enter product price" value="{{$products->price}}" value="{{old('price')}}"  >
               


                        @error('price')
                        <div class="alert alert-danger" role="alert">

                            {{$message}}
                          </div> 
                        @enderror

               
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"   placeholder="Enter product description">{{$products->description}}</textarea>
                    @error('description')
                        <div class="alert alert-danger" role="alert">

                            {{$message}}
                          </div> 
                        @enderror
           
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Image</label>
                    <input type="file" name="image" class="form-control">  
                    <img class="my-3" src="{{asset('images/'. $products->image)}}" width="160" height="120">
                
                    @error('image')

                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                      
                        <strong> {{$message}} </strong>

                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>
                     @enderror

                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="Category" class="form-select" >


      

                        @foreach ( $categories as $cat )

                            @if ($cat->id == $products->category_id)
                            <option value="{{$cat->id}}" selected>{{$cat->name}}</option>
                                
                        @else
                            <option value="{{$cat->id}}">{{$cat->name}}</option>
                            @endif

                        @endforeach

                        
                    </select>
                </div>

                <input type="submit" value="update" class="bg-success form-control text-white">
            </form>
        </div>
    </div>
</div>
@endsection
