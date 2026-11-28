<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostsController extends Controller
{
    /**
     * Display a listing of the resource.
    */
    private $posts = [
        ['title' => "post 1" , 'description' => "description 1"],
        ['title' => "post 2", 'description' => "description 2"],
        ['title' => "post 3", 'description' => "description 3"],
        ['title' => "post 4", 'description' => "description 4"],
        ['title' => "post 5", 'description' => "description 5"],
    ];
    public function index()
    {
        return view("posts_index", ['posts' => $this->posts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("create_post");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view("single_post", ['post' => $this->posts[$id]]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view("edit_post");
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
