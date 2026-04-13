<?php

namespace App\Http\Controllers;

class PanelController extends Controller
{
    public function dashboard()
    {
        $stats = [
            ['label' => 'Tickets activos', 'value' => 18, 'icon' => 'fas fa-ticket-alt', 'color' => 'primary'],
            ['label' => 'Usuarios', 'value' => 12, 'icon' => 'fas fa-users', 'color' => 'success'],
            ['label' => 'Reportes', 'value' => 5, 'icon' => 'fas fa-chart-bar', 'color' => 'warning'],
            ['label' => 'Pendientes', 'value' => 3, 'icon' => 'fas fa-clock', 'color' => 'danger'],
        ];

        $recentTickets = [
            ['numero' => 'TKT-2024-0001', 'cliente' => 'Pedro Sanchez', 'estado' => 'En curso', 'urgencia' => 'Crítica'],
            ['numero' => 'TKT-2024-0002', 'cliente' => 'Laura Gonzalez', 'estado' => 'Pendiente', 'urgencia' => 'Media'],
            ['numero' => 'TKT-2024-0003', 'cliente' => 'Maria Garcia', 'estado' => 'Finalizada', 'urgencia' => 'Alta'],
        ];

        return view('dashboard', compact('stats', 'recentTickets'));
    }

    public function tickets()
    {
        $tickets = [
            ['numero' => 'TKT-2024-0001', 'cliente' => 'Pedro Sanchez', 'departamento' => 'Finanzas', 'estado' => 'En curso', 'tecnico' => 'Luis Torres'],
            ['numero' => 'TKT-2024-0002', 'cliente' => 'Laura Gonzalez', 'departamento' => 'Ventas', 'estado' => 'Pendiente', 'tecnico' => 'Sin asignar'],
            ['numero' => 'TKT-2024-0003', 'cliente' => 'Maria Garcia', 'departamento' => 'RH', 'estado' => 'Finalizada', 'tecnico' => 'Ana Ramirez'],
        ];

        return view('tickets.index', compact('tickets'));
    }

    public function usuarios()
    {
        $usuarios = [
            ['nombre' => 'Administrador', 'email' => 'admin@tickets.com', 'rol' => 'admin'],
            ['nombre' => 'Gerente General', 'email' => 'gerente@tickets.com', 'rol' => 'gerente'],
            ['nombre' => 'Juan Perez', 'email' => 'usuario@tickets.com', 'rol' => 'usuario'],
        ];

        return view('usuarios.index', compact('usuarios'));
    }

    public function reportes()
    {
        $reportes = [
            ['titulo' => 'Tickets por categoría', 'valor' => 'Software 45%', 'color' => 'info'],
            ['titulo' => 'Tickets por urgencia', 'valor' => 'Crítica 20%', 'color' => 'danger'],
            ['titulo' => 'Tiempo promedio', 'valor' => '4.2 horas', 'color' => 'success'],
        ];

        return view('reportes.index', compact('reportes'));
    }
}
