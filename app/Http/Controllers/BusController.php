<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BusController extends Controller
{
    public function index()
    {
        $buses = Bus::where('user_id', Auth::id())->get();
        return view('buses.index', compact('buses'));
    }

    public function create()
    {
        return view('buses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'placa' => 'required|unique:buses',
            'modelo' => 'required',
            'ano' => 'required|integer',
        ]);

        Bus::create([
            'placa' => $request->placa,
            'modelo' => $request->modelo,
            'ano' => $request->ano,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('buses.index')->with('success', 'Ônibus cadastrado com sucesso!');
    }

    public function edit(Bus $bus)
    {
        $this->authorize('update', $bus);
        return view('buses.edit', compact('bus'));
    }

    public function update(Request $request, Bus $bus)
    {
        $bus->update($request->only(['placa', 'modelo', 'ano']));
        return redirect()->route('buses.index')->with('success', 'Ônibus atualizado!');
    }

    public function destroy(Bus $bus)
    {
        $bus->delete();
        return redirect()->route('buses.index')->with('success', 'Ônibus removido!');
    }
}
