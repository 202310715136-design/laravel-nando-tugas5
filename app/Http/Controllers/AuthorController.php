<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{
    // READ ALL
    public function index()
    {
        $authors = Author::all();

        return response()->json([
            'status' => 'success',
            'data' => $authors
        ]);
    }

    // CREATE
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'bio' => 'nullable'
        ]);

        $author = Author::create([
            'name' => $request->name,
            'bio' => $request->bio
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Author berhasil ditambahkan',
            'data' => $author
        ], 201);
    }
}