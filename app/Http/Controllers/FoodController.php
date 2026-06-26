<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Food;

class FoodController extends Controller
{
    // GET all foods
    public function index()
    {
        return Food::all();
    }

    // POST create food
    public function store(Request $request)
    {
        $food = Food::create([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'category' => $request->category,
            'image' => $request->image
        ]);

        return response()->json($food, 201);
    }
    // DELETE food
public function destroy($id)
{
    $food = Food::find($id);

    if (!$food) {
        return response()->json([
            'message' => 'Food not found'
        ], 404);
    }

    $food->delete();

    return response()->json([
        'message' => 'Food deleted successfully'
    ]);
}
// UPDATE food
public function update(Request $request, $id)
{
    $food = Food::find($id);

    if (!$food) {
        return response()->json([
            'message' => 'Food not found'
        ], 404);
    }

    $food->update([
        'name' => $request->name,
        'price' => $request->price,
        'description' => $request->description,
        'category' => $request->category,
        'image' => $request->image
    ]);

    return response()->json([
        'message' => 'Food updated successfully',
        'food' => $food
    ]);
}
}