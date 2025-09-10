@extends('admin.layouts.master')


@section('content')

        <section class="section">
          <div class="section-header">
            <h1>Table</h1>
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
                      <h4>Create Brand</h4>
                        </div>

                <div class="card-body">
                    <form method="post" action="{{route('admin.brand.store')}}" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                              <lable>Logo</lable>
                              <input type="file" class="form-control" name="logo" value="">
                        </div>

                        <div class="form-group">
                              <lable>Name</lable>
                              <input type="text" class="form-control" name="name" value="">
                        </div>

                        <div class="form-group">
         <label for="inputState">Is Featured</label>
       <select id="inputState" class="form-control" name="is_featured">
        <option value="">Select</option>
        <option value="1">Yes</option>
        <option value="0">No</option>
    </select>
      </div>


                     <div class="form-group">
                        <label for="inputState">Status</label>
                        <select id="inputState"  class="form-control" name="status" value="">
                           <option value="1">Active</option>
                           <option value="0">Inactive</option>
                          </select>
                     </div>

                        <button type="submit" class="btn btn-primary">create</button>

                    </form>

                </div>
                </div>
              </div>
          </div>
           </div>
        </section>
@endsection