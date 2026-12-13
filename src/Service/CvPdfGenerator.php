<?php

namespace App\Service;

use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Transforme le HTML du CV en PDF (dompdf). Appele a chaque telechargement :
 * le PDF est donc toujours a jour (durees, traductions...).
 */
final class CvPdfGenerator
{
    public function generer(string $html): string
    {
        $options = new Options();
        // DejaVu Sans gere les accents (é, è, à...) contrairement aux polices PDF de base
        $options->setDefaultFont('DejaVu Sans');
        // on n'autorise pas dompdf a telecharger des fichiers distants
        $options->setIsRemoteEnabled(false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4');
        $dompdf->render();

        return (string) $dompdf->output();
    }
}
