@extends('admin.layouts.master')


@section('content')

        <section class="section">
          <div class="section-header">
            <h1> Create Child Category</h1>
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
                      <h4 class="mb-0"> Child Category Table</h4>
                        </div>

                <div class="card-body">

                    <form action="{{route('admin.child-category.store')}}" method="POST">
                        @csrf
                                     
                                   <!-- Category -->
                                 <div class="form-group">
                                  <label>Category</label>
                                 <select class="form-control main-category" name="category">
                                 <option>select</option>
                                    @foreach ($Categories as $Category )
                                  <option value="{{$Category->id}}">{{$Category->name}}</option>
                                   @endforeach 
                                   </select>
                                  </div>

                         <!-- Subcategory -->
                           <div class="form-group">
                           <label>Sub Category</label>
                          <select class="form-control sub-category" name="sub_category">
                            <option value="">Select</option>
                          </select>
                          </div>
                   
                         <div class="form-group">
                              <lable>Name</lable>
                              <input type="text" class="form-control" name="name" value="">
                        </div>

                        <div class="form-group">
                        <label for="inputState">Status</label>
                        <select id="inputState"  class="form-control" name="status">
                           <option value="1">Active</option>
                           <option value="0">Inactive</option>
                          </select>
                     </div>

                     <button type="submit" class="btn btn-primary">Create</button>
                    </form>
             
                </div>
                </div>
              </div>
          </div>
           </div>
        </section>
       @endsection


@push('scripts')
<script>
$(document).ready(function() {
    $('body').on('change', '.main-category', function() {

        let categoryId = $(this).val();


        $.ajax({
            method: 'GET',
            url: "{{ route('admin.get-subcategories') }}",
            data: {
                id: categoryId
            },
            success: function(data) {
           
                $('.sub-category').html('<option value="">Select</option>');
                $.each(data, function(index, item) {
                    $('.sub-category').append(`<option value="${item.id}">${item.name}</option>`);
                });
            },
            error: function(xhr) {
                console.error("Error loading subcategories:", xhr);
            }
        });
    });
});
</script>
@endpush
