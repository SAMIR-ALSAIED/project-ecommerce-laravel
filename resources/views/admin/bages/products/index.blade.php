@extends('admin.layouts.master')

@section('title')  products @endsection

@section( 'admin_content')



<div class="container mt-5">
    <h2 class="mb-4 text-center"> All products</h2>
    <a href="{{route('product.create')}}" class="btn btn-outline-primary mb-3">Add product</a>
   
    <div class="mb-3">
        @if (session('success'))
        <div class="alert alert-success  text-center alert-dismissible fade show" role="alert">
            <strong>{{session('success')}}</strong> 
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          
        </div>
    @endif


    <div class="mb-3">
        @if (session('update'))
        <div class="alert alert-warning text-center alert-dismissible fade show" role="alert">
            <strong>{{session('update')}}</strong> 
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          
        </div>
    @endif




    <div class="mb-3">
        @if (session('error'))
        <div class="alert alert-danger text-center alert-dismissible fade show" role="alert">
            <strong>{{session('error')}}</strong> 
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          
        </div>
    @endif
   
    <table class="table table-bordered table-hover text-center">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>name </th>
                <th>price</th>
                <th>description	</th>
                <th>imagae	</th>
                <th>category</th>
                <th>action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product )
                
            <tr>
                <td>{{$loop->iteration }}</td>
                <td>{{$product->name }}</td>
                <td>{{$product->price }}</td>
                <td>{{\Str::Limit($product->description, 20)}}</td>
                <td><img src="{{asset('images/'. $product->image)}}" width="90" height="90"></td>

                <td class=" btn btn-dark h-25 mt-3 rounded border-0 text-white" style="background-color: rgb(199, 150, 53)">{{ $product->category->name ??''}}</td>

                <td>

                    <a href="{{route('product.edit',["id"=>$product->id])}}" class="btn btn-sm btn-info"> <i class="fa fa-edit"></i></a>
                    <a href="{{route('product.destroy',["id"=>$product->id])}}" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>
                </td>
            </tr>
            @endforeach
      
        </tbody>
    </table>
</div>



{{$products->links()}}










@endsection