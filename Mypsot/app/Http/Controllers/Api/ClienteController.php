<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cliente\IndexClienteRequest;
use App\Http\Requests\Cliente\ClienteRequest;
use App\Http\Resources\ClienteResource;
use App\Models\Cliente;
use App\Queries\ClienteQuery;
use App\Services\ClienteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ClienteController extends Controller
{
    public function __construct(
        private readonly ClienteQuery $consulta,
        private readonly ClienteService $servicio,
    ) {}

    /** GET /api/clientes?q=&per_page=&papelera= */
    public function index(IndexClienteRequest $request): AnonymousResourceCollection
    {
        return ClienteResource::collection($this->consulta->listar($request->criterios()));
    }

    public function show(int $cliente): ClienteResource
    {
        return new ClienteResource(Cliente::query()->findOrFail($cliente));
    }

    public function store(ClienteRequest $request): JsonResponse
    {
        $registro = $this->servicio->crear($request->validated());

        return (new ClienteResource($registro))->response()->setStatusCode(201);
    }

    public function update(ClienteRequest $request, int $cliente): ClienteResource
    {
        return new ClienteResource($this->servicio->actualizar($cliente, $request->validated()));
    }

    public function destroy(int $cliente): Response
    {
        $this->servicio->eliminar($cliente);

        return response()->noContent();
    }

    public function restore(int $cliente): ClienteResource
    {
        return new ClienteResource($this->servicio->restaurar($cliente));
    }
}
