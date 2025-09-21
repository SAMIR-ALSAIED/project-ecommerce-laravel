
@extends('front.layouts.master')

@section('title') cart @endsection

@section('front_content')
<div class="container-fluid py-5">
    <div class="container-fluid py-3">
                            @if(session('success'))
    <div class="alert alert-success text-center alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
           
        <div class="card shadow-lg border-0 rounded-3">

            <div class="card-header bg-dark text-white text-center fs-4 fw-bold">
                🛒 Shopping Cart
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
         <table class="table align-middle text-center mb-0 table-bordered table-hover">
                        <thead class="table-primary text-dark">
                            <tr>
                                <th scope="col">id</th>
                                <th scope="col">Name</th>
                                <th scope="col">image</th>
                                <th scope="col">Price</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
@php $total = 0; @endphp

                            @foreach ( $Products as $item)

                               @php $subtotal = ($item->product?->price ?? 0) * $item->quantity; @endphp
    @php $total += $subtotal; @endphp
                                
                            <tr>
                                <tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $item->product?->name ?? 'Deleted Product' }}</td>
    <td>
        @if($item->product && $item->product->image)
            <img src="{{ asset('images/'.$item->product->image) }}" width="90" height="90">
        @else
            <span>No Image</span>
        @endif
    </td>
    <td class="text-success fw-bold">${{ $item->product?->price ?? 0 }}</td>
    <td>
        {{-- <input type="number" value="{{ $item->quantity }}" min="1" max="100" class="form-control text-center w-50 mx-auto"> --}}


<form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex justify-content-center">
    @csrf
    @method('PUT')
    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="6" class="form-control text-center w-25">
    
    <button type="submit" class=" btn btn-primary  w-25 ms-3">Update</button>

</form>



    </td>
    <td>
        {{-- <form action="{{ route('cart.remove', $item->id) }}" method="POST"> --}}
<form action="{{ route('cart.remove', $item->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fa fa-times"></i>
            </button>
        </form>
    </td>
</tr>
                     
                            </tr>
                            @endforeach
                        
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-light">
                <div class="row g-4 justify-content-start my-2">
                    <div class="col-sm-8 col-md-6 col-lg-4">
                        <div class="bg-white rounded shadow-sm p-4">
                            <h4 class="fw-bold mb-3">Cart <span class="fw-normal">Total</span></h4>
                            <div class="d-flex justify-content-between border-top border-bottom py-3 mb-3">
                                <h5 class="mb-0">Total</h5>
                                <p class="mb-0 fw-bold text-success">${{{ $total }}}</p>
                            </div>
                            <div class="d-flex gap-3">
                            <button class="btn btn-primary rounded-pill px-4 py-2 w-100">Checkout</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection