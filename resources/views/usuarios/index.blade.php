@extends('layouts.adminlte')

@section('title', 'Usuarios')
@section('page_title', 'Administración de usuarios')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Usuarios con rol asignado</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario['nombre'] }}</td>
                            <td>{{ $usuario['email'] }}</td>
                            <td><span class="badge badge-secondary">{{ $usuario['rol'] }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
