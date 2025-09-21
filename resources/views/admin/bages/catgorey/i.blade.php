@extends('admin.layouts.master')

@section('title')  category  @endsection

@section( 'admin_content')



 <div class="container mt-5">
    <h2 class="mb-4 text-center"> All categorey</h2>
    <a href="{{route('catgorey.create')}}" class="btn btn-outline-primary mb-3">Add categorey</a>
   
    {{-- <div class="mb-3">
        @if (session('success'))
        <div class="alert alert-success  text-center alert-dismissible fade show" role="alert">
            <strong>{{session('success')}}</strong> 
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          
        </div> --}}


{{-- 
    <div class="mb-3">
        @if (session('update'))
        <div class="alert alert-warning text-center alert-dismissible fade show" role="alert">
            <strong>{{session('update')}}</strong> 
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          
        </div>
    @endif --}}




    <div class="mb-3">
        @if (session('error'))
        <div class="alert alert-danger text-center alert-dismissible fade show" role="alert">
            <strong>{{session('error')}}</strong> 
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          
        </div>
    @endif

    <div class="mb-3">
        @if (session('success'))
        <div class="alert alert-success text-center alert-dismissible fade show" role="alert">
            <strong>{{session('success')}}</strong> 
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          
        </div>
    @endif

   
    <table class="table table-bordered table-hover text-center">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>name </th>
  
                <th>action</th>
            </tr>
        </thead>
        <tbody>

                
            <tr>
                {{-- <td>{{$loop->iteration }}</td> --}}
            @foreach ($catgories as $cat )

                <td>{{$loop->iteration }}</td>
                <td>{{$cat->name}}</td>


                <td>


                    <form action="{{ route('catgorey.destroy', $cat->id) }}" method="POST" style="display:inline-block;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger" >
        <i class="fa fa-trash"></i>
    </button>
</form>

                </td>
            </tr>
            @endforeach

      
        </tbody>
    </table>
</div>



{{-- {{$products->links()}} --}}










@endsection