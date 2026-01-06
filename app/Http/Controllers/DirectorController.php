<?php

namespace App\Http\Controllers;

use App\Http\Requests\DirectorRequest;
use App\Models\Director;
use Illuminate\Http\Request;

class DirectorController extends Controller
{
    public function index(Request $request)
    {
        $needle = $request->query('needle');

        $query = Director::query()->orderBy('name');

        if ($needle) {
            $query->where('name', 'like', "%{$needle}%");
        }

        return response()->json([
            'directors' => $query->get(),
        ]);
    }

    public function store(DirectorRequest $request)
    {
        $director = Director::create($request->validated());

        return response()->json([
            'message' => 'Director created.',
            'director' => $director,
        ], 201);
    }

    public function update(DirectorRequest $request, $id)
    {
        $director = Director::find($id);
        if (!$director) {
            return response()->json(['message' => 'Not found!'], 404);
        }

        $director->update($request->validated());

        return response()->json([
            'message' => 'Director updated.',
            'director' => $director,
        ]);
    }

    public function destroy($id)
    {
        $director = Director::find($id);
        if (!$director) {
            return response()->json(['message' => 'Not found!'], 404);
        }

        $name = $director->name;
        $director->delete();

        return response()->json([
            'message' => 'Director deleted.',
            'name' => $name,
        ]);
    }
}
