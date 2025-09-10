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
                <div class="create_button">
                    <a href="{{route('vendor.products.create')}}" class="btn btn-primary">Create New </a>

                </div>


                    <div class="wsus_dashboard_profile">
                        <div class="wsus__dash_pro_area">
                            {{-- Add your product content here --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection
