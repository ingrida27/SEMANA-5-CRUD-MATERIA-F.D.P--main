<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tutor;
use Illuminate\Http\RedirectResponse;

class TutorController extends Controller
{
    public function index()
    {
        $tutores = Tutor::all();
        return view('tutores.index', compact('tutores'));
    }

    public function create()
    {
        return view('tutores.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nome' => 'required',
            'cpf' => 'required|unique:tutors',
            'telefone' => 'required',
            'endereco' => 'required',
        ]);

        Tutor::create($request->all());

        return redirect()->route('tutores.index')
            ->with('success', 'Tutor cadastrado com sucesso!');
    }
}
