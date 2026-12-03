<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {

        // $books = Book::with('category:id,name')->get();
        $books = Book::with('category:id,name')->paginate(3);

        return response()->json([
            'message' => "books returned success",
            'data' => $books
        ],200);
    }

    public function booksByCategory(string $id)
    {
        $books = Book::with('category')
            ->where('category_id', $id)
            ->get();

        if ($books->isEmpty()) {
            return response()->json([
                'message' => 'No books found in this category',
                'data' => []
            ], 404);
        }

        return response()->json([
            'message' => 'Books returned successfully',
            'data' => $books
        ], 200);
    }



    public function search(Request $request)
    {
        $books = Book::with('category:id,name')
            ->where('title', 'LIKE', '%' . $request->title . '%')
            ->paginate(3);

        return response()->json([
            'message' => 'Search results returned successfully',
            'data' => $books
        ], 200);
    }

    public function store(Request $request)
    {

        $data = $request->validate([
            'title' => 'required|string|max:150',
            'author' => 'required|string|max:200',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|integer|exists:categories,id',

        ]);


        $book = Book::create($data);
        return response()->json([
            'message' => "books Created Success",
            'data' => $book
        ],201);
    }

    public function show(string $id)
    {
        $book = Book::with('category')->find($id);

        if(!$book){
        return response()->json([
            'message' => "book Not found",
            'data' => null
        ],404);
        }

        return response()->json([
            'message' => "books returned success",
            'data' => $book
        ],200);

    }

    public function update(Request $request, string $id)
    {

        $book = Book::find($id);

        if(!$book){
            return response()->json([
                'message' => "book Not found",
                'data' => null
            ],404);
        }
        $data = $request->validate([
            'title' => 'sometimes|required|string|max:150',
            'author' => 'sometimes|required|string|max:200',
            'price' => 'sometimes|required|numeric|min:0',
            'category_id' => 'sometimes|required|integer|exists:categories,id',
        ]);


        $book->update($data);

        return response()->json([
            'message' => "book updated success",
            'data' => $book
        ],200);
    }


    public function destroy(string $id)
    {
        $book = Book::find($id);

        if(!$book){
            return response()->json([
                'message' => "book Not found",
                'data' => null
            ],404);
        }

        $book->delete();


        return response()->json([
            'message' => "book deleted success",
            'data' => $book
        ],200);
    }
}
