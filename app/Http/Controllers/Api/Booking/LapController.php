<?php

namespace App\Http\Controllers\Api\Booking;

use App\Http\Controllers\Controller;
use App\Models\Lap;
use Illuminate\Http\Request;

class LapController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lap = Lap::with('location')->get();

        $res = [
            'success' => true,
            'data' => $lap,
            'message' => 'List Lap',
        ];

        return response()->json($res, 200);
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
    public function show(Lap $lap)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lap $lap)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lap $lap)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lap $lap)
    {
        //
    }
}
