  @extends('front.layouts.master')

  @section('title')
      Home
  @endsection

  @section('front_content')
      <!-- Carousel Start -->
      <div class="container-fluid bg-light px-0">
          <div class="row g-0 justify-content-end">
              <div class="col-12">
                  <div class="row g-0 align-items-center bg-light py-5">

                      <!-- الصورة -->
                      <div class="col-xl-6 col-lg-6 col-md-12 carousel-img">
                          <img src="{{ asset('front') }}/img/carousel-1.png" class="img-fluid w-100" alt="Image">
                      </div>

                      <!-- النص -->
                      <div class="col-xl-6 col-lg-6 col-md-12 p-4 text-center text-lg-start">
                          <h4 class="text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">
                              New Season, New Style
                          </h4>
                          <h1 class="display-3 text-capitalize mb-4">
                              Discover The Latest Collections Online
                          </h1>
                          <a href="{{ url('/product') }}" class="btn btn-primary rounded-pill py-3 px-5">
                              Shopping
                          </a>
                      </div>

                  </div>
              </div>
          </div>
      </div>

      <!-- Carousel End -->


      <!-- Searvices End -->

      <!-- Products Offer Start -->



<!-- Products Offer Start -->

<div class="container-fluid bg-light py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Card 1 -->
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div class="row g-0 align-items-center">
                        <div class="col-7 p-4">
                            <h5 class="text-primary mb-2">Smart Camera</h5>
                            <p class="text-muted mb-3">Find The Best Camera for You!</p>
                            <div class="d-flex align-items-center mb-3">
                                <h3 class="text-secondary mb-0">40%</h3>
                                <span class="text-primary fw-normal ms-2">Off</span>
                            </div>
                            <a href="{{route('product')}}" class="btn btn-outline-primary btn-sm">Shop Now</a>
                        </div>
                        <div class="col-5 text-center">
                            <img src="{{ asset('front/img/product-1.png') }}" class="img-fluid" alt="Smart Camera">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div class="row g-0 align-items-center">
                        <div class="col-7 p-4">
                            <h5 class="text-primary mb-2">Smart Watch</h5>
                            <p class="text-muted mb-3">Find The Best Watch for You!</p>
                            <div class="d-flex align-items-center mb-3">
                                <h3 class="text-secondary mb-0">20%</h3>
                                <span class="text-primary fw-normal ms-2">Off</span>
                            </div>
                            <a href="{{route('product')}}" class="btn btn-outline-primary btn-sm">Shop Now</a>
                        </div>
                        <div class="col-5 text-center">
                            <img src="{{ asset('front/img/product-2.png') }}" class="img-fluid" alt="Smart Watch">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div class="row g-0 align-items-center">
                        <div class="col-7 p-4">
                            <h5 class="text-primary mb-2">Smart Accessories</h5>
                            <p class="text-muted mb-3">Exclusive Deal Just for You!</p>
                            <div class="d-flex align-items-center mb-3">
                                <h3 class="text-secondary mb-0">30%</h3>
                                <span class="text-primary fw-normal ms-2">Off</span>
                            </div>
                            <a href=" {{route('product')}}" class="btn btn-outline-primary btn-sm">Shop Now</a>
                        </div>
                        <div class="col-5 text-center">
                            <img src="{{ asset('front/img/product-banner-2.jpg') }}" class="img-fluid rounded" alt="Smart Accessories">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div class="row g-0 align-items-center">
                        <div class="col-7 p-4">
                            <h5 class="text-primary mb-2">Smart Gadgets</h5>
                            <p class="text-muted mb-3">Hot Offer This Week!</p>
                            <div class="d-flex align-items-center mb-3">
                                <h3 class="text-secondary mb-0">15%</h3>
                                <span class="text-primary fw-normal ms-2">Off</span>
                            </div>
                            <a href="{{route('product')}}" class="btn btn-outline-primary btn-sm ">Shop Now</a>
                        </div>
                        <div class="col-5 text-center">
                            <img src="{{ asset('front/img/product-banner.jpg') }}" class="img-fluid rounded" alt="Smart Gadgets">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>





{{-- <div class="container-fluid bg-light py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Offer Card 1 -->
            <div class="col-lg-6 col-md-12 wow fadeInUp">
                <a href="#"
                   class="d-flex align-items-center justify-content-between border bg-white rounded p-4 shadow-sm h-100">
                    <div>
                        <p class="text-muted mb-2">Find The Best Camera for You!</p>
                        <h3 class="text-primary">Smart Camera</h3>
                        <h1 class="display-5 text-secondary mb-3">40% 
                            <span class="text-primary fw-normal">Off</span>
                        </h1>
                        <button class="btn btn-primary btn-sm">Shop Now</button>
                    </div>
                    <img src="{{ asset('front/img/product-1.png') }}" 
                         class="img-fluid w-50 ms-3" alt="Smart Camera">
                </a>
            </div>

            <!-- Offer Card 2 -->
            <div class="col-lg-6 col-md-12 wow fadeInUp" data-wow-delay="0.2s">
                <a href="#"
                   class="d-flex align-items-center justify-content-between border bg-white rounded p-4 shadow-sm h-100">
                    <div>
                        <p class="text-muted mb-2">Find The Best Watch for You!</p>
                        <h3 class="text-primary">Smart Watch</h3>
                        <h1 class="display-5 text-secondary mb-3">20% 
                            <span class="text-primary fw-normal">Off</span>
                        </h1>
                        <button class="btn btn-primary btn-sm">Shop Now</button>
                    </div>
                    <img src="{{ asset('front/img/product-2.png') }}" 
                         class="img-fluid w-50 ms-3" alt="Smart Watch">
                </a>
            </div>

            <!-- Offer Card 3 -->
            <div class="col-lg-6 col-md-12 wow fadeInUp" data-wow-delay="0.4s">
                <a href="#"
                   class="d-flex align-items-center justify-content-between border bg-white rounded p-4 shadow-sm h-100">
                    <div>
                        <p class="text-muted mb-2">Exclusive Deal Just for You!</p>
                        <h3 class="text-primary">Smart Accessories</h3>
                        <h1 class="display-5 text-secondary mb-3">30% 
                            <span class="text-primary fw-normal">Off</span>
                        </h1>
                        <button class="btn btn-primary btn-sm">Shop Now</button>
                    </div>
                    <img src="{{ asset('front/img/product-banner-2.jpg') }}" 
                         class="img-fluid w-50 ms-3 rounded" alt="Smart Accessories">
                </a>
            </div>

            <!-- Offer Card 4 -->
            <div class="col-lg-6 col-md-12 wow fadeInUp" data-wow-delay="0.6s">
                <a href="#"
                   class="d-flex align-items-center justify-content-between border bg-white rounded p-4 shadow-sm h-100">
                    <div>
                        <p class="text-muted mb-2">Hot Offer This Week!</p>
                        <h3 class="text-primary">Smart Gadgets</h3>
                        <h1 class="display-5 text-secondary mb-3">15% 
                            <span class="text-primary fw-normal">Off</span>
                        </h1>
                        <button class="btn btn-primary btn-sm">Shop Now</button>
                    </div>
                    <img src="{{ asset('front/img/product-banner.jpg') }}" 
                         class="img-fluid w-50 ms-3 rounded" alt="Smart Gadgets">
                </a>
            </div>
        </div>
    </div>
</div> --}}
<!-- Products Offer End -->





      
      {{-- <div class="container-fluid bg-light py-5">
          <div class="container">
              <div class="row g-4">
                  <div class="col-lg-6 wow fadeInLeft" >
                      <a href="#"
                          class="d-flex align-items-center justify-content-between border bg-white rounded p-4">
                          <div>
                              <p class="text-muted mb-3">Find The Best Camera for You!</p>
                              <h3 class="text-primary">Smart Camera</h3>
                              <h1 class="display-3 text-secondary mb-0">40% <span class="text-primary fw-normal">Off</span>
                              </h1>
                          </div>
                          <img src="{{ asset('front') }}/img/product-1.png" class="img-fluid" alt="">
                      </a>
                  </div>
                  <div class="col-lg-6 wow fadeInRight">
                      <a href="#"
                          class="d-flex align-items-center justify-content-between border bg-white rounded p-4">
                          <div>
                              <p class="text-muted mb-3">Find The Best Whatches for You!</p>
                              <h3 class="text-primary">Smart Whatch</h3>
                              <h1 class="display-3 text-secondary mb-0">20% <span class="text-primary fw-normal">Off</span>
                              </h1>
                          </div>
                          <img src="{{ asset('front') }}/img/product-2.png" class="img-fluid" alt="">
                      </a>
                  </div>
                  <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                      <a href="#"
                          class="d-flex align-items-center justify-content-between border bg-white rounded p-4">
                          <div>
                              <p class="text-muted mb-3">Find The Best Whatches for You!</p>
                              <h3 class="text-primary">Smart Whatch</h3>
                              <h1 class="display-3 text-secondary mb-0">20% <span class="text-primary fw-normal">Off</span>
                              </h1>
                          </div>
                          <img src="{{ asset('front') }}/img/product-banner-2.jpg" class="img-fluid w-50" alt="">
                      </a>
                  </div>
                  <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                      <a href="#"
                          class="d-flex align-items-center justify-content-between border bg-white rounded p-4">
                          <div>
                              <p class="text-muted mb-3">Find The Best Whatches for You!</p>
                              <h3 class="text-primary">Smart Whatch</h3>
                              <h1 class="display-3 text-secondary mb-0">20% <span class="text-primary fw-normal">Off</span>
                              </h1>
                          </div>
                          <img src="{{ asset('front') }}/img/product-banner.jpg" class="img-fluid w-50" alt="">
                      </a>
                  </div>
              </div>
          </div>
      </div> --}}
      <!-- Products Offer End -->





      <!-- Our Products Start -->
      <div class="container-fluid product py-5">
          <div class="container py-5">
              <div class="tab-class">
                  <div class="row g-4">
         
                          <h1 class="text-center mb-5 "> Our Products</h1>
                 
                   
                  </div>
                  <div class="tab-content">
                      <div id="tab-1" class="tab-pane fade show p-0 active mt-3">
                          <div class="row g-4">

                              @foreach ($products as $product)
                                  <div class="col-md-6 col-lg-4 col-xl-3">
                                      <div class="product-item rounded wow fadeInUp" data-wow-delay="0.3s">
                                          <div class="product-item-inner border rounded text-center">
                                              <div class="product-item-inner-item">
                                                  <img src="{{ asset('images/' . $product->image) }}"
                                                      class="img-fluid w-100 rounded-top mt-3"alt="Image"
                                                      style="max-width:270px; height:180px">

                                                  <div class="product-details">
                                                      <a href="{{ route('product.show', $product->id) }}"><i
                                                              class="fa fa-eye fa-1x"></i></a>
                                                  </div>
                                              </div>
                                              <div class="text-center rounded-bottom p-4">
                                                  <a href="#" class="d-block h4">{{ $product->name }}</a>
                                                  <span class="text-primary fs-5">${{ $product->price }}</span>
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
  @endsection
