<?php

namespace App\Models;

use CodeIgniter\Model;

class AlquilerModel extends Model
{
    protected $table            = 'alquileres';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'reserva_id',
        'cliente_id',
        'vehiculo_id',
        'fecha_desde',
        'fecha_hasta',
        'devuelto',
        'fecha_devolucion',
    ];

    protected $camposJoin = 'alquileres.*,
        vehiculos.marca, vehiculos.modelo, vehiculos.anio, vehiculos.precio_dia,
        clientes.nombre, clientes.apellido, clientes.telefono,
        usuarios.email';

    /**
     * Listado de vehiculos actualmente alquilados (no devueltos) con los
     * datos del cliente que los alquilo. Punto 2.3 del practico.
     */
    public function actuales(): array
    {
        return $this->select($this->camposJoin)
            ->join('vehiculos', 'vehiculos.id = alquileres.vehiculo_id')
            ->join('clientes', 'clientes.id = alquileres.cliente_id')
            ->join('usuarios', 'usuarios.id = clientes.usuario_id')
            ->where('alquileres.devuelto', 0)
            ->orderBy('alquileres.fecha_desde', 'DESC')
            ->findAll();
    }

    /**
     * Historial completo de alquileres (vigentes y devueltos).
     */
    public function historial(): array
    {
        return $this->select($this->camposJoin)
            ->join('vehiculos', 'vehiculos.id = alquileres.vehiculo_id')
            ->join('clientes', 'clientes.id = alquileres.cliente_id')
            ->join('usuarios', 'usuarios.id = clientes.usuario_id')
            ->orderBy('alquileres.fecha_desde', 'DESC')
            ->findAll();
    }

    /**
     * Dado un vehiculo, todos los clientes que lo han alquilado. Punto 2.1.
     */
    public function porVehiculo(int $vehiculoId): array
    {
        return $this->select($this->camposJoin)
            ->join('vehiculos', 'vehiculos.id = alquileres.vehiculo_id')
            ->join('clientes', 'clientes.id = alquileres.cliente_id')
            ->join('usuarios', 'usuarios.id = clientes.usuario_id')
            ->where('alquileres.vehiculo_id', $vehiculoId)
            ->orderBy('alquileres.fecha_desde', 'DESC')
            ->findAll();
    }

    /**
     * Dado un cliente, todos los vehiculos que ha alquilado. Punto 2.2.
     */
    public function porCliente(int $clienteId): array
    {
        return $this->select($this->camposJoin)
            ->join('vehiculos', 'vehiculos.id = alquileres.vehiculo_id')
            ->join('clientes', 'clientes.id = alquileres.cliente_id')
            ->join('usuarios', 'usuarios.id = clientes.usuario_id')
            ->where('alquileres.cliente_id', $clienteId)
            ->orderBy('alquileres.fecha_desde', 'DESC')
            ->findAll();
    }

    public function deClienteSimple(int $clienteId): array
    {
        return $this->select($this->camposJoin)
            ->join('vehiculos', 'vehiculos.id = alquileres.vehiculo_id')
            ->join('clientes', 'clientes.id = alquileres.cliente_id')
            ->join('usuarios', 'usuarios.id = clientes.usuario_id')
            ->where('alquileres.cliente_id', $clienteId)
            ->orderBy('alquileres.fecha_desde', 'DESC')
            ->findAll();
    }

    public function tieneActivoPorVehiculo(int $vehiculoId): bool
    {
        return $this->where('vehiculo_id', $vehiculoId)
            ->where('devuelto', 0)
            ->countAllResults() > 0;
    }

    public function tieneActivoPorCliente(int $clienteId): bool
    {
        return $this->where('cliente_id', $clienteId)
            ->where('devuelto', 0)
            ->countAllResults() > 0;
    }

    /**
     * Métricas agregadas para el dashboard de administración.
     */
    public function metricasDashboard(): array
    {
        $db  = $this->db;
        $hoy = date('Y-m-d');

        $ingresosRow = $db->table('alquileres a')
            ->select('
                COALESCE(SUM(GREATEST(DATEDIFF(a.fecha_hasta, a.fecha_desde), 1) * v.precio_dia), 0) AS ingresos_totales,
                COALESCE(SUM(CASE WHEN a.devuelto = 0 THEN GREATEST(DATEDIFF(a.fecha_hasta, a.fecha_desde), 1) * v.precio_dia ELSE 0 END), 0) AS ingresos_activos,
                SUM(CASE WHEN a.devuelto = 0 AND a.fecha_hasta < ' . $db->escape($hoy) . ' THEN 1 ELSE 0 END) AS alquileres_vencidos,
                COUNT(a.id) AS total_alquileres
            ', false)
            ->join('vehiculos v', 'v.id = a.vehiculo_id')
            ->get()
            ->getRowArray();

        $topVehiculos = $db->table('alquileres a')
            ->select('v.id, v.marca, v.modelo, v.anio, COUNT(a.id) AS cantidad, COALESCE(SUM(GREATEST(DATEDIFF(a.fecha_hasta, a.fecha_desde), 1) * v.precio_dia), 0) AS ingresos', false)
            ->join('vehiculos v', 'v.id = a.vehiculo_id')
            ->groupBy('v.id, v.marca, v.modelo, v.anio')
            ->orderBy('cantidad', 'DESC')
            ->orderBy('ingresos', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        $topClientes = $db->table('alquileres a')
            ->select('c.id, c.nombre, c.apellido, COUNT(a.id) AS cantidad, COALESCE(SUM(GREATEST(DATEDIFF(a.fecha_hasta, a.fecha_desde), 1) * v.precio_dia), 0) AS gasto_total', false)
            ->join('clientes c', 'c.id = a.cliente_id')
            ->join('vehiculos v', 'v.id = a.vehiculo_id')
            ->groupBy('c.id, c.nombre, c.apellido')
            ->orderBy('cantidad', 'DESC')
            ->orderBy('gasto_total', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        $proximasDevoluciones = $db->table('alquileres a')
            ->select('a.id, a.fecha_desde, a.fecha_hasta, v.marca, v.modelo, c.nombre, c.apellido')
            ->join('vehiculos v', 'v.id = a.vehiculo_id')
            ->join('clientes c', 'c.id = a.cliente_id')
            ->where('a.devuelto', 0)
            ->orderBy('a.fecha_hasta', 'ASC')
            ->limit(5)
            ->get()
            ->getResultArray();

        return [
            'ingresosTotales'      => (float) ($ingresosRow['ingresos_totales'] ?? 0),
            'ingresosActivos'      => (float) ($ingresosRow['ingresos_activos'] ?? 0),
            'alquileresVencidos'   => (int) ($ingresosRow['alquileres_vencidos'] ?? 0),
            'totalAlquileres'      => (int) ($ingresosRow['total_alquileres'] ?? 0),
            'topVehiculos'         => $topVehiculos,
            'topClientes'          => $topClientes,
            'proximasDevoluciones' => $proximasDevoluciones,
        ];
    }
}
