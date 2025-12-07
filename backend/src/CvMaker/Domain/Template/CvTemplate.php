<?php
// src/Domain/Template/CvTemplate.php
namespace App\CvMaker\Domain\Template;

final class CvTemplate
{
    public function __construct(
        private string $key,
        private string $name,
        private string $description,
        private string $thumbnailPath // chemin public (ex: /images/templates/modern_1.png)
    ) {}

    public function key(): string
    {
        return $this->key;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function description(): string
    {
        return $this->description;
    }

    public function thumbnailPath(): string
    {
        return $this->thumbnailPath;
    }
}
