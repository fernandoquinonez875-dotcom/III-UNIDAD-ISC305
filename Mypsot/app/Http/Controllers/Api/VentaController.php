<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Venta\IndexVentaRequest;
use App\Http\Requests\Venta\VentaRequest;
use App\Http\Resources\VentaResource;
use App\Models\Venta;
use App\Queries\VentaQuery;
use App\Services\VentaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class VentaController extends Controller
{
    public function __construct(
        private readonly VentaQuery $consulta,
        private readonly VentaService $servicio,
    ) {}

    /** GET /api/ventas?q=&per_page=&papelera= */
    public function index(IndexVentaRequest $request): AnonymousResourceCollection
    {
        return VentaResource::collection($this->consulta->listar($request->criterios()));
    }

    public function show(int $venta): VentaResource
    {
        return new VentaResource(Venta::query()->with(['cliente', 'detalles.producto'])->findOrFail($venta));
    }

    public function store(VentaRequest $request): JsonResponse
    {
        $registro = $this->servicio->crear($request->validated());

        return (new VentaResource($registro))->response()->setStatusCode(201);
    }

    public function update(VentaRequest $request, int $venta): VentaResource
    {
        return new VentaResource($this->servicio->actualizar($venta, $request->validated()));
    }

    public function destroy(int $venta): Response
    {
        $this->servicio->eliminar($venta);

        return response()->noContent();
    }

    public function restore(int $venta): VentaResource
    {
        return new VentaResource($this->servicio->restaurar($venta));
    }
}
