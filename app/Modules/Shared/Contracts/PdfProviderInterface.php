<?php

namespace App\Modules\Shared\Contracts;

use Symfony\Component\HttpFoundation\Response;

interface PdfProviderInterface
{
    /**
     * Génère un « document » PDF à partir d’une vue Blade.
     *
     * @return mixed
     */
    public function generateFromView(
        string $view,
        array $data = [],
        string $format = 'letter',
        string $orientation = 'portrait'
    );

    /**
     * Sauvegarde le document PDF généré sur le disque.
     */
    public function save(mixed $pdfDocument, string $path): void;

    /**
     * Renvoie le PDF en téléchargement HTTP.
     */
    public function download(mixed $pdfDocument, string $fileName): Response;

    /**
     * Affiche le PDF inline dans le navigateur.
     */
    public function stream(mixed $pdfDocument, string $fileName): Response;
}
