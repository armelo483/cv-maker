<?php
// DTO d’affichage
namespace App\CvMaker\Application\Template\DTO;

final class CvTemplateView
{
    public function __construct(
        public string $key,
        public string $name,
        public string $description,
        public string $thumbnailUrl
    ) {}
}
