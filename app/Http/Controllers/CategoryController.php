<?php
namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'categories' => Category::orderBy('name')->get()
        ]);
    }

    public function store(CategoryRequest $request)
    {
        $category = Category::create($request->validated());

        return response()->json([
            'message' => 'Category created.',
            'category' => $category,
        ], 201);
    }

    public function update(CategoryRequest $request, $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Not found!'], 404);
        }

        $category->update($request->validated());

        return response()->json([
            'message' => 'Category updated.',
            'category' => $category,
        ]);
    }

    public function destroy($id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Not found!'], 404);
        }

        $name = $category->name;
        $category->delete();

        return response()->json([
            'message' => 'Category deleted.',
            'name' => $name,
        ]);
    }
}
