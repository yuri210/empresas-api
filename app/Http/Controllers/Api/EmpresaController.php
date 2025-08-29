<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class EmpresaController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $empresas = Empresa::all();
            
            return response()->json([
                'success' => true,
                'message' => 'Empresas obtenidas exitosamente',
                'data' => $empresas
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las empresas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), Empresa::rules());

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Errores de validación',
                    'errors' => $validator->errors()
                ], 422);
            }

            $empresa = Empresa::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Empresa creada exitosamente',
                'data' => $empresa
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la empresa',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(string $nit): JsonResponse
    {
        try {
            $empresa = Empresa::where('nit', $nit)->firstOrFail();

            return response()->json([
                'success' => true,
                'message' => 'Empresa encontrada',
                'data' => $empresa
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Empresa no encontrada con el NIT proporcionado'
            ], 404);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al buscar la empresa',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, string $nit): JsonResponse
    {
        try {
            $empresa = Empresa::where('nit', $nit)->firstOrFail();

            $validator = Validator::make($request->all(), Empresa::updateRules($empresa->id));

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Errores de validación',
                    'errors' => $validator->errors()
                ], 422);
            }

            $empresa->update($request->only(['nombre', 'direccion', 'telefono', 'estado']));

            return response()->json([
                'success' => true,
                'message' => 'Empresa actualizada exitosamente',
                'data' => $empresa->fresh()
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Empresa no encontrada con el NIT proporcionado'
            ], 404);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la empresa',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteInactive(): JsonResponse
    {
        try {
            $deletedCount = Empresa::where('estado', 'Inactivo')->delete();

            return response()->json([
                'success' => true,
                'message' => "Se eliminaron {$deletedCount} empresas inactivas",
                'deleted_count' => $deletedCount
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar empresas inactivas',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
