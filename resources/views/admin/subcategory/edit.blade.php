@extends('admin.layouts.master')


@section('content')

        <section class="section">
          <div class="section-header">
            <h1>Edit Sub Category</h1>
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
                      <h4 class="mb-0">Edit Sub Category Table</h4>
                        </div>

                <div class="card-body">
                    <form action="{{route('admin.sub-category.update', $subcategory->id)}}" method="POST">
                           @method('Put');
                        @csrf

                         <div class="form-group">
                        <label for="inputState">Category</label>
                        <select id="inputState"  class="form-control" name="category">
                             <option>select</option>
                            @foreach ($Categories as $Category )
                                 <option  {{$Category->id == $subcategory->category_id ? 'selected' :'' }}  value="{{$Category->id}}">{{$Category->name}}</option>
                            @endforeach
                          </select>
                     </div>
                   
                         <div class="form-group">
                              <lable>Name</lable>
                              <input type="text" class="form-control" name="name"  value="{{ $subcategory->name }}">
                        </div>



                        <div class="form-group">
                        <label for="inputState">Status</label>
                        <select id="inputState"  class="form-control" name="status">
                           <option  {{ $subcategory->status ==1 ? 'selected': ''}} value="1">Active</option>
                           <option  {{ $subcategory->status ==0 ? 'selected': ''}}  value="0">Inactive</option>
                          </select>
                     </div>

                     <button type="submit" class="btn btn-primary">Update</button>
                    </form>
             
                </div>
                </div>
              </div>
          </div>
           </div>
        </section>
@endsection