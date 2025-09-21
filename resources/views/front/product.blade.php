@extends('front.layouts.master')

@section('title') products @endsection
<style>

</style>



@section('front_content')

  <div class="container-fluid shop py-5">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-lg-3 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="product-categories mb-4">
                        <h4>Products Categories</h4>
                        <ul class="list-unstyled">
                            <li>
                                @foreach($categories as $cat)
                                <div class="categories-item">
                                    <a href="#" class="text-dark">{{ $cat->name }}</a>
                                      
                                    
                                    <span>({{ $cat->products_count }})</span>
                                </div>
                                @endforeach
                            </li>
                     
                        </ul>
                    </div>
                    <div class="price mb-4">
                        <h4 class="mb-2">Price</h4>
                        <input type="range" class="form-range w-100" id="rangeInput" name="rangeInput" min="0" max="500"
                            value="0" oninput="amount.value=rangeInput.value">
                        <output id="amount" name="amount" min-velue="0" max-value="500" for="rangeInput">0</output>
                        <div class=""></div>
                    </div>
               
                </div>
                <div class="col-lg-9 wow fadeInUp" data-wow-delay="0.1s">
                  
                    <div class="tab-content">
                        <div id="tab-5" class="tab-pane fade show p-0 active">
                            <div class="row g-4 product">

                           @foreach ($products as $product)

                                <div class="col-md-6 col-lg-4">
                                    <div class="product-item rounded wow fadeInUp" data-wow-delay="0.1s">
                                        <div class="product-item-inner border rounded">
                                            <div class="product-item-inner-item text-center">
                                                <img src="{{asset('images/'.$product->image)}}" class="img-fluid w-100 rounded-top mt-3"alt="Image" style="max-width:210px; height:180px">

                                                <div class="product-details">
                                                    <a href="{{ route('product.show',$product->id) }}"> <i class="fa fa-eye fa-1x"> </i> </a>
                                                </div>
                                            </div>
                                            <div class="text-center rounded-bottom p-4">
                                                <a href="#" class="d-block h4">{{$product->name}} </a>
                                                <span class="text-primary fs-5">${{$product->price}}</span>
                                            </div>
                                        </div>
                                   
                                    </div>
                                </div>
 
                              
                                @endforeach
                              


                                </div>
                           
                            </div>
                       
                    
                        </div>
                   
                    </div>
                  
                </div>
              
            </div>
         
        </div>
      
    </div>

    <div class="d-flex  justify-content-center mb-5">

        {{ $products->links('pagination::bootstrap-5') }}


    </div>
 
    
@endsection