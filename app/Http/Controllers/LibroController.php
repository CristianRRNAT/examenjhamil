<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index()
    {
        $libros = Libro::all();
        return view('admin.libros.index', compact('libros'));
    }

    public function create()
    {
        return view('admin.libros.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'generoLiterario' => 'required|max:255',
            'autor' => 'required|max:255',
            'editorial' => 'required|max:255',
            'fotoPortada' => 'required|image|mimes:jpeg,png,jpg',
        ]);

        $libro = new Libro();
        $libro->titulo = $request->titulo;
        $libro->generoLiterario = $request->generoLiterario;
        $libro->autor = $request->autor;
        $libro->editorial = $request->editorial;

        if ($request->hasFile('fotoPortada')) {
            $imagen = $request->file('fotoPortada');
            $nombreArchivo = time() . '_' . $imagen->getClientOriginalName();
            $rutaDestino = public_path('uploads/libros');
            $imagen->move($rutaDestino, $nombreArchivo);
            $libro->fotoPortada = 'uploads/libros/' . $nombreArchivo;
        }

        $libro->save();

        return redirect()->route('admin.libros.index')
            ->with('mensaje', 'Libro registrado correctamente.')
            ->with('icono', 'success');
    }

    public function edit($id)
    {
        $libro = Libro::find($id);
        return view('admin.libros.edit', compact('libro'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'generoLiterario' => 'required|max:255',
            'autor' => 'required|max:255',
            'editorial' => 'required|max:255',
            'fotoPortada' => 'nullable|image|mimes:jpeg,png,jpg',
        ]);

        $libro = Libro::find($id);
        $libro->titulo = $request->titulo;
        $libro->generoLiterario = $request->generoLiterario;
        $libro->autor = $request->autor;
        $libro->editorial = $request->editorial;

        if ($request->hasFile('fotoPortada')) {
            if ($libro->fotoPortada && file_exists(public_path($libro->fotoPortada))) {
                unlink(public_path($libro->fotoPortada));
            }

            $imagen = $request->file('fotoPortada');
            $nombreArchivo = time() . '_' . $imagen->getClientOriginalName();
            $rutaDestino = public_path('uploads/libros');
            $imagen->move($rutaDestino, $nombreArchivo);
            $libro->fotoPortada = 'uploads/libros/' . $nombreArchivo;
        }

        $libro->save();

        return redirect()->route('admin.libros.index')
            ->with('mensaje', 'Libro actualizado correctamente.')
            ->with('icono', 'success');
    }

    public function destroy($id)
    {
        $libro = Libro::find($id);

        if ($libro->fotoPortada && file_exists(public_path($libro->fotoPortada))) {
            unlink(public_path($libro->fotoPortada));
        }

        $libro->delete();

        return redirect()->route('admin.libros.index')
            ->with('mensaje', 'Libro eliminado correctamente.')
            ->with('icono', 'success');
    }
}