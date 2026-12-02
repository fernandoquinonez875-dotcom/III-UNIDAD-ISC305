<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EstudianteController extends Controller
{
    public function index()
    {
        $estudiantes = Estudiante::orderBy('id')->get();
        return response()->json($estudiantes, 200);
    }

    public function show(int $id)
    {
        $estudiante = Estudiante::findOrFail($id);
        return response()->json($estudiante, 200);
    }

        public function store(Request $request)
    {
        $datos = $request->validate([
            'dni' => ['required', 'regex:/^[0-9]{13}$/',
                'unique:estudiantes,dni'],
            'nombre' => ['required', 'string', 'max:100'],
            'fecha_nacimiento' => ['required', 'date',
                'before_or_equal:today'],
        ]);

        $estudiante = new Estudiante();
        $estudiante->dni = $datos['dni'];
        $estudiante->nombre = $datos['nombre'];
        $estudiante->fecha_nacimiento = $datos['fecha_nacimiento'];
        $estudiante->save();

        return response()->json($estudiante, 201);
    }

        public function update(Request $request, int $id)
    {
        $estudiante = Estudiante::findOrFail($id);

        $datos = $request->validate([
            'dni' => ['required', 'regex:/^[0-9]{13}$/',
                Rule::unique('estudiantes', 'dni')->ignore($estudiante)],
            'nombre' => ['required', 'string', 'max:100'],
            'fecha_nacimiento' => ['required', 'date',
                'before_or_equal:today'],
        ]);

        $estudiante->dni = $datos['dni'];
        $estudiante->nombre = $datos['nombre'];
        $estudiante->fecha_nacimiento = $datos['fecha_nacimiento'];
        $estudiante->save();

        return response()->json($estudiante, 200);
    }

        public function destroy(int $id)
    {
        $estudiante = Estudiante::findOrFail($id);
        $estudiante->delete();
        return response()->noContent();
    }
}