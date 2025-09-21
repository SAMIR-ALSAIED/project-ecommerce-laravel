@extends('admin.layouts.master')

@section('title') dashbord @endsection


@section('admin_content')
<div class="content" id="content">
    <h2 class="fw-bold mb-4">Welcome to Atom Dashboard</h2>
  
    <!-- Cards Row -->
    <div class="row g-4">
      <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="card shadow-sm text-center p-4 h-100 hover-card">
          <i class="fa fa-box fa-3x text-primary mb-3"></i>
          <h5 class="fw-bold">Products</h5>
          <p class="text-muted fw-bold mt-1">{{$productsCount}}</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="card shadow-sm text-center p-4 h-100 hover-card">
          <i class="fa fa-list fa-3x text-success mb-3"></i>
          <h5 class="fw-bold">Categories</h5>
          <p class="text-muted fw-bold mt-1">{{$categoriesCount}}</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="card shadow-sm text-center p-4 h-100 hover-card">
          <i class="fa fa-users fa-3x text-danger mb-3"></i>
          <h5 class="fw-bold">Users</h5>
          <p class="text-muted mt-1 fw-bold">{{$usersCount}}</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="card shadow-sm text-center p-4 h-100 hover-card">
          <i class="fa fa-shopping-cart fa-3x text-warning mb-3"></i>
          <h5 class="fw-bold">Orders</h5>
          <p class="text-muted mt-1 fw-bold">Manage all orders</p>
        </div>
      </div>
    </div>
  </div>

@endsection