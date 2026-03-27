<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
   public function index()
{
    $categories = Category::all();
    return view('category', compact('categories'));
}
public function edit($id)
{
    $category = Category::findOrFail($id);
    return view('edit_category', compact('category'));
}
public function update(Request $request, $id)
{
    $category = Category::findOrFail($id);

    $category->update([
        'name' => $request->name
    ]);

    return redirect()->route('categories.index');
}
public function destroy($id)
{
    $category = Category::findOrFail($id);
    $category->delete();

    return redirect()->route('categories.index');
}
}