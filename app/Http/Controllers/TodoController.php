<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TodoController extends Controller
{
    // GET /api/todos
    public function index()
    {
        Log::info('Fetching all todos');
        $todos = Todo::all();
        Log::info('Todos fetched successfully', ['count' => $todos->count()]);
        return response()->json($todos, 200);
    }

    // POST /api/todos
    public function store(Request $request)
    {
        Log::info('Creating new todo', ['request' => $request->all()]);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $todo = Todo::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'is_completed' => false,
        ]);

        Log::info('Todo created successfully', ['id' => $todo->id]);
        return response()->json($todo, 201);
    }

    // GET /api/todos/{id}
    public function show($id)
    {
        Log::info("Fetching todo with ID: {$id}");

        $todo = Todo::findOrFail($id);

        Log::info('Todo fetched successfully', ['todo' => $todo]);
        return response()->json($todo, 200);
    }

    // PUT /api/todos/{id}
    public function update(Request $request, $id)
    {
        Log::info("Updating todo with ID: {$id}", ['request' => $request->all()]);

        $todo = Todo::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|nullable|string',
            'is_completed' => 'sometimes|boolean',
        ]);

        $todo->update($validated);

        Log::info("Todo updated successfully", ['todo' => $todo]);
        return response()->json($todo, 200);
    }

    // DELETE /api/todos/{id}
    public function destroy($id)
    {
        Log::info("Deleting todo with ID: {$id}");
        Todo::destroy($id);
        Log::info("Todo deleted", ['id' => $id]);
        return response()->json(['message' => 'Todo deleted.'], 200);
    }

    // PATCH /api/todos/{id}/toggle
    public function toggle($id)
    {
        Log::info("Toggling completion for todo with ID: {$id}");

        $todo = Todo::findOrFail($id);
        $todo->is_completed = !$todo->is_completed;
        $todo->save();

        Log::info("Todo toggled", ['id' => $id, 'is_completed' => $todo->is_completed]);
        return response()->json($todo, 200);
    }
}
