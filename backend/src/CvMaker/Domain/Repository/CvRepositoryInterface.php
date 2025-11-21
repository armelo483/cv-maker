<?php

declare(strict_types=1);

namespace App\CvMaker\Domain\Repository;

use App\CvMaker\Domain\Model\Cv;
use App\CvMaker\Domain\ValueObject\CvId;

interface CvRepositoryInterface
{
    public function save(Cv $cv): void;

    public function findById(CvId $id): ?Cv;

    public function delete(CvId $id): void;

    public function nextIdentity(): CvId;
}
