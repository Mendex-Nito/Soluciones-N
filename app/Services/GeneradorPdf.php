<?php

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Response;

/**
 * Convierte una vista Blade en un PDF usando la libreria dompdf (composer require dompdf/dompdf).
 * Lo usan: PDF de una cotizacion (cliente y admin) y reporte de cotizaciones (admin).
 */
class GeneradorPdf
{
    /** Devuelve el contenido (bytes) del PDF generado a partir de la vista. $orientacion: 'portrait' o 'landscape'. */
    public static function desdeVista(string $vista, array $datos = [], string $orientacion = 'portrait'): string
    {
        // Un reporte grande puede tardar y usar memoria: se amplian los limites solo para esta tarea.
        @set_time_limit(120);
        @ini_set('memory_limit', '512M');

        $opciones = new Options();
        $opciones->set('isRemoteEnabled', false);     // no descarga nada de internet
        $opciones->set('isPhpEnabled', false);        // no ejecuta PHP dentro del HTML (seguridad)
        $opciones->set('defaultFont', 'DejaVu Sans'); // trae tildes, ñ, ² y otros simbolos

        $pdf = new Dompdf($opciones);
        $pdf->loadHtml(view($vista, $datos)->render(), 'UTF-8');
        $pdf->setPaper('A4', $orientacion);
        $pdf->render();

        // "Página X de Y" al pie de cada hoja
        $lienzo = $pdf->getCanvas();
        $fuente = $pdf->getFontMetrics()->getFont('DejaVu Sans');
        $lienzo->page_text($lienzo->get_width() / 2 - 38, $lienzo->get_height() - 26, 'Página {PAGE_NUM} de {PAGE_COUNT}', $fuente, 8, [0.29, 0.33, 0.41]);

        return $pdf->output();
    }

    /** Respuesta HTTP que hace que el navegador descargue el PDF con ese nombre de archivo. */
    public static function descarga(string $contenido, string $nombreArchivo): Response
    {
        return response($contenido, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $nombreArchivo . '"',
            'Content-Length' => (string) strlen($contenido),
        ]);
    }
}
