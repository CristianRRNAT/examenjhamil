@extends('adminlte::page')

@section('content_header')
    <h1><b>Listado de Libros</b></h1>
    <hr>
@stop

@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-danger">
                <div class="card-header ">
                    <h3 class="card-title">Libros registrados en el sistema</h3>

                    <div class="card-tools">
                        <a href="{{ url('/admin/libros/create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Nuevo Libro
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <table id="example1" class="table table-bordered table-striped table-hover table-sm">
                        <thead style="background-color: blue;">
                            <tr>
                                <th style="text-align: center">Nro</th>
                                <th style="text-align: center">Portada</th>
                                <th style="text-align: center">Titulo</th>
                                <th style="text-align: center">Genero Literario</th>
                                <th style="text-align: center">Autor</th>
                                <th style="text-align: center">Editorial</th>
                                <th style="text-align: center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $contador = 1;
                            @endphp

                            @foreach ($libros as $libro)
                                <tr>
                                    <td style="text-align: center; vertical-align: middle;">
                                        {{ $contador++ }}
                                    </td>

                                    <td style="text-align: center; vertical-align: middle;">
                                        <div style="display: flex; justify-content: center; align-items: center; height: 100%;">
                                            @if($libro->fotoPortada)
                                                <img src="{{ asset($libro->fotoPortada) }}"
                                                     alt="portada"
                                                     width="70"
                                                     height="90"
                                                     style="object-fit: cover; border-radius: 8px; border: 1px solid #ccc;">
                                            @else
                                                <span class="badge badge-secondary">Sin imagen</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td style="vertical-align: middle;">{{ $libro->titulo }}</td>
                                    <td style="vertical-align: middle;">{{ $libro->generoLiterario }}</td>
                                    <td style="vertical-align: middle;">{{ $libro->autor }}</td>
                                    <td style="vertical-align: middle;">{{ $libro->editorial }}</td>

                                    <td style="text-align: center; vertical-align: middle;">
                                        <a href="{{ url('/admin/libros/'.$libro->id.'/edit') }}"
                                           class="btn btn-success btn-sm"
                                           style="margin-right: 8px;">
                                            <i class="fas fa-pencil-alt"></i> Editar
                                        </a>

                                        <form action="{{ url('/admin/libros/'.$libro->id) }}"
                                              method="POST"
                                              style="display:inline-block;"
                                              onsubmit="return confirm('¿Desea eliminar este registro?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i> Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

@stop

@section('css')
@stop

@section('js')
<script>
    $(function () {
        $("#example1").DataTable({
            "pageLength": 5,
            "language": {
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                "infoEmpty": "Mostrando 0 a 0 de 0 registros",
                "infoFiltered": "(Filtrado de _MAX_ total registros)",
                "lengthMenu": "Mostrar _MENU_ registros",
                "loadingRecords": "Cargando...",
                "processing": "Procesando...",
                "search": "Buscador:",
                "zeroRecords": "Sin resultados encontrados",
                "paginate": {
                    "first": "Primero",
                    "last": "Último",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
        });
    });
</script>
@stop