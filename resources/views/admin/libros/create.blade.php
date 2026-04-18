@extends('adminlte::page')

@section('content_header')
    <h1><b>Creacion de un nuevo libro</b></h1>
    <hr>
@stop

@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-danger">
                <div class="card-header bg-danger">
                    <h3 class="card-title">Llene los datos del formulario</h3>
                </div>

                <div class="card-body">
                    <form action="{{ url('/admin/libros/create') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            {{-- FOTO --}}
                            <div class="col-md-4 text-center">
                                <div class="form-group">
                                    <label for="">Foto Portada</label><b> (*)</b>

                                    <div class="input-group mb-3">
                                        <input type="file"
                                               class="form-control"
                                               name="fotoPortada"
                                               id="fotoPortada"
                                               accept="image/*"
                                               required
                                               onchange="mostrarImagen(event)">
                                    </div>

                                    <div style="width:100%; text-align:center; margin-top:10px;">
                                        <img id="preview-imagen"
                                             src=""
                                             alt=""
                                             width="220"
                                             height="260"
                                             style="display:none; object-fit:cover; border:1px solid #ccc; border-radius:8px; margin:auto;">
                                    </div>

                                    @error('fotoPortada')
                                        <small style="color:red">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- DATOS --}}
                            <div class="col-md-8">
                                <div class="row">
                                    {{-- TITULO --}}
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Titulo</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-book"></i></span>
                                                </div>
                                                <input type="text"
                                                       class="form-control"
                                                       name="titulo"
                                                       value="{{ old('titulo') }}"
                                                       placeholder="Escriba el titulo del libro"
                                                       required>
                                            </div>
                                            @error('titulo')
                                                <small style="color:red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- GENERO --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Genero Literario</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-list"></i></span>
                                                </div>
                                                <select name="generoLiterario" class="form-control" required>
                                                    <option value="">Seleccione un genero</option>
                                                    <option value="Novela" {{ old('generoLiterario') == 'Novela' ? 'selected' : '' }}>Novela</option>
                                                    <option value="Ciencia Ficcion" {{ old('generoLiterario') == 'Ciencia Ficcion' ? 'selected' : '' }}>Ciencia Ficcion</option>
                                                    <option value="Terror" {{ old('generoLiterario') == 'Terror' ? 'selected' : '' }}>Terror</option>
                                                    <option value="Romance" {{ old('generoLiterario') == 'Romance' ? 'selected' : '' }}>Romance</option>
                                                    <option value="Fantasia" {{ old('generoLiterario') == 'Fantasia' ? 'selected' : '' }}>Fantasia</option>
                                                    <option value="Aventura" {{ old('generoLiterario') == 'Aventura' ? 'selected' : '' }}>Aventura</option>
                                                    <option value="Historico" {{ old('generoLiterario') == 'Historico' ? 'selected' : '' }}>Historico</option>
                                                </select>
                                            </div>
                                            @error('generoLiterario')
                                                <small style="color:red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- AUTOR --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Autor</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user-edit"></i></span>
                                                </div>
                                                <input type="text"
                                                       class="form-control"
                                                       name="autor"
                                                       value="{{ old('autor') }}"
                                                       placeholder="Escriba el autor"
                                                       required>
                                            </div>
                                            @error('autor')
                                                <small style="color:red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- EDITORIAL --}}
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Editorial</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-building"></i></span>
                                                </div>
                                                <input type="text"
                                                       class="form-control"
                                                       name="editorial"
                                                       value="{{ old('editorial') }}"
                                                       placeholder="Escriba la editorial"
                                                       required>
                                            </div>
                                            @error('editorial')
                                                <small style="color:red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-12">
                                <a href="{{ url('/admin/libros') }}" class="btn btn-default">
                                    <i class="fas fa-arrow-left"></i> Cancelar
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Guardar
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

@stop

@section('js')
<script>
    function mostrarImagen(event) {
        let archivo = event.target.files[0];
        let preview = document.getElementById('preview-imagen');

        if (archivo) {
            let reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(archivo);
        }
    }
</script>
@stop