<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /** Display a listing of the resource. */
    // public function index()
    // {
    //     $category = Category::all();

    //     return response()->json($category);
    // }

    /** Store a newly created resource in storage. */

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
