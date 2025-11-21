<?php

declare(strict_types=1);

namespace App\CvMaker\Domain\Model;

use App\CvMaker\Domain\ValueObject\CvId;
use App\CvMaker\Domain\ValueObject\TemplateId;
use App\CvMaker\Domain\Model\Section\PersonalInfo;
use DateTimeImmutable;

final class Cv
{
    private array $sections = [];
    private DateTimeImmutable $createdAt;
    private DateTimeImmutable $updatedAt;

    private function __construct(
        private CvId $id,
        private TemplateId $templateId,
        private ?PersonalInfo $personalInfo = null
    ) {
        $this->createdAt = new DateTimeImmutable();
        $this->updatedAt = new DateTimeImmutable();
    }

    public static function create(CvId $id, TemplateId $templateId): self
    {
        return new self($id, $templateId);
    }

    public static function reconstitute(
        CvId $id,
        TemplateId $templateId,
        ?PersonalInfo $personalInfo,
        array $sections,
        DateTimeImmutable $createdAt,
        DateTimeImmutable $updatedAt
    ): self {
        $cv = new self($id, $templateId, $personalInfo);
        $cv->sections = $sections;
        $cv->createdAt = $createdAt;
        $cv->updatedAt = $updatedAt;

        return $cv;
    }

    public function updatePersonalInfo(PersonalInfo $personalInfo): void
    {
        $this->personalInfo = $personalInfo;
        $this->touch();
    }

    public function addSection(string $type, array $data): void
    {
        if (!isset($this->sections[$type])) {
            $this->sections[$type] = [];
        }

        $this->sections[$type][] = $data;
        $this->touch();
    }

    public function updateSection(string $type, array $data): void
    {
        $this->sections[$type] = $data;
        $this->touch();
    }

    public function changeTemplate(TemplateId $templateId): void
    {
        $this->templateId = $templateId;
        $this->touch();
    }

    private function touch(): void
    {
        $this->updatedAt = new DateTimeImmutable();
    }

    // Getters
    public function id(): CvId
    {
        return $this->id;
    }

    public function templateId(): TemplateId
    {
        return $this->templateId;
    }

    public function personalInfo(): ?PersonalInfo
    {
        return $this->personalInfo;
    }

    public function sections(): array
    {
        return $this->sections;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function isComplete(): bool
    {
        return $this->personalInfo !== null
            && !empty($this->sections);
    }
}
