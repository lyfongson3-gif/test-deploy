<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    //

    public function index(Request $request){
        $categories = Category::query()
        ->where('active', true)
        ->when($request->search, function($query, $search){
            $query->where('name', 'like', "%{$search}%");
        })
        ->paginate(2);
        // SELECT * FROM categories WHERE active = true;
        // dd($categories);
        return view('category.index', [
            'categories'=> $categories
        ]);
    }

    public function store(Request $request){
        $request->validate([
            'name'=> 'required|string|max:255',
            'note'=> 'nullable|string',
        ]);

        $category = new Category();
        $category->name = $request->name;
        $category->note = $request->note;
        $category->save();

        return redirect()->route('category.index')
        ->with('success', 'Category created sucessfully.');
    }

    public function show($id){
        $category = Category::findOrFail($id);
        return response()->json($category);
    }

    public function update($id, Request $request){
        $request->validate([
            'name'=> 'required|string|max:255',
            'note'=> 'nullable|string',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'note' => $request->note
        ]);

        return redirect()->route('category.index')
        ->with('success', 'Category updated successfully.');
    }
}
