<?php
// src/Infrastructure/Template/InMemoryCvTemplateRepository.php
namespace App\CvMaker\Infrastructure\Template;

use App\CvMaker\Domain\Template\CvTemplate;
use App\CvMaker\Domain\Template\CvTemplateRepositoryInterface;

final class InMemoryCvTemplateRepository implements CvTemplateRepositoryInterface
{
    /** @var CvTemplate[] */
    private array $templates;

    public function __construct()
    {
        // Ici on “hardcode” nos 2 templates pour le MVP
        $this->templates = [
            new CvTemplate(
                'modern_1',
                'Moderne',
                'CV moderne deux colonnes, design épuré.',
                '/images/templates/modern_1.png'
            ),
            new CvTemplate(
                'classic_1',
                'Classique',
                'CV classique une colonne, très lisible.',
                '/images/templates/classic_1.png'
            ),
        ];
    }

    public function findAll(): array
    {
        return array_values($this->templates);
    }

    public function findByKey(string $key): ?CvTemplate
    {
        return $this->templates[$key] ?? null;
    }
}
