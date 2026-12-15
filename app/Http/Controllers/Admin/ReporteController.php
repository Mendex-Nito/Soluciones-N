<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cotizacion;
use App\Services\GeneradorPdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Reporte de cotizaciones: tabla filtrable en pantalla y el mismo reporte en PDF. */
class ReporteController extends Controller
{
    /** Cuantas cotizaciones como maximo entran en el PDF (un PDF enorme tarda y gasta memoria). */
    public const MAX_FILAS_PDF = 500;

    // GET /admin/reportes
    public function index(Request $request)
    {
        $filtros = $this->filtros($request);
        $filtradas = Cotizacion::filtrar($filtros['q'], $filtros['estado'], $filtros['desde'], $filtros['hasta']);

        $cotizaciones = (clone $filtradas)
            ->with('usuario', 'detalles.servicio')
            ->orderByDesc('id_cotizacion')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reportes.index', [
            'cotizaciones' => $cotizaciones,
            'filtros' => $filtros,
            'totales' => $this->totales($filtradas),
            'maxPdf' => self::MAX_FILAS_PDF,
        ]);
    }

    // GET /admin/reportes/pdf  (mismos filtros que la pantalla)
    public function pdf(Request $request)
    {
        $filtros = $this->filtros($request);
        $filtradas = Cotizacion::filtrar($filtros['q'], $filtros['estado'], $filtros['desde'], $filtros['hasta']);
        $totales = $this->totales($filtradas);

        $cotizaciones = (clone $filtradas)
            ->with('usuario', 'detalles.servicio')
            ->orderByDesc('id_cotizacion')
            ->limit(self::MAX_FILAS_PDF)
            ->get();

        $contenido = GeneradorPdf::desdeVista('pdf.reporte', [
            'cotizaciones' => $cotizaciones,
            'filtros' => $filtros,
            'totales' => $totales,
            'maxPdf' => self::MAX_FILAS_PDF,
        ], 'landscape');

        return GeneradorPdf::descarga($contenido, 'reporte-cotizaciones-' . now()->format('Y-m-d') . '.pdf');
    }

    /** Lee y valida los filtros de la URL. Devuelve texto vacio cuando un filtro no se uso. */
    private function filtros(Request $request): array
    {
        $datos = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'estado' => ['nullable', Rule::in(array_keys(Cotizacion::ESTADOS))],
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ], [
            'q.max' => 'La búsqueda no puede pasar de 100 caracteres.',
            'estado.in' => 'El estado elegido no es válido.',
            'desde.date' => 'La fecha "desde" no es válida.',
            'hasta.date' => 'La fecha "hasta" no es válida.',
            'hasta.after_or_equal' => 'La fecha "hasta" no puede ser anterior a la fecha "desde".',
        ]);

        return [
            'q' => trim((string) ($datos['q'] ?? '')),
            'estado' => (string) ($datos['estado'] ?? ''),
            'desde' => (string) ($datos['desde'] ?? ''),
            'hasta' => (string) ($datos['hasta'] ?? ''),
        ];
    }

    /** Totales de lo filtrado: cantidad, suma, personas distintas y el desglose por estado. */
    private function totales(Builder $filtradas): array
    {
        $porEstado = (clone $filtradas)
            ->selectRaw('estado, COUNT(*) as cantidad, SUM(total_estimado) as total')
            ->groupBy('estado')
            ->get()
            ->keyBy('estado');

        return [
            'cantidad' => (int) $porEstado->sum('cantidad'),
            'total' => (float) $porEstado->sum('total'),
            'cotizantes' => (clone $filtradas)->distinct()->count('id_u'),
            'porEstado' => $porEstado,
        ];
    }
}
