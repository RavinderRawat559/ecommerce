<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $Category = Category::all();
        return view('admin.category.index', compact('Category'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            //'icons' => ['required', 'not_in:empty'],
            'name' => ['required', 'max:200', 'unique:categories,name'],
            'status' => ['required']
        ]);
        $Category = new Category();

        //$Category->icons = $request->icons;
        $Category->name = $request->name;
        $Category->slug = Str::slug($request->name);
        $Category->status = $request->status;
        $Category->save();

        toastr('Created successfully!', 'success');
        return redirect()->route('admin.category.index');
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

        $Category = Category::findorFail($id);
        return view('admin.category.edit', compact('Category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            //'icons' => ['required', 'not_in:empty'],
            'name' => ['required', 'max:200', 'unique:categories,name,' . $id],
            'status' => ['required']
        ]);

        $Category =  Category::findorFail($id);
        //$Category->icons = $request->icons;
        $Category->name = $request->name;
        $Category->slug = Str::slug($request->name);
        $Category->status = $request->status;
        $Category->save();

        toastr('Created successfully!', 'success');
        return redirect()->route('admin.category.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)

    {
        $Category = Category::findOrFail($id);
        $Category->delete();
        return redirect()->route('admin.category.index')->with('success', 'Category deleted successfully!');
    }
}