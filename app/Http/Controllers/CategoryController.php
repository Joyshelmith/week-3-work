<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        return Category::create($request->all());
    }

    public function index()
    {
        return Category::all();
    }
}
