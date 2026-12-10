<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Producto\IndexProductoRequest;
use App\Http\Requests\Producto\ProductoRequest;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use App\Queries\ProductoQuery;
use App\Services\ProductoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProductoController extends Controller
{
    public function __construct(
        private readonly ProductoQuery $consulta,
        private readonly ProductoService $servicio,
    ) {}

    /** GET /api/productos?q=&per_page=&papelera= */
    public function index(IndexProductoRequest $request): AnonymousResourceCollection
    {
        return ProductoResource::collection($this->consulta->listar($request->criterios()));
    }

    public function show(int $producto): ProductoResource
    {
        return new ProductoResource(Producto::query()->with('categoria')->findOrFail($producto));
    }

    public function store(ProductoRequest $request): JsonResponse
    {
        $registro = $this->servicio->crear($request->validated());

        return (new ProductoResource($registro))->response()->setStatusCode(201);
    }

    public function update(ProductoRequest $request, int $producto): ProductoResource
    {
        return new ProductoResource($this->servicio->actualizar($producto, $request->validated()));
    }

    public function destroy(int $producto): Response
    {
        $this->servicio->eliminar($producto);

        return response()->noContent();
    }

    public function restore(int $producto): ProductoResource
    {
        return new ProductoResource($this->servicio->restaurar($producto));
    }
}
