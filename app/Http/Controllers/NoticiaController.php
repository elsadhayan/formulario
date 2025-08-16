<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use app\Models\Noticia;


class NoticiaController extends Controller
{
     public function index ()
     {
        return response()->json(Noticia::all());
     }

     public function store(Request $request)
    {
        $request->validate([
            'imagen' => 'required|string',
            'descripcion' => 'required|string',
        ]);

        $noticia = Noticia::create($request->all());

        return response()->json($noticia, 201);
    }

    // Mostrar una noticia específica
    public function show($id)
    {
        $noticia = Noticia::findOrFail($id);
        return response()->json($noticia);
    }

    // Actualizar una noticia
    public function update(Request $request, $id)
    {
        $noticia = Noticia::findOrFail($id);

        $request->validate([
            'imagen' => 'nullable|string',
            'descripcion' => 'nullable|string',
        ]);

        $noticia->update($request->all());

        return response()->json($noticia);
    }

    // Eliminar una noticia
    public function destroy($id)
    {
        $noticia = Noticia::findOrFail($id);
        $noticia->delete();

        return response()->json(['mensaje' => 'Noticia eliminada']);
    }


}
