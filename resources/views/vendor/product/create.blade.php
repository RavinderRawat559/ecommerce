@extends('vendor.dashboard.layouts.master')

@section('content')

<section id="wsus__dashboard">
    <div class="container-fluid">

        @include('vendor.dashboard.layouts.sidebar')

        <div class="row">
            <div class="col-xl-9 col-xxl-10 col-lg-9 ms-auto">
                <div class="dashboard_content mt-2 mt-md-0">
                    <h3>
                        <i class="far fa-user"></i> Products
                    </h3>
               


                    <div class="wsus_dashboard_profile">
                        <div class="wsus__dash_pro_area">
                            <form method="POST" action="" enctype="multipart/form-data">
                  @csrf

               <div class="form-group ">
                <label>Image</label>
                <input type="file" class="form-control" name="image">
                </div>


              <div class="form-group">
                <label>Name of Product</label>
                <input type="text" class="form-control" name="name">
              </div>
              
              <div class="row">
                <!-- Category -->
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Category</label>
                    <select class="form-control main-category" name="category">
                      <option value="">Select</option>
                      @foreach($categories  as $Category)
                        <option value="{{ $Category->id }}">{{ $Category->name }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>

                <!-- Sub Category -->
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Sub Category</label>
                    <select class="form-control sub-category" name="sub_category">
                      <option value="">Select</option>
                    </select>
                  </div>
                </div>

                <!-- Child Category -->
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Child Category</label>
                    <select class="form-control child-category" name="child_category">
                      <option value="">Select</option>
                    </select>
                  </div>
                </div>

                <!-- Brand -->
                <div class="col-md-12">
                  <div class="form-group">
                    <label>Brand</label>
                    <select class="form-control" name="brand">
                      <option value="">Select</option>
                      @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label>Price</label>
                <input type="text" class="form-control" name="price">
              </div>

              <div class="form-group">
                <label>Offer Price</label>
                <input type="text" class="form-control" name="offer_price">
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Offer Start Date</label>
                    <input type="text" class="form-control datepicker" name="offer_start_date">
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label>Offer End Date</label>
                    <input type="text" class="form-control datepicker" name="offer_end_date">
                  </div>
                </div>
              </div>


                 <div class="form-group">
                <label>Stock Quantity</label>
                <input type="number"  min="0" class="form-control" name="qty">
              </div>

               <div class="form-group">
                <label>Short Description</label>
               <textarea name="short_description" class="form-control" name="short_description"></textarea>
              </div>

              <div class="form-group">
                    <label>Product Type</label>
                    <select class="form-control" name="product_type">
                      <option value="">Select</option>
                      <option value="top_product">Top Product</option>
                      <option value="new_arrival">New Arrival</option>
                      <option value="featured_product">Featured</option>
                      <option value="best_product">Best Product</option>
                      
                    </select>
                  </div>

              <button type="submit" class="btn btn-primary">Create</button>
            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection

<script>
  $(document).ready(function () {
    $('body').on('change', '.main-category', function () {
      let id = $(this).val();

      $.ajax({
        method: 'GET',
        url: "{{ route('vendor.product.get-categories') }}",
        data: { id: id },
        success: function (data) {
          $('.sub-category').html('<option value="">Select</option>');
          $.each(data, function (index, item) {
            $('.sub-category').append(`<option value="${item.id}">${item.name}</option>`);
          });
        },
        error: function (xhr) {
          console.error("Error loading subcategories:", xhr);
        }
      });
    });

    $('body').on('change', '.sub-category', function () {
      let id = $(this).val();

      $.ajax({
        method: 'GET',
        url: "{{ route('vendor.product.get-childcategories') }}",
        data: { id: id },
        success: function (data) {
          $('.child-category').html('<option value="">Select</option>');
          $.each(data, function (index, item) {
            $('.child-category').append(`<option value="${item.id}">${item.name}</option>`);
          });
        },
        error: function (xhr) {
          console.error("Error loading childcategories:", xhr);
        }
      });
    });
  });
</script>
