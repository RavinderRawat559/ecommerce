<?php

namespace App\Http\Controllers\Backend;

use App\Models\Brand;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ChildCategory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    use ImageUploadTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        $vendor = Vendor::all();
        return view('admin.product.index', compact('vendor', 'products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $brands = Brand::all();
        $categories = Category::all();
        return view('admin.product.create', compact('categories', 'brands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'image' => ['required', 'image', 'max:3000'],
            'name' => ['required', 'max:200'],
            'category' => ['required'],
            'brand' => ['required'],
            'price' => ['required', 'numeric'],
            'qty' => ['required', 'integer'],
            'short_description' => ['required'],
        ]);

        $imagePath = $this->uploadImage($request, 'image', 'uploads');
        $product = new Product();
        $product->thum_image = $imagePath;
        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->vendor_id = Auth::user()->vendor->id;
        $product->category_id = $request->category;
        $product->sub_category_id = $request->sub_category ?? 0;
        $product->child_category_id = $request->child_category ?? 0;
        $product->brand_id = $request->brand;
        $product->price = $request->price;
        $product->offer_price = $request->offer_price ?? null;
        $product->offer_start_date = $request->offer_start_date ?? null;
        $product->offer_end_date = $request->offer_end_date ?? null;
        $product->qty = $request->qty;
        $product->short_description = $request->short_description;
        $product->product_type = $request->product_type ?? null;


        $product->save();
        toastr()->success('Created Successfully!');
        return redirect()->route('admin.products.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findorFail($id);
        $categories = Category::all();
        $subCategories = SubCategory::where('category_id', $product->category_id)->get();
        $childCategories = ChildCategory::where('sub_category_id', $product->sub_category_id)->get();
        $brands = Brand::all();


        return view('admin.product.edit', compact('product', 'categories', 'brands', 'subCategories', 'childCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'image' => ['nullable', 'image', 'max:3000'],
            'name' => ['required', 'max:200'],
            'category' => ['required'],
            'brand' => ['required'],
            'price' => ['required', 'numeric'],
            'qty' => ['required', 'integer'],
            'short_description' => ['required'],
        ]);
        $product = Product::findOrFail($id);

        $imagePath = $this->updateImage($request, 'image', 'uploads', $product->thum_image);

        $product->thum_image =  empty(!$imagePath) ? $imagePath :$product->thum_image;
        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->vendor_id = Auth::user()->vendor->id;
        $product->category_id = $request->category;
        $product->sub_category_id = $request->sub_category ?? 0;
        $product->child_category_id = $request->child_category ?? 0;
        $product->brand_id = $request->brand;
        $product->price = $request->price;
        $product->offer_price = $request->offer_price ?? null;
        $product->offer_start_date = $request->offer_start_date ?? null;
        $product->offer_end_date = $request->offer_end_date ?? null;
        $product->qty = $request->qty;
        $product->short_description = $request->short_description;
        $product->product_type = $request->product_type ?? null;


        $product->save();
        toastr()->success('update Successfully!');
        return redirect()->route('admin.products.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Get all subcategories for a given category.
     */
    public function getsubCategories(Request $request)
    {
        $subCategories = SubCategory::where('category_id', $request->id)->get();
        return response()->json($subCategories);
    }

    /**
     * Get all child categories for a given subcategory.
     */
    public function getchildCategories(Request $request)
    {
        $childCategories = ChildCategory::where('sub_category_id', $request->id)->get();
        return response()->json($childCategories);
    }
}