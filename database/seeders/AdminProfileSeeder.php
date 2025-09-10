<?php

namespace Database\Seeders;

use App\Models\Vendor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'admin@gmail.com')->first();
        $vendor = new Vendor();
        $vendor->banner = 'uploads\1215907585_jean icon.jpg';
        $vendor->phone = '8510863761';
        $vendor->email = 'admin@gmail.com';
        $vendor->address = 'india';
        $vendor->description = 'shop description';
        $vendor->user_id =  $user->id;
        $vendor->save();
    }
}