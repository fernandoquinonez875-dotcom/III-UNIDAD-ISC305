<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Categoria\IndexCategoriaRequest;
use App\Http\Requests\Categoria\CategoriaRequest;
use App\Http\Resources\CategoriaResource;
use App\Models\Categoria;
use App\Queries\CategoriaQuery;
use App\Services\CategoriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class CategoriaController extends Controller
{
    public function __construct(
        private readonly CategoriaQuery $consulta,
        private readonly CategoriaService $servicio,
    ) {}

    /** GET /api/categorias?q=&per_page=&papelera= */
    public function index(IndexCategoriaRequest $request): AnonymousResourceCollection
    {
        return CategoriaResource::collection($this->consulta->listar($request->criterios()));
    }

    public function show(int $categoria): CategoriaResource
    {
        return new CategoriaResource(Categoria::query()->withCount('productos')->findOrFail($categoria));
    }

    public function store(CategoriaRequest $request): JsonResponse
    {
        $registro = $this->servicio->crear($request->validated());

        return (new CategoriaResource($registro))->response()->setStatusCode(201);
    }

    public function update(CategoriaRequest $request, int $categoria): CategoriaResource
    {
        return new CategoriaResource($this->servicio->actualizar($categoria, $request->validated()));
    }

    public function destroy(int $categoria): Response
    {
        $this->servicio->eliminar($categoria);

        return response()->noContent();
    }

    public function restore(int $categoria): CategoriaResource
    {
        return new CategoriaResource($this->servicio->restaurar($categoria));
    }
}
