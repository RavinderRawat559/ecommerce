@extends('admin.layouts.master')


@section('content')

        <section class="section">
          <div class="section-header">
            <h1>Products</h1>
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
                      <h4 class="mb-0">Product Table</h4>
                           <a href="{{route('admin.products.create')}}" class="btn btn-primary">Create New</a>
                            </div>

                <div class="card-body">

                  <table class="table">
               <thead>
                <tr>
      <th scope="col">id</th>
      <th scope="col">Name</th>
      <th scope="col">Image</th>
      <th scope="col">Price</th>
      <th scope="col">Product Type</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
            @foreach ($products as $product)
          <tr>
           <td>{{$product->id}}</td>

           <td>{{$product->name}}</td>
             <td>
             <img src="{{asset($product->thum_image)}}" alt="Slider Image" style="width: 100px; height: auto;">
           </td>

          <td>{{$product->price}}</td>

           <td>{{$product->product_type}}</td>


           <td>
                  <a href="{{route('admin.products.edit', $product->id) }}" class="btn btn-primary">
                        <i class="far fa-edit"></i> Edit
                  </a>

                  <form method="POST" action="{{route('admin.products.destroy', $product->id)}}" style="display:inline-block; margin-left: 5px;">
                    @csrf
                   @method('DELETE')
                   <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Delete
                  </button>
                 </form>   
                   
                    <a href="{{ route('admin.products-image-gallery.index', ['product' => $product->id]) }}" class="btn btn-primary" style="margin-left: 5px;">
                      <i class="far fa-image"></i> Product Image
                    </a>

                
             </td>
           </tr>
         @endforeach 
      
  </tbody>
</table>
                 

                </div>
                </div>
              </div>
          </div>
           </div>
        </section>


   


@endsection