@extends('layouts.adminlte')

@section('title', 'Reportes')
@section('page_title', 'Reportes y métricas')

@section('content')
    <div class="row">
        @foreach ($reportes as $reporte)
            <div class="col-md-4">
                <div class="card card-outline card-{{ $reporte['color'] }}">
                    <div class="card-header">
                        <h3 class="card-title">{{ $reporte['titulo'] }}</h3>
                    </div>
                    <div class="card-body">
                        <h4 class="font-weight-bold mb-0">{{ $reporte['valor'] }}</h4>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
