<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class employeecontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(['message' => 'Hello from employeecontroller index method!']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return response()->json(['message' => 'Hello from employeecontroller store method!']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json([
            'id' => $id,
            'message' => "Hello from employeecontroller show method! ID: $id"
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return response()->json([
            'id' => $id,
            'message' => "Hello from employeecontroller update method! ID: $id"
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return response()->json([
            'id' => $id,
            'message' => "Hello from employeecontroller destroy method! ID: $id"
        ]);
    }
}
