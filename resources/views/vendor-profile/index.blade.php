@extends('admin.layouts.master')


@section('content')

        <section class="section">
          <div class="section-header">
            <h1>Vendor Profile</h1>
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
                      <h4>Update Vendor Profile</h4>
                        </div>

                <div class="card-body">
                    <form method="post" action="" enctype="multipart/form-data">
                        @csrf

                         <div class="form-group">
                              <lable>Preview</lable><br>
                             <img  width="200px" src="{{asset($profile->banner)}}" alt="">
                        </div>

                        <div class="form-group">
                              <lable>Banner</lable>
                              <input type="file" class="form-control" name="banner" value="">
                        </div>

                        <div class="form-group">
                              <lable>Phone</lable>
                              <input type="text" class="form-control" name="phone" value="{{$profile->phone}}">
                        </div>

                        <div class="form-group">
                              <lable>Email</lable>
                              <input type="text" class="form-control" name="email" value="{{$profile->email}}">
                        </div>

                        <div class="form-group">
                              <lable>Address</lable>
                              <input type="text" class="form-control" name="address" value="{{$profile->address}}">
                        </div>

                  
                          <div class="form-group">
                              <lable>Description</lable>
                               <textarea class="summernote" name="description">{{$profile->description}}</textarea>
                        </div>

                               <div class="form-group">
                              <lable>Facebook</lable>
                              <input type="text" class="form-control" name="fb_link" value="">
                        </div>

                          <div class="form-group">
                              <lable>Twitter</lable>
                              <input type="text" class="form-control" name="tw_link" value="">
                        </div>

                          <div class="form-group">
                              <lable>Instagram</lable>
                              <input type="text" class="form-control" name="insta_link" value="">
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