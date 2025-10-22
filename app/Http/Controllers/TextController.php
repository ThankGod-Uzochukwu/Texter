<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TextController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
  
        $texts = [
            [
                'author' => 'Jane Doe',
                'message' => 'Just started my first laravel app',
                'time' => '5 minutes ago',
            ],
            [
                'author' => 'Jane Smith',
                'message' => 'Just started my first laravel again',
                'time' => '5 minutes ago', 
            ],
            [
                'author' => 'Jane Alice',
                'message' => 'Just started my first laravel apparently',
                'time' => '5 minutes ago',
            ],
        ];

       return view('home', ['texts' => $texts]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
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
