<?php

namespace App\Http\Controllers;

use App\Models\Phone;
use App\Http\Requests\StorePhoneRequest;
use App\Http\Requests\UpdatePhoneRequest;
use App\Http\Resources\PhoneResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PhoneController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Phone::query();

            // Filtros opcionales
            if ($request->has('brand')) {
                $query->byBrand($request->brand);
            }

            if ($request->has('smartphones_only') && $request->smartphones_only) {
                $query->smartphones();
            }

            if ($request->has('min_price')) {
                $query->priceRange($request->min_price, $request->max_price);
            }

            // Límite de registros (máximo 20 por defecto)
            $limit = $request->get('limit', 10);
            $limit = min($limit, 50); // Máximo 50 registros

            $phones = $query->orderBy('created_at', 'desc')
                          ->limit($limit)
                          ->get();

            return response()->json([
                'success' => true,
                'message' => 'Teléfonos obtenidos correctamente',
                'total' => $phones->count(),
                'data' => PhoneResource::collection($phones)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los teléfonos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StorePhoneRequest $request
     * @return JsonResponse
     */
    public function store(StorePhoneRequest $request): JsonResponse
    {
        try {
            $phone = Phone::create($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Teléfono creado exitosamente',
                'data' => new PhoneResource($phone)
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el teléfono',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param Phone $phone
     * @return JsonResponse
     */
    public function show(Phone $phone): JsonResponse
    {
        try {
            // Cargar la relación con la categoría
            $phone->load('category');
            
            return response()->json([
                'success' => true,
                'message' => 'Teléfono obtenido correctamente',
                'data' => new PhoneResource($phone)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el teléfono',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdatePhoneRequest $request
     * @param Phone $phone
     * @return JsonResponse
     */
    public function update(UpdatePhoneRequest $request, Phone $phone): JsonResponse
    {
        try {
            $phone->update($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Teléfono actualizado exitosamente',
                'data' => new PhoneResource($phone)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el teléfono',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Phone $phone
     * @return JsonResponse
     */
    public function destroy(Phone $phone): JsonResponse
    {
        try {
            $phone->delete();

            return response()->json([
                'success' => true,
                'message' => 'Teléfono eliminado exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el teléfono',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get paginated phones (when needed)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function paginated(Request $request): JsonResponse
    {
        try {
            $query = Phone::query();

            // Filtros opcionales
            if ($request->has('brand')) {
                $query->byBrand($request->brand);
            }

            if ($request->has('smartphones_only') && $request->smartphones_only) {
                $query->smartphones();
            }

            if ($request->has('min_price')) {
                $query->priceRange($request->min_price, $request->max_price);
            }

            // Paginación
            $perPage = $request->get('per_page', 15);
            $phones = $query->orderBy('created_at', 'desc')->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Teléfonos obtenidos correctamente',
                'data' => $phones
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los teléfonos',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
