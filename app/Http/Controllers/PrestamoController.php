<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PrestamoController extends Controller
{
    // GET /api/prestamos
    public function index(): JsonResponse
    {
        $prestamos = Prestamo::with(['usuario', 'detalles.libro'])->get();
        return response()->json($prestamos, 200);
    }

    // GET /api/prestamos/{id}
    public function show(int $id): JsonResponse
    {
        $prestamo = Prestamo::with(['usuario', 'detalles.libro'])->find($id);
        if (!$prestamo) {
            return response()->json(['message' => 'Préstamo no encontrado'], 404);
        }
        return response()->json($prestamo, 200);
    }

    // POST /api/prestamos
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'id_usuario'       => 'required|exists:users,id',
            'fecha_prestamo'   => 'required|date',
            'fecha_devolucion' => 'required|date|after_or_equal:fecha_prestamo',
        ]);

        $prestamo = Prestamo::create(
            $request->only('id_usuario', 'fecha_prestamo', 'fecha_devolucion')
        );

        return response()->json($prestamo->load('usuario'), 201);
    }

    // PUT /api/prestamos/{id}
    public function update(Request $request, int $id): JsonResponse
    {
        $prestamo = Prestamo::find($id);
        if (!$prestamo) {
            return response()->json(['message' => 'Préstamo no encontrado'], 404);
        }

        $request->validate([
            'id_usuario'       => 'required|exists:users,id',
            'fecha_prestamo'   => 'required|date',
            'fecha_devolucion' => 'required|date|after_or_equal:fecha_prestamo',
        ]);

        $prestamo->update(
            $request->only('id_usuario', 'fecha_prestamo', 'fecha_devolucion')
        );

        return response()->json($prestamo->load(['usuario', 'detalles.libro']), 200);
    }

    // DELETE /api/prestamos/{id}
    public function destroy(int $id): JsonResponse
    {
        $prestamo = Prestamo::find($id);
        if (!$prestamo) {
            return response()->json(['message' => 'Préstamo no encontrado'], 404);
        }
        $prestamo->delete();
        return response()->json(['message' => 'Préstamo eliminado correctamente'], 200);
    }
}
