<?php

declare(strict_types=1);

namespace App\CvMaker\Application\Command\CreateCv;

use App\CvMaker\Domain\Model\Cv;
use App\CvMaker\Domain\Model\Section\PersonalInfo;
use App\CvMaker\Domain\Repository\CvRepositoryInterface;
use App\CvMaker\Domain\ValueObject\TemplateId;

final readonly class CreateCvHandler
{
    public function __construct(
        private CvRepositoryInterface $cvRepository
    )
    {
    }

    public function __invoke(CreateCvCommand $command): string
    {

    }
}
