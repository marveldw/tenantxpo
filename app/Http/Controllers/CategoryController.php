<?php
// ...
class CategoryController extends Controller
{
    public function index()
    {
        // return view('categories.index', ['categories' => Category::all()]);
        return view('events.category', ['category_name' => 'Semua Kategori']);
    }

    public function show($category)
    {
        // return view('categories.show', ['category' => Category::findOrFail($category)]);
        return redirect()->route('categories.events', $category);
    }

    public function events($category)
    {
        // return view('events.category', ['events' => $category->events]);
        return view('events.category', ['category_name' => 'Seni & Budaya']);
    }
}