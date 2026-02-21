<?php

namespace App\Http\Controllers;

use App\Models\Gym;
use Illuminate\Http\Request;

class GymController extends Controller
{
    
    public function index()
    {
        try {
            $gyms = Gym::all();

            return response()->json($gyms, 200);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch gyms',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    
    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'longitude' => 'required|numeric',
                'latitude' => 'required|numeric',
                'description' => 'nullable|string',
            ]);

            $gym = Gym::create($validated);

            return response()->json([
                'message' => 'Gym created successfully',
                'data' => $gym
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to create gym',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    
    public function show($id)
    {
        try {
            $gym = Gym::findOrFail($id);

            return response()->json($gym, 200);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gym not found',
                'message' => $e->getMessage()
            ], 404);
        }
    }

   
    public function update(Request $request, $id)
    {
        try {

            $gym = Gym::findOrFail($id);

            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'longitude' => 'sometimes|numeric',
                'latitude' => 'sometimes|numeric',
                'description' => 'nullable|string',
            ]);

            $gym->update($validated);

            return response()->json([
                'message' => 'Gym updated successfully',
                'data' => $gym
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to update gym',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    
    public function destroy($id)
    {
        try {

            $gym = Gym::findOrFail($id);
            $gym->delete();

            return response()->json([
                'message' => 'Gym deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to delete gym',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
