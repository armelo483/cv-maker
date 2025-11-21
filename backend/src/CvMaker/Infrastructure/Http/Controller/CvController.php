<?php

declare(strict_types=1);

namespace App\CvMaker\Infrastructure\Http\Controller;

use App\CvMaker\Application\Command\CreateCv\CreateCvCommand;
use App\CvMaker\Application\Command\CreateCv\CreateCvHandler;
use App\CvMaker\Application\Query\GetCv\GetCvQuery;
use App\CvMaker\Application\Query\GetCv\GetCvHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/cvs', name: 'api_cv_')]
final class CvController extends AbstractController
{
    public function __construct(
        private readonly CreateCvHandler $createCvHandler,
        private readonly GetCvHandler $getCvHandler
    ) {
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $command = new CreateCvCommand(
            templateId: $data['templateId'] ?? 'default-template',
            personalInfo: $data['personalInfo'] ?? null
        );

        try {
            $cvId = ($this->createCvHandler)($command);

            return new JsonResponse([
                'id' => $cvId,
                'message' => 'CV created successfully'
            ], Response::HTTP_CREATED);
        } catch (\InvalidArgumentException $e) {
            return new JsonResponse([
                'error' => $e->getMessage()
            ], Response::HTTP_BAD_REQUEST);
        }
    }

    #[Route('/{id}', name: 'get', methods: ['GET'])]
    public function get(string $id): JsonResponse
    {
        $query = new GetCvQuery($id);

        try {
            $cv = ($this->getCvHandler)($query);

            if ($cv === null) {
                return new JsonResponse([
                    'error' => 'CV not found'
                ], Response::HTTP_NOT_FOUND);
            }

            return new JsonResponse($cv);
        } catch (\Exception $e) {
            return new JsonResponse([
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
