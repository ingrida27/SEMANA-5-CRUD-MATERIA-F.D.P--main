<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consulta;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class ConsultaController extends Controller
{
    public function index()
    {
        $consultas = Consulta::with(['animal', 'veterinario'])->get();
        return view('consultas.index', compact('consultas'));
    }

    public function create()
    {
        $animais = Animal::all();
        $veterinarios = User::where('cargo', 'veterinario')->get();
        return view('consultas.create', compact('animais', 'veterinarios'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'animal_id' => 'required|exists:animals,id',
            'veterinario_id' => 'required|exists:users,id',
            'data_consulta' => 'required|date',
            'descricao' => 'required',
            'tratamento' => 'nullable|string',
        ]);

        Consulta::create($request->all());

        return redirect()->route('consultas.index')
            ->with('success', 'Consulta criada com sucesso!');
    }

    public function edit($id)
    {
        $consulta = Consulta::findOrFail($id);
        $animais = Animal::all();
        $veterinarios = User::where('cargo', 'veterinario')->get();
        return view('consultas.edit', compact('consulta','animais','veterinarios'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'animal_id' => 'required|exists:animals,id',
            'veterinario_id' => 'required|exists:users,id',
            'data_consulta' => 'required|date',
            'descricao' => 'required',
        ]);

        $consulta = Consulta::findOrFail($id);
        $consulta->update($request->all());

        return redirect()->route('consultas.index')
            ->with('success', 'Consulta atualizada com sucesso!');
    }

    public function destroy($id): RedirectResponse
    {
        $consulta = Consulta::findOrFail($id);
        $consulta->delete();

        return redirect()->route('consultas.index')
            ->with('success', 'Consulta excluída com sucesso!');
    }
}
