<?php

namespace App\CvMaker\UI\Http\Controller;

use App\CvMaker\Application\Template\DTO\CvTemplateView;
use App\CvMaker\Application\Template\Query\ListCvTemplatesHandler;
use App\CvMaker\Application\Template\Query\ListCvTemplatesQuery;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

final class TemplateController
{
    #[Route('/api/templates', name: 'api_templates_list', methods: ['GET'])]
    public function list(ListCvTemplatesHandler $handler): JsonResponse
    {
        $views = $handler(new ListCvTemplatesQuery());

        $data = array_map(static fn (CvTemplateView $view) => [
            'key'          => $view->key,
            'name'         => $view->name,
            'description'  => $view->description,
            'thumbnailUrl' => $view->thumbnailUrl,
        ], $views);
       // dd($data);

        return new JsonResponse($data);
    }
}
