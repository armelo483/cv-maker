<?php

declare(strict_types=1);

namespace App\CvMaker\Application\Command\CreateCv;

final readonly class CreateCvCommand
{
    public function __construct(
        public string $templateId,
        public ?array $personalInfo = null
    ) {
    }
}
