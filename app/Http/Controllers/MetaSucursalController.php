<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MetaSucursalController extends Controller
{
    /**
     * Mostrar la vista de configuración de metas.
     * Por defecto carga el año actual.
     */
    public function index(Request $request)
    {
        session([
            'menu_active'   => 'Sucursales',
            'submenu_active'=> 'Metas de Ventas'
        ]);

        $anio = (int) $request->input('anio', now()->year);

        // Solo sucursales tipo 1 (Tienda/Sucursal) y activas
        $sucursales = DB::connection('sqlsrv')
            ->table('Sucursales')
            ->where('Tipo', 1)
            ->where('EsActiva', 1)
            ->orderBy('Nombre')
            ->get();

        // ✅ Listado plano de metas activas con nombre de sucursal
        $metasListado = DB::connection('sqlsrv')
            ->table('MetasSucursales as m')
            ->join('Sucursales as s', 'm.SucursalId', '=', 's.ID')
            ->where('m.Activo', 1)
            ->select(
                'm.MetaId',
                'm.SucursalId',
                's.Nombre as SucursalNombre',
                'm.Anio',
                'm.Mes',
                'm.MontoMeta'
            )
            ->orderByDesc('m.Anio')
            ->orderByDesc('m.Mes')
            ->orderBy('s.Nombre')
            ->get();

        return view('cpanel.metas.sucursales', compact('sucursales', 'metasListado', 'anio'));
    }

    /**
     * Guardar (crear o actualizar) una meta mensual.
     * Espera: sucursal_id, anio, mes, monto
     */
    public function guardar(Request $request)
    {
        $request->validate([
            'sucursal_id' => 'required|integer',
            'anio'        => 'required|integer|min:2000|max:2100',
            'mes'         => 'required|integer|min:1|max:12',
            'monto'       => 'required|numeric|min:0',
        ]);

        try {
            DB::connection('sqlsrv')
                ->table('MetasSucursales')
                ->updateOrInsert(
                    [
                        'SucursalId' => $request->input('sucursal_id'),
                        'Anio'       => $request->input('anio'),
                        'Mes'        => $request->input('mes'),
                    ],
                    [
                        'MontoMeta'          => $request->input('monto'),
                        'Activo'             => 1,
                        'FechaActualizacion' => now(),
                    ]
                );

            return response()->json([
                'success' => true,
                'message' => 'Meta guardada correctamente'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error al guardar meta: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar la meta: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar (desactivar) una meta.
     */
    public function eliminar($id)
    {
        try {
            DB::connection('sqlsrv')
                ->table('MetasSucursales')
                ->where('MetaId', $id)
                ->update([
                    'Activo'             => 0,
                    'FechaActualizacion' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Meta eliminada correctamente'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error al eliminar meta: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la meta: ' . $e->getMessage()
            ], 500);
        }
    }

    public function cumplimiento(Request $request)
    {
        session([
            'menu_active'   => 'Sucursales',
            'submenu_active'=> 'Cumplimiento de Metas'
        ]);

        $anio = (int) $request->input('anio', now()->year);
        $mes  = (int) $request->input('mes', now()->month);

        // 1. Metas activas del período + nombre sucursal
        $metas = DB::connection('sqlsrv')
            ->table('MetasSucursales as m')
            ->join('Sucursales as s', 'm.SucursalId', '=', 's.ID')
            ->where('m.Activo', 1)
            ->where('m.Anio', $anio)
            ->where('m.Mes', $mes)
            ->where('s.Tipo', 1)
            ->select(
                'm.MetaId',
                'm.SucursalId',
                's.Nombre as SucursalNombre',
                'm.MontoMeta'
            )
            ->orderBy('s.Nombre')
            ->get();

        // 2. Ventas del período agrupadas por sucursal
        $ventasRaw = DB::connection('sqlsrv')
            ->table('VentaDiariaTotalizada')
            ->whereYear('Fecha', $anio)
            ->whereMonth('Fecha', $mes)
            ->select(
                'SucursalId',
                DB::raw('SUM(TotalDivisa) as VentaTotal')
            )
            ->groupBy('SucursalId')
            ->pluck('VentaTotal', 'SucursalId');

        // 3. Cruzar metas con ventas
        $resultado = [];
        $totales = [
            'meta'      => 0,
            'venta'     => 0,
            'diferencia'=> 0,
        ];

        foreach ($metas as $meta) {
            $venta = (float) ($ventasRaw[$meta->SucursalId] ?? 0);
            $metaMonto = (float) $meta->MontoMeta;
            $diferencia = $venta - $metaMonto;
            $porcentaje = $metaMonto > 0 ? ($venta / $metaMonto) * 100 : 0;

            $resultado[] = (object) [
                'MetaId'        => $meta->MetaId,
                'SucursalId'    => $meta->SucursalId,
                'SucursalNombre'=> $meta->SucursalNombre,
                'MontoMeta'     => $metaMonto,
                'VentaTotal'    => $venta,
                'Diferencia'    => $diferencia,
                'Porcentaje'    => $porcentaje,
            ];

            $totales['meta']       += $metaMonto;
            $totales['venta']      += $venta;
            $totales['diferencia'] += $diferencia;
        }

        $porcentajeGlobal = $totales['meta'] > 0
            ? ($totales['venta'] / $totales['meta']) * 100
            : 0;

        return view('cpanel.metas.cumplimiento', compact(
            'resultado',
            'totales',
            'porcentajeGlobal',
            'anio',
            'mes'
        ));
    }
}