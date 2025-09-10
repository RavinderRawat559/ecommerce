<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    use ImageUploadTrait;

    public function dashboard()
    {
        return view('vendor.dashboard.layouts.dashboard');
        
    }

    public function create()
    {
       
    }

    public function store(Request $request)
    {

     }
}