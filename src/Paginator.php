<?php

declare(strict_types=1);

namespace Zing\QueryBuilder;

class Paginator
{
    private readonly string $name;

    private int $default;

    public function __construct(?string $name = null, ?int $default = null)
    {
        $this->name = $name !== null && $name !== '' ? $name : QueryConfiguration::getPageName();
        $this->default = $default !== null && $default !== 0 ? $default : QueryConfiguration::getPerPage();
    }

    public static function name(?string $name = null, ?int $default = null): self
    {
        return new self($name, $default);
    }

    public function default(int $default): self
    {
        $this->default = $default;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDefault(): int
    {
        return $this->default;
    }
}
