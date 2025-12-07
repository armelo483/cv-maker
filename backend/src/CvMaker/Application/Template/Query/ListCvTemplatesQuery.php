<?php

namespace App\CvMaker\Application\Template\Query;

/**
 * Query object : intention de l’utilisateur
 * “Lister les templates disponibles et filtrer par local, category”
 *
 * Extensible : locale, catégorie, type recherché, etc.
 */
final class ListCvTemplatesQuery
{
    public function __construct(
        public readonly ?string $locale = null,
        public readonly ?string $category = null
    ) {}
}
