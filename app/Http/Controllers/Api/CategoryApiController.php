<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryApiController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('id', 'desc')->get();
        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    public function show($id)
    {
        $category = Category::findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $category,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
        ]);

        $category = Category::create($data);

        return response()->json([
            'success' => true,
            'data' => $category,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
        ]);

        $category = Category::findOrFail($id);
        $category->update($data);

        return response()->json([
            'success' => true,
            'data' => $category,
        ]);
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json([
            'success' => true,
            'data' => null,
        ]);
    }

    // Convenience GET endpoints for testing from Postman when CSRF/middleware blocks POST/PUT/DELETE
    public function storeViaGet(Request $request)
    {
        $name = $request->query('name');
        $price = $request->query('price');
        $description = $request->query('description');

        if (!$name || !$price) {
            return response()->json(['success' => false, 'message' => 'name and price are required'], 400);
        }

        $category = Category::create([
            'name' => $name,
            'description' => $description,
            'price' => $price,
        ]);

        return response()->json(['success' => true, 'data' => $category], 201);
    }

    public function updateViaGet(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $name = $request->query('name');
        $price = $request->query('price');
        $description = $request->query('description');

        $data = [];
        if ($name !== null) $data['name'] = $name;
        if ($price !== null) $data['price'] = $price;
        if ($description !== null) $data['description'] = $description;

        if (empty($data)) {
            return response()->json(['success' => false, 'message' => 'no fields to update'], 400);
        }

        $category->update($data);

        return response()->json(['success' => true, 'data' => $category]);
    }

    public function destroyViaGet($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return response()->json(['success' => true, 'data' => null]);
    }
}
