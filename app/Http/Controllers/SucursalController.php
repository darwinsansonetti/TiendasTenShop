<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Helpers\GeneralHelper;

use App\DTO\SucursalDTO;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

use App\Helpers\FileHelper;

use Illuminate\Support\Facades\DB;

class SucursalController extends Controller
{
    public function seleccionar($id)
    {
        // Guardar id en sesión
        session(['sucursal_id' => $id]);

        // Obtener lista de sucursales
        $listaSucursales = Cache::remember('lista_sucursales', 3600, function() {
            return GeneralHelper::buscarSucursales(0);
        });

        // Calcular nombre
        $sucursalNombre = $id != 0 
            ? ($listaSucursales->firstWhere('ID', $id)->Nombre ?? "")
            : "Todas las sucursales";

        session(['sucursal_nombre' => $sucursalNombre]);

        // Siempre devolver JSON si la petición viene de JS
        return response()->json([
            'success' => true,
            'sucursal_id' => $id,
            'sucursal_nombre' => $sucursalNombre,
            'message' => 'Sucursal seleccionada correctamente.'
        ]);
    }

    public function mostrarListaSucursales()
    {
        session([
            'menu_active' => 'Sucursales',
            'submenu_active' => 'Listado de sucursales'
        ]);

        $sucursales = DB::connection('sqlsrv')
            ->table('Sucursales')
            ->orderBy('Nombre')
            ->get();

        return view('cpanel.sucursales.listado_sucursales', compact('sucursales'));
    }

    public function editarSucursal($id)
    {
        $sucursal = DB::connection('sqlsrv')
            ->table('Sucursales')
            ->where('ID', $id)
            ->first();

        if (!$sucursal) {
            return redirect()->route('cpanel.listado.sucursales')
                ->with('error', 'Sucursal no encontrada');
        }

        session([
            'menu_active'   => 'Sucursales',
            'submenu_active'=> 'Listado de sucursales'
        ]);

        return view('cpanel.sucursales.editar_sucursal', compact('sucursal'));
    }

    public function actualizarSucursal(Request $request, $id)
    {
        $request->validate([
            'nombre'          => 'required|string|max:200',
            'direccion'       => 'nullable|string|max:300',
            'tipo'            => 'required|integer|in:0,1,2',
            'es_activa'       => 'nullable|boolean',
            'es_seleccionado' => 'nullable|boolean',
            'serial_impresora'=> 'nullable|string|max:100',
            'numero_zeta'     => 'nullable|integer|min:0',
            'foto'            => 'nullable|image|max:2048',
        ]);

        try {
            $datos = [
                'Nombre'          => $request->input('nombre'),
                'Direccion'       => $request->input('direccion'),
                'Tipo'            => $request->input('tipo'),
                'EsActiva'        => $request->boolean('es_activa') ? 1 : 0,
                'EsSeleccionado'  => $request->boolean('es_seleccionado') ? 1 : 0,
                'SerialImpresora' => $request->input('serial_impresora'),
                'NumeroZeta'      => $request->input('numero_zeta', 0),
            ];

            // ✅ Subida de foto (misma carpeta que productos)
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');

                // Obtener foto actual para reemplazar
                $sucursalActual = DB::connection('sqlsrv')
                    ->table('Sucursales')
                    ->where('ID', $id)
                    ->first();

                $nombreArchivo = 'sucursal_' . $id . '_' . time() . '.' . $file->getClientOriginalExtension();

                // Guardar en la carpeta de productos (storage/app/public/images/items/thumbs/)
                $file->storeAs('images/items/thumbs', $nombreArchivo, 'public');

                // Borrar foto anterior (si existía y no es default)
                if (!empty($sucursalActual->UrlFoto)) {
                    $rutaAnterior = storage_path('app/public/images/items/thumbs/' . $sucursalActual->UrlFoto);
                    if (file_exists($rutaAnterior)) {
                        @unlink($rutaAnterior);
                    }
                }

                $datos['UrlFoto'] = $nombreArchivo;
            }

            DB::connection('sqlsrv')
                ->table('Sucursales')
                ->where('ID', $id)
                ->update($datos);

            return redirect()->route('cpanel.listado.sucursales')
                ->with('success', 'Sucursal actualizada correctamente');

        } catch (\Exception $e) {
            \Log::error('Error al actualizar sucursal: ' . $e->getMessage());
            return redirect()->route('cpanel.listado.sucursales')
                ->with('error', 'Error al actualizar la sucursal: ' . $e->getMessage());
        }
    }

    public function eliminarSucursal($id)
    {
        try {
            $sucursal = DB::connection('sqlsrv')
                ->table('Sucursales')
                ->where('ID', $id)
                ->first();

            if (!$sucursal) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sucursal no encontrada'
                ], 404);
            }

            DB::connection('sqlsrv')
                ->table('Sucursales')
                ->where('ID', $id)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Sucursal eliminada correctamente'
            ]);

        } catch (\Exception $e) {
            \Log::error('Error al eliminar sucursal: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la sucursal: ' . $e->getMessage()
            ], 500);
        }
    }

    public function crearSucursal()
    {
        session([
            'menu_active'   => 'Sucursales',
            'submenu_active'=> 'Listado de sucursales'
        ]);

        return view('cpanel.sucursales.crear_sucursal');
    }

    public function guardarSucursal(Request $request)
    {
        $request->validate([
            'nombre'          => 'required|string|max:200',
            'direccion'       => 'nullable|string|max:300',
            'tipo'            => 'required|integer|in:0,1,2',
            'es_activa'       => 'nullable|boolean',
            'es_seleccionado' => 'nullable|boolean',
            'serial_impresora'=> 'nullable|string|max:100',
            'numero_zeta'     => 'nullable|integer|min:0',
            'foto'            => 'nullable|image|max:2048',
        ]);

        try {
            $datos = [
                'Nombre'          => $request->input('nombre'),
                'Direccion'       => $request->input('direccion'),
                'Tipo'            => $request->input('tipo'),
                'EsActiva'        => $request->boolean('es_activa') ? 1 : 0,
                'EsSeleccionado'  => $request->boolean('es_seleccionado') ? 1 : 0,
                'SerialImpresora' => $request->input('serial_impresora'),
                'NumeroZeta'      => $request->input('numero_zeta', 0),
                'FechaCarga'      => now(),
            ];

            // ✅ Subida de foto (misma carpeta que productos)
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $nombreArchivo = 'sucursal_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('images/items/thumbs', $nombreArchivo, 'public');
                $datos['UrlFoto'] = $nombreArchivo;
            }

            DB::connection('sqlsrv')
                ->table('Sucursales')
                ->insert($datos);

            return redirect()->route('cpanel.listado.sucursales')
                ->with('success', 'Sucursal creada correctamente');

        } catch (\Exception $e) {
            \Log::error('Error al crear sucursal: ' . $e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Error al crear la sucursal: ' . $e->getMessage());
        }
    }
}