<?php

namespace App\CvMaker\Domain\Template;

interface CvTemplateRepositoryInterface
{
    /**
     * @return CvTemplate[]
     */
    public function findAll(): array;

    public function findByKey(string $key): ?CvTemplate;
}
