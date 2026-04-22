<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AutorController extends Controller
{
    // GET /api/autores
    public function index(): JsonResponse
    {
        $autores = Autor::with('libros')->get();
        return response()->json($autores, 200);
    }

    // GET /api/autores/{id}
    public function show(int $id): JsonResponse
    {
        $autor = Autor::with('libros')->find($id);
        if (!$autor) {
            return response()->json(['message' => 'Autor no encontrado'], 404);
        }
        return response()->json($autor, 200);
    }

    // POST /api/autores
    public function store(Request $request): JsonResponse
    {
        $request->validate(['nombre' => 'required|string|max:255']);
        $autor = Autor::create($request->only('nombre'));
        return response()->json($autor, 201);
    }

    // PUT /api/autores/{id}
    public function update(Request $request, int $id): JsonResponse
    {
        $autor = Autor::find($id);
        if (!$autor) {
            return response()->json(['message' => 'Autor no encontrado'], 404);
        }
        $request->validate(['nombre' => 'required|string|max:255']);
        $autor->update($request->only('nombre'));
        return response()->json($autor, 200);
    }

    // DELETE /api/autores/{id}
    public function destroy(int $id): JsonResponse
    {
        $autor = Autor::find($id);
        if (!$autor) {
            return response()->json(['message' => 'Autor no encontrado'], 404);
        }
        $autor->delete();
        return response()->json(['message' => 'Autor eliminado correctamente'], 200);
    }
}
