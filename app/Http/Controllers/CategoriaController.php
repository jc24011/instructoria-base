<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CategoriaController extends Controller
{
    // GET /api/categorias
    public function index(): JsonResponse
    {
        $categorias = Categoria::all();
        return response()->json($categorias, 200);
    }

    // GET /api/categorias/{id}
    public function show(int $id): JsonResponse
    {
        $categoria = Categoria::find($id);
        if (!$categoria) {
            return response()->json(['message' => 'Categoría no encontrada'], 404);
        }
        return response()->json($categoria, 200);
    }

    // POST /api/categorias
    public function store(Request $request): JsonResponse
    {
        $request->validate(['nombre' => 'required|string|max:255']);
        $categoria = Categoria::create($request->only('nombre'));
        return response()->json($categoria, 201);
    }

    // PUT /api/categorias/{id}
    public function update(Request $request, int $id): JsonResponse
    {
        $categoria = Categoria::find($id);
        if (!$categoria) {
            return response()->json(['message' => 'Categoría no encontrada'], 404);
        }
        $request->validate(['nombre' => 'required|string|max:255']);
        $categoria->update($request->only('nombre'));
        return response()->json($categoria, 200);
    }

    // DELETE /api/categorias/{id}
    public function destroy(int $id): JsonResponse
    {
        $categoria = Categoria::find($id);
        if (!$categoria) {
            return response()->json(['message' => 'Categoría no encontrada'], 404);
        }
        $categoria->delete();
        return response()->json(['message' => 'Categoría eliminada correctamente'], 200);
    }
}
