<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActorRequest;
use App\Models\Actor;
use Illuminate\Http\Request;

class ActorController extends Controller
{
    public function index(Request $request)
    {
        $needle = $request->query('needle');

        $query = Actor::query()->orderBy('name');

        if ($needle) {
            $query->where('name', 'like', "%{$needle}%");
        }

        return response()->json([
            'actors' => $query->get(),
        ]);
    }

    public function store(ActorRequest $request)
    {
        $actor = Actor::create($request->validated());

        return response()->json([
            'message' => 'Actor created.',
            'actor' => $actor,
        ], 201);
    }

    public function update(ActorRequest $request, $id)
    {
        $actor = Actor::find($id);
        if (!$actor) {
            return response()->json(['message' => 'Not found!'], 404);
        }

        $actor->update($request->validated());

        return response()->json([
            'message' => 'Actor updated.',
            'actor' => $actor,
        ]);
    }

    public function destroy($id)
    {
        $actor = Actor::find($id);
        if (!$actor) {
            return response()->json(['message' => 'Not found!'], 404);
        }

        $name = $actor->name;
        $actor->delete();

        return response()->json([
            'message' => 'Actor deleted.',
            'name' => $name,
        ]);
    }
}
