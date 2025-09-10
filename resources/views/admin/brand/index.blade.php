@extends('admin.layouts.master')


@section('content')

        <section class="section">
          <div class="section-header">
            <h1>Brand </h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
              <div class="breadcrumb-item"><a href="#">Components</a></div>
              <div class="breadcrumb-item">Table</div>
            </div>
          </div>

          <div class="section-body">
          
            <div class="row">
              <div class="col-12 ">
                <div class="card">
                  <div class="card-header d-flex justify-content-between align-items-center">
                      <h4 class="mb-0">All Brand</h4>
                           <a href="{{route('admin.brand.create')}}" class="btn btn-primary">Create New</a>
                            </div>

                <div class="card-body">

                  <table class="table">
               <thead>
                <tr>
      <th scope="col">id</th>
      <th scope="col">Logo</th>
      <th scope="col">Name</th>
      <th scope="col">Is Featured</th>
      <th scope="col">Status</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
      @foreach ( $brand as $brand )
          <tr>

           <td>{{$brand->id}}</td>

            <td>
             <img src="{{ asset($brand->logo) }}" alt="logo Image" style="width: 100px; height: auto;">
           </td>

             <td>{{$brand->name}}</td>
             <td>
           <button type="button" class="btn {{ $brand->is_featured ? 'btn-success' : 'btn-danger' }}">
                   {{ $brand->is_featured ? 'Yes' : 'No' }}
               </button>
                </td>
              <td>{{$brand->status}}</td>

              

              <td>
                  <a href="{{ route('admin.brand.edit',$brand->id) }}" class="btn btn-primary">
                        <i class="far fa-edit"></i> Edit
                  </a>

                  <form method="POST" action="{{route('admin.brand.destroy',$brand->id)}}" style="display:inline-block; margin-left: 5px;">
                    @csrf
                   @method('DELETE')
                   <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Delete
                  </button>
                 </form>   
             </td> 
             @endforeach 
          </tr>
         </tbody>
        </table>
                 

                </div>
                </div>
              </div>
          </div>
           </div>
        </section>





@endsection