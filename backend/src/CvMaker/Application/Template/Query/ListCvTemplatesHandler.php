<?php

namespace App\CvMaker\Application\Template\Query;

use App\CvMaker\Application\Template\DTO\CvTemplateView;
use App\CvMaker\Domain\Template\CvTemplateRepositoryInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final class ListCvTemplatesHandler
{
    public function __construct(
        private readonly CvTemplateRepositoryInterface $repository,
        private readonly UrlGeneratorInterface         $urlGenerator
    ) {}

    /**
     * @return CvTemplateView[]
     */
    public function __invoke(ListCvTemplatesQuery $query): array
    {
        $templates = $this->repository->findAll();

        $views = [];
        foreach ($templates as $template) {
            // On transforme le chemin relatif en URL absolue
            $thumbnailUrl = "";
            /*$thumbnailUrl = $this->urlGenerator->generate(
                'app_template_thumbnail', // route simple vers fichier statique, ou usage direct de path
                ['path' => ltrim($template->thumbnailPath(), '/')],
                UrlGeneratorInterface::ABSOLUTE_URL
            );*/

            $views[] = new CvTemplateView(
                $template->key(),
                $template->name(),
                $template->description(),
                $thumbnailUrl
            );
        }

        return $views;
    }
}
