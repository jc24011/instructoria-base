<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LibroController extends Controller
{
    // GET /api/libros
    public function index(): JsonResponse
    {
        $libros = Libro::with(['categoria', 'autores'])->get();
        return response()->json($libros, 200);
    }

    // GET /api/libros/{id}
    public function show(int $id): JsonResponse
    {
        $libro = Libro::with(['categoria', 'autores'])->find($id);
        if (!$libro) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }
        return response()->json($libro, 200);
    }

    // POST /api/libros
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'titulo'          => 'required|string|max:255',
            'año_publicacion' => 'required|integer',
            'id_categoria'    => 'required|exists:categorias,id',
            'autores'         => 'sometimes|array',
            'autores.*'       => 'exists:autores,id',
        ]);

        $libro = Libro::create($request->only('titulo', 'año_publicacion', 'id_categoria'));

        if ($request->has('autores')) {
            $libro->autores()->sync($request->autores);
        }

        return response()->json($libro->load(['categoria', 'autores']), 201);
    }

    // PUT /api/libros/{id}
    public function update(Request $request, int $id): JsonResponse
    {
        $libro = Libro::find($id);
        if (!$libro) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }

        $request->validate([
            'titulo'          => 'required|string|max:255',
            'año_publicacion' => 'required|integer',
            'id_categoria'    => 'required|exists:categorias,id',
            'autores'         => 'sometimes|array',
            'autores.*'       => 'exists:autores,id',
        ]);

        $libro->update($request->only('titulo', 'año_publicacion', 'id_categoria'));

        if ($request->has('autores')) {
            $libro->autores()->sync($request->autores);
        }

        return response()->json($libro->load(['categoria', 'autores']), 200);
    }

    // DELETE /api/libros/{id}
    public function destroy(int $id): JsonResponse
    {
        $libro = Libro::find($id);
        if (!$libro) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }
        $libro->delete();
        return response()->json(['message' => 'Libro eliminado correctamente'], 200);
    }
}
