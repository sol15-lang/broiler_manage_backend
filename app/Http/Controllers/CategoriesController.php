<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categories;

class CategoriesController extends Controller
{
    /**
     * Display a listing of all categories or filter by type.
     */
    public function index(Request $request)
    {
        try {
            $query = Categories::query();

            if ($request->has('type')) {
                $query->where('category_type', $request->type);
            }

            $categories = $query->get();

            return response()->json($categories);
        } catch (\Exception $error) {
            return response()->json([
                'Error' => 'Failed to fetch categories.',
                'Message' => $error->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:categories,name',
            'category_type' => 'required|in:feed,medicine,equipment,general'
        ]);

        try {
            $category = Categories::create([
                'name' => $request->name,
                'category_type' => $request->category_type
            ]);

            return response()->json($category, 201);
        } catch (\Exception $error) {
            return response()->json([
                'Error' => 'Failed to create category.',
                'Message' => $error->getMessage()
            ], 500);
        }
    }

    /**
     * Show a single category by ID.
     */
    public function show($id)
    {
        try {
            $category = Categories::findOrFail($id);
            return response()->json($category);
        } catch (\Exception $error) {
            return response()->json([
                'Error' => 'Category not found.',
                'Message' => $error->getMessage()
            ], 404);
        }
    }

    /**
     * Update a category.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'sometimes|required|string|unique:categories,name,' . $id,
            'category_type' => 'sometimes|required|in:feed,medicine,equipment,general'
        ]);

        try {
            $category = Categories::findOrFail($id);

            $category->update($request->only('name', 'category_type'));

            return response()->json($category);
        } catch (\Exception $error) {
            return response()->json([
                'Error' => 'Failed to update category.',
                'Message' => $error->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a category.
     */
    public function destroy($id)
    {
        try {
            $category = Categories::findOrFail($id);
            $category->delete();

            return response()->json(['message' => 'Category deleted successfully.']);
        } catch (\Exception $error) {
            return response()->json([
                'Error' => 'Failed to delete category.',
                'Message' => $error->getMessage()
            ], 500);
        }
    }
}
