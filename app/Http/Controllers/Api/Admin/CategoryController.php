<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class categoryController extends Controller
{
    public function index()
    {

        $categories = Category::all();

        return response()->json([
            'message' => "Categories returned success",
            'data' => $categories
        ],200);
    }


    public function store(Request $request)
    {

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'discribtion' => 'nullable|string|max:300',


        ]);


        $category = Category::create($data);
        return response()->json([
            'message' => "categorys Created Success",
            'data' => $category
        ],201);
    }

    public function show(string $id)
    {
        $category = Category::find($id);

        if(!$category){
        return response()->json([
            'message' => "category Not found",
            'data' => null
        ],404);
        }

        return response()->json([
            'message' => "categorys returned success",
            'data' => $category
        ],200);

    }

    public function update(Request $request, string $id)
    {

        $category = category::find($id);

        if(!$category){
            return response()->json([
                'message' => "category Not found",
                'data' => null
            ],404);
        }
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:150',
            'discribtion' => 'sometimes|nullable|string|max:300',

        ]);


        $category->update($data);

        return response()->json([
            'message' => "category updated success",
            'data' => $category
        ],200);
    }


    public function destroy(string $id)
    {
        $category = category::find($id);

        if(!$category){
            return response()->json([
                'message' => "category Not found",
                'data' => null
            ],404);
        }


        $category->delete();
        return response()->json([
            'message' => "category deleted success",
            'data' => $category
        ],200);
    }
}
