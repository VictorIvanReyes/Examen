<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class VehiculoController extends Controller
{
    public function index()
    {
        return Inertia::render('vehiculos/index', [
            'vehiculos' => Vehiculo::with('cliente')->get(),
            'clientes' => Cliente::all() // Necesario para el select al crear/editar
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'placa' => 'required|string|max:10',
            'marca' => 'required|string|max:50',
            'modelo' => 'required|string|max:50',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // Guarda la foto en storage/app/public/vehiculos
            $path = $request->file('foto')->store('vehiculos', 'public');
            $validated['foto'] = $path;
        }

        Vehiculo::create($validated);
        return redirect()->route('vehiculos.index');
    }

    public function update(Request $request, Vehiculo $vehiculo)
    {
        // Nota: Al enviar archivos mediante un método PUT/PATCH en formularios multipart con Inertia, 
        // a veces es necesario simularlo usando POST y mandando un campo _method = 'PUT'.
        $validated = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'placa' => 'required|string|max:10',
            'marca' => 'required|string|max:50',
            'modelo' => 'required|string|max:50',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // Eliminar foto antigua si existe
            if ($vehiculo->foto) {
                Storage::disk('public')->delete($vehiculo->foto);
            }
            $path = $request->file('foto')->store('vehiculos', 'public');
            $validated['foto'] = $path;
        }

        $vehiculo->update($validated);
        return redirect()->route('vehiculos.index');
    }

    public function destroy(Vehiculo $vehiculo)
    {
        if ($vehiculo->foto) {
            Storage::disk('public')->delete($vehiculo->foto);
        }
        $vehiculo->delete();
        return redirect()->route('vehiculos.index');
    }
}