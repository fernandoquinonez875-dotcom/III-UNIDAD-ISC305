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
}