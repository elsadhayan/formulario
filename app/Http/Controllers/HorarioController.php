<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Horario;

class HorarioController extends Controller
{
   public function index($maestro_id)
    {
        return Horario::where('maestro_id', $maestro_id)->get();
    }

    // Guardar nuevo horario
    public function store(Request $request)
    {
        $horarios = $request->input('horarios'); // array de horarios

        foreach ($horarios as $h) {
            Horario::create([
                'maestro_id'  => $request->maestro_id,  // Cambiado
                'taller_id'   => $request->taller_id,   // Cambiado
                'dia_semana'  => $h['dia_semana'],
                'hora_inicio' => $h['hora_inicio'],
                'hora_fin'    => $h['hora_fin'],
                'grupo'       => $h['grupo'] ?? null,
                'salon_id'    => $h['salon_id'] ?? null  // Cambiado
            ]);
        }

        return response()->json(['message' => 'Horario guardado correctamente']);
    }

    // Actualizar horario existente
    public function update(Request $request, $maestro_id)
    {
        Horario::where('maestro_id', $maestro_id)->delete(); // Borramos para volver a guardar

        return $this->store($request);
    }

    // Eliminar horarios de un maestro
    public function destroy($maestro_id)
    {
        Horario::where('maestro_id', $maestro_id)->delete();

        return response()->json(['message' => 'Horarios eliminados correctamente']);
    }
}
