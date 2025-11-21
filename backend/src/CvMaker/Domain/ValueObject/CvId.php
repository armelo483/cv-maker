<?php


declare(strict_types=1);

namespace App\CvMaker\Domain\ValueObject;

use InvalidArgumentException;
use Symfony\Component\Uid\Uuid;

final readonly class CvId
{
    private function __construct(
        private string $value
    )
    {
        if (!Uuid::isValid($value)) {
            throw new InvalidArgumentException('Invalid CV ID format');
        }
    }

    public static function generate(): self
    {
        return new self(Uuid::v4()->toRfc4122());
    }

    public static function fromString(string $id): self
    {
        return new self($id);
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }
}
