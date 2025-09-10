@extends('frontend.dashboard.layouts.master')

@section('content')
<section id="wsus_dashboard">
    <div class="container-fluid">
        <div class="row">
            {{-- Sidebar (Left Side) --}}
            <div class="col-xl-3 col-lg-4">
                @include('frontend.dashboard.layouts.sidebar')
            </div>

            {{-- Form Content (Right Side) --}}
            <div class="col-xl-9 col-lg-8">
                <h1>Create Address</h1>
                <form action="{{ route('user.address.store') }}" method="POST">
                    @csrf
                     
                    <div class="row">
                        <div class="col-xl-6 col-md-6">
                            <div class="wsus__add_address_single">
                                <label>Name <b>*</b></label>
                                <input type="text" name="name" placeholder="Name">
                            </div>
                        </div>

                        <div class="col-xl-6 col-md-6">
                            <div class="wsus__add_address_single">
                                <label>Email</label>
                                <input type="email" name="email" placeholder="Email">
                            </div>
                        </div>

                        <div class="col-xl-6 col-md-6">
                            <div class="wsus__add_address_single">
                                <label>Phone <b>*</b></label>
                                <input type="integer" name="phone" placeholder="Phone">
                            </div>
                        </div>

                        <div class="col-xl-6 col-md-6">
                            <div class="wsus__add_address_single">
                                <label>State<b>*</b></label>
                                <input type="text" placeholder="state" name="state">
                            </div>
                        </div>

                         

                        <div class="col-xl-6 col-md-6">
                            <div class="wsus__add_address_single">
                                <label>City <b>*</b></label>
                                <input type="text" placeholder="city" name="city">
                            </div>
                        </div>


                        <div class="col-xl-6 col-md-6">
                            <div class="wsus__add_address_single">
                                <label>Zip Code <b>*</b></label>
                                <input type="text" placeholder="Zip Code" name="zip">
                            </div>
                        </div>

                         <div class="col-xl-6 col-md-6">
                            <div class="wsus__add_address_single">
                                <label>Address<b>*</b></label>
                                <input type="text" placeholder="Address" name="address">
                            </div>
                        </div>
                       
                        </div>
                        <div class="col-xl-6">
                            <button type="submit" class="common_btn">create</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
