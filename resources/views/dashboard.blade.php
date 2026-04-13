@extends('layouts.adminlte')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard general')

@section('content')
    <div class="row">
        @foreach ($stats as $stat)
            <div class="col-lg-3 col-6">
                <div class="small-box bg-{{ $stat['color'] }}">
                    <div class="inner">
                        <h3>{{ $stat['value'] }}</h3>
                        <p>{{ $stat['label'] }}</p>
                    </div>
                    <div class="icon">
                        <i class="{{ $stat['icon'] }}"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Tickets recientes</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Número</th>
                                <th>Cliente</th>
                                <th>Urgencia</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentTickets as $ticket)
                                <tr>
                                    <td>{{ $ticket['numero'] }}</td>
                                    <td>{{ $ticket['cliente'] }}</td>
                                    <td>{{ $ticket['urgencia'] }}</td>
                                    <td>{{ $ticket['estado'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card card-primary card-outline">
                <div class="card-body">
                    <h5 class="font-weight-bold">Contenido de la Actividad 11</h5>
                    <p class="mb-2">Este panel organiza los módulos del sistema de tickets dentro de AdminLTE:</p>
                    <ul class="mb-0 pl-3">
                        <li>Gestión de tickets.</li>
                        <li>Administración de usuarios.</li>
                        <li>Reportes resumidos.</li>
                        <li>Footer con información del proyecto.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
