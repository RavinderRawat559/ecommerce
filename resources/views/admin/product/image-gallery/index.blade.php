@extends('admin.layouts.master')


@section('content')

        <section class="section">
          <div class="section-header">
            <h1>Product Image Gallery</h1>
            </div>
          <div class="section-body">
            <div class="row">
              <div class="col-12 ">
                <div class="card">
                  <div class="card-header">
                      <h4>Product: {{$product->name}}</h4>
                  </div>
                <div class="card-body">
                  <form action="{{route('admin.products-image-gallery.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                      <label for="">Image <code>(Multiple image supported!)</code></label>
                      <input type="file" name="image[]" class="form-control" multiple>
                      <input type="hidden" name="product" value="{{$product->id}}">
                    </div>
                    <button type="submit" class="btn btn-primary">Upload</button>

                </div>
                </div>
              </div>
          </div>

         <div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4>All Images</h4>
      </div>
      <div class="card-body">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>ID</th>
              <th>image</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($products  as  $product )
              <tr>
                <td>{{$product->id }}</td>
                <td>
                  <img src="{{asset($product->image)}}" alt=" Image" style="width:100px; height: auto;">
                </td>

               <td>
                 <form method="POST" action="{{route('admin.products-image-gallery.destroy', $product->id) }}" style="display:inline-block; margin-left: 5px;">
                 @csrf
                  @method('DELETE')
                 <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Delete</button>
                 </form>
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