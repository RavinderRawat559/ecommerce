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
                      <h4 class="mb-0">Simple Table</h4>
                           <a href="{{route('admin.slider.create')}}" class="btn btn-primary">Create New</a>
                            </div>

                <div class="card-body">

                  <table class="table">
               <thead>
                <tr>
      <th scope="col">id</th>
      <th scope="col">Banner</th>
      <th scope="col">Title</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
            @foreach ( $Sliders as $Slider )
          <tr>

           <td>{{$Slider->id}}</td>

           <td>
             <img src="{{ asset($Slider->banner) }}" alt="Slider Image" style="width: 100px; height: auto;">
           </td>

          <td>{{$Slider->title}}</td>

           <td></td>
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


   <!-- Pagination inside card body -->
                        <div class="d-flex justify-content-center">
                            {{ $Sliders->links() }}
                        </div>


@endsection