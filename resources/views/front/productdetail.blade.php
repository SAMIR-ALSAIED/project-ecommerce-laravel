@extends('front.layouts.master')

@section('title') show product @endsection

@section('front_content')






    <!-- Single Products Start -->
    <div class="container-fluid shop py-5">
        <div class="container py-5">
            <div class="row g-4">
            
                <div class="col-lg-8 col-xl-12 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="row g-4 single-product">
                        <div class="col-xl-6">
                            <div class="single-carousel owl-carousel">
                                <div class="single-item"
                                    data-dot="<img class='img-fluid' src='{{asset('images/'. $products->image)}}' alt=''>">
                                    <div class=" ">
                                        <img src="{{asset('images/'. $products->image)}}" class="img-fluid rounded" alt="Image" style=" width:300px; height:170px">
                                    </div>
                                </div>
                         
                            </div>
                        </div>
                        <div class="col-xl-6  ">
                            <h2 class="fw-bold mb-3">{{$products->name}}</h2>
                            {{-- <p class="mb-3">Category: Electronics</p> --}}
                            <h4 class="fw-bold mb-3">${{$products->price}}</h4>
                        
                        
                            <p class="mb-4">{{$products->description}}</p>
                            <form action="{{ route('cart.add',$products->id) }}" method="POST">
    @csrf
    <div class="input-group quantity mb-5" style="width: 100px;">
        <div class="input-group-btn">
            <button type="button" class="btn btn-sm btn-minus rounded-circle bg-light border">
                <i class="fa fa-minus"></i>
            </button>
        </div>
        <input type="text" name="quantity" class="form-control form-control-sm text-center border-0" value="1">
        <div class="input-group-btn">
            <button type="button" class="btn btn-sm btn-plus rounded-circle bg-light border">
                <i class="fa fa-plus"></i>
            </button>
        </div>
    </div>

    <button type="submit" class="btn btn-primary border border-secondary rounded-pill px-4 py-2 mb-4 text-white">
        <i class="fa fa-shopping-bag me-2"></i> Add to cart
    </button>
</form>

                            
                   
                            {{-- <div class="input-group quantity mb-5" style="width: 100px;">
                                <div class="input-group-btn">
                                    <button class="btn btn-sm btn-minus rounded-circle bg-light border">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </div>
                                <input type="text" class="form-control form-control-sm text-center border-0" value="1">
                                <div class="input-group-btn">
                                    <button class="btn btn-sm btn-plus rounded-circle bg-light border">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <a href="{{ route('product.cart') }}"
                                class="btn btn-primary border border-secondary rounded-pill px-4 py-2 mb-4 text-primary"><i
                                    class="fa fa-shopping-bag me-2 text-white"></i> Add to cart</a>
                        </div> --}}
                        <div class="col-lg-12 mx-auto">
                            <nav>
                             
                            </nav>
                            <div class="tab-content mb-5">
                         
                            </div>
                        </div>
                        <form action="#" class="mx-auto">
                            <h4 class="mb-5 fw-bold">Review</h4>
                            <div class="row g-4">
                                <div class="col-lg-6">
                                    <div class="border-bottom rounded">
                                        <input type="text" class="form-control border-0 me-4" placeholder="Yur Name *">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="border-bottom rounded">
                                        <input type="email" class="form-control border-0" placeholder="Your Email *">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="border-bottom rounded my-4">
                                        <textarea name="" id="" class="form-control border-0" cols="30" rows="8"
                                            placeholder="Your Review *" spellcheck="false"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="d-flex justify-content-between py-3 mb-5">
                                    
                                        <a href="#"
                                            class="btn btn-primary border border-secondary text-primary rounded-pill px-4 py-3">
                                            send</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Single Products End -->

    <!-- Related Product Start -->
    <div class="container-fluid related-product">
        <div class="container">
            <div class="mx-auto text-center pb-5" style="max-width: 700px;">
                <h4 class="text-primary mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius wow fadeInUp"
                    data-wow-delay="0.1s">Related Products</h4>
            </div>
            <div class="related-carousel owl-carousel pt-4">
                @foreach ($products as $product  )

                <div class="related-item rounded">
                    <div class="related-item-inner border rounded">
                        <div class="related-item-inner-item">
<img src="{{asset('images/'. $products->image)}}"  alt="">
                            <div class="related-details">
                                <a href=""><i class="fa fa-eye fa-1x"></i></a>
                            </div>
                        </div>
                        <div class="text-center rounded-bottom p-4">
                            <a href="#" class="d-block h4">Apple iPad Mini </a>
                            <span class="text-primary fs-5">$1,050.00</span>
                        </div>
                    </div>
                  
                </div>
             
             @endforeach
            </div>
        </div>
    </div>
    <!-- Related Product End -->






@endsection