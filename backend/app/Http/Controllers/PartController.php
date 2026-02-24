<?php

namespace App\Http\Controllers;

use App\Models\Part;
use Illuminate\Http\Request;

class PartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Part::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $part = Part::create($request->all());
        return response()->json($part, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $part = Part::find($id);
        return response()->json($part, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $part = Part::find($id);
        $part->update($request->all());
        return response()->json($part, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $part = Part::find($id);
        $part->delete();
        return response()->json(null, 204);
    }
}
