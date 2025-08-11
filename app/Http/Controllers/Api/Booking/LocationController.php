<?php

namespace App\Http\Controllers\Api\Booking;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $location = Location::all();

        $res = [
            'success' => true,
            'data' => $location,
            'message' => 'List Location',
        ];

        return response()->json($res, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'maps' => 'url|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $location = new Location;
        $location->name = $request->name;
        $location->address = $request->address;
        $location->maps = $request->maps;
        $location->save();

        $res = [
            'success' => true,
            'data' => $location,
            'message' => "Location Post",
        ];

        return response()->json($res, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $location = Location::find($id);

        if (! $location) {
            return response()->json([
                'message' => 'Data Not Found',
            ],404);
        }

        return response()->json([
            'success' => true,
            'data' => $location,
            'message' => 'Show Post Detail',
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'maps' => 'required|url|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $location = Location::find($id);
        $location->name = $request->name;
        $location->address = $request->address;
        $location->maps = $request->maps;
        $location->save();

        $res = [
            'success' => true,
            'data' => $location,
            'message' => "Location Put",
        ];

        return response()->json($res, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $location = Location::find($id);
        if (! $location) {
            return response()->json(['message' => 'Location Not Found'], 404);
        }

        $location->delete;

        return response()->json([
            'success'=>true,
        ],200);
    }
}
