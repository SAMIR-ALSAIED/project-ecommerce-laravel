@extends('admin.layouts.master')

@section('title') Add catgorey @endsection

@section('admin_content')
<div class="container mt-5 py-5">
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0 text-center">Add catgorey </h4>
        </div>
        <div class="card-body">

            <form action="{{route('catgorey.store')}}" method="POST"  enctype="multipart/form-data">
                @csrf

              
        
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter product name" >
                
                    @error('name')
                    <div class="alert alert-danger" role="alert">

                        {{$message}}
                      </div> 
                    @enderror
                
                </div>

        
         

             


                <input type="submit" value="Save" class="bg-success form-control text-white">
            </form>
        </div>
    </div>
</div>
@endsection
