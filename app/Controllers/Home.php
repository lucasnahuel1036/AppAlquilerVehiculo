<?php

namespace App\Controllers;

use App\Models\AlquilerModel;
use App\Models\ClienteModel;
use App\Models\ReservaModel;
use App\Models\VehiculoModel;

class Home extends BaseController
{
    /**
     * Menu principal. Muestra un panel distinto segun el rol logueado.
     */
    public function index()
    {
        if ($this->session->get('rol') === 'admin') {
            $vehiculoModel = new VehiculoModel();
            $clienteModel  = new ClienteModel();
            $reservaModel  = new ReservaModel();
            $alquilerModel = new AlquilerModel();

            $totalVehiculos       = $vehiculoModel->where('estado', 1)->countAllResults();
            $vehiculosDisponibles = $vehiculoModel->where('estado', 1)->where('disponible', 1)->countAllResults();
            $vehiculosDeBaja      = $vehiculoModel->where('estado', 0)->countAllResults();
            $vehiculosAlquilados  = max(0, $totalVehiculos - $vehiculosDisponibles);
            $tasaOcupacion        = $totalVehiculos > 0 ? round(($vehiculosAlquilados / $totalVehiculos) * 100, 1) : 0.0;

            $totalClientes        = $clienteModel->where('estado', 1)->countAllResults();
            $reservasPorEstado    = $reservaModel->conteoPorEstado();
            $alquileresActivos    = $alquilerModel->where('devuelto', 0)->countAllResults();
            $metricas             = $alquilerModel->metricasDashboard();

            $datos = array_merge($metricas, [
                'totalVehiculos'       => $totalVehiculos,
                'vehiculosDisponibles' => $vehiculosDisponibles,
                'vehiculosAlquilados'  => $vehiculosAlquilados,
                'vehiculosDeBaja'      => $vehiculosDeBaja,
                'tasaOcupacion'        => $tasaOcupacion,
                'totalClientes'        => $totalClientes,
                'reservasPendientes'   => $reservasPorEstado['pendiente'],
                'reservasPorEstado'    => $reservasPorEstado,
                'alquileresActivos'    => $alquileresActivos,
            ]);

            return view('admin/dashboard', $datos);
        }

        $clienteId        = (int) $this->session->get('cliente_id');
        $reservasCliente  = $clienteId > 0 ? (new ReservaModel())->deCliente($clienteId) : [];
        $alquilerCliente  = $clienteId > 0 ? (new AlquilerModel())->deClienteSimple($clienteId) : [];
        $pendientesCount  = count(array_filter($reservasCliente, static fn($r) => $r['estado'] === 'pendiente'));
        $vigentesCount    = count(array_filter($alquilerCliente, static fn($a) => ! $a['devuelto']));
        $disponiblesCount = (new VehiculoModel())->where('estado', 1)->where('disponible', 1)->countAllResults();

        return view('insider/dashboard_cliente', [
            'pendientesCount'  => $pendientesCount,
            'vigentesCount'    => $vigentesCount,
            'disponiblesCount' => $disponiblesCount,
        ]);
    }
}
