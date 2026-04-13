@extends('layouts.adminlte')

@section('title', 'Tickets')
@section('page_title', 'Gestión de tickets')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Listado de tickets</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Número</th>
                        <th>Cliente</th>
                        <th>Departamento</th>
                        <th>Técnico</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tickets as $ticket)
                        <tr>
                            <td>{{ $ticket['numero'] }}</td>
                            <td>{{ $ticket['cliente'] }}</td>
                            <td>{{ $ticket['departamento'] }}</td>
                            <td>{{ $ticket['tecnico'] }}</td>
                            <td>{{ $ticket['estado'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
