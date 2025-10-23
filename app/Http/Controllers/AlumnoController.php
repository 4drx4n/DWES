<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlumnoController extends Controller
{
    private $fileAlumnos = "alumnos.json";

    // Leer alumnos desde JSON
    private function leerArchivoAlumnos() {
        if (!Storage::exists($this->fileAlumnos)) {
            Storage::put($this->fileAlumnos, json_encode([]));
        }

        $contenido = Storage::get($this->fileAlumnos);
        return json_decode($contenido, true);
    }

    // Guardar alumnos al JSON
    private function guardarAlumnos($alumnos) {
        Storage::put($this->fileAlumnos, json_encode($alumnos, JSON_PRETTY_PRINT));
    }

    // Mostrar listado de alumnos
    public function leerAlumnos() {
        $alumnos = $this->leerArchivoAlumnos();
        return view('alumnos.index', ['alumnos' => $alumnos]);
    }

    // Mostrar formulario para crear alumno
    public function createAlumno() {
        return view('alumnos.create');
    }

    // Guardar nuevo alumno
    public function guardarNuevoAlumno(Request $request) {
        $request->validate([
            'nombre' => 'required|regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/u|max:100',
            'edad' => 'required|numeric|min:18|max:45'
        ]);

        $alumnos = $this->leerArchivoAlumnos();

        $nuevo = [
            'id' => uniqid(),
            'nombre' => $request->input('nombre'),
            'edad' => $request->input('edad')
        ];

        $alumnos[] = $nuevo;
        $this->guardarAlumnos($alumnos);

        return redirect()->route('alumnos.index')->with('success', 'Alumno añadido correctamente.');
    }

    // Mostrar formulario de edición
    public function editAlumno($id) {
        $alumnos = $this->leerArchivoAlumnos();
        $alumno = null;

        // Buscar alumno por id
        foreach ($alumnos as $a) {
            if ($a['id'] === $id) {
                $alumno = $a;
                break;
            }
        }

        return view('alumnos.edit', ['alumno' => $alumno]);
    }

    // Actualizar datos del alumno
    public function updateAlumno(Request $request, $id) {
        $alumnos = $this->leerArchivoAlumnos();

        foreach ($alumnos as $indice => $a) {
            if ($a['id'] === $id) {
                $alumnos[$indice]['nombre'] = $request->input('nombre');
                $alumnos[$indice]['edad'] = $request->input('edad');
                break;
            }
        }

        $this->guardarAlumnos($alumnos);

        return redirect()->route('alumnos.index')->with('success', 'Alumno actualizado correctamente.');
    }

    // Eliminar alumno
    public function borrarAlumno($id) {
        $alumnos = $this->leerArchivoAlumnos();
        $nuevos = [];

        foreach ($alumnos as $a) {
            if ($a['id'] !== $id) {
                $nuevos[] = $a;
            }
        }

        $this->guardarAlumnos($nuevos);

        return redirect()->route('alumnos.index')->with('success', 'Alumno eliminado correctamente.');
    }
}
