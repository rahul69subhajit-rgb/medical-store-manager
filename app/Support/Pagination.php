<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Small pagination value object. Page links are built by views using page(),
 * totalPages() and the current query string.
 */
final class Pagination
{
    public function __construct(
        public readonly int $total,
        public readonly int $page,
        public readonly int $perPage = 20
    ) {
    }

    public static function make(int $total, int $page, int $perPage = 20): self
    {
        return new self($total, max(1, $page), max(1, $perPage));
    }

    public function totalPages(): int
    {
        return max(1, (int) ceil($this->total / $this->perPage));
    }

    public function offset(): int
    {
        return ($this->page - 1) * $this->perPage;
    }

    public function hasPrevious(): bool
    {
        return $this->page > 1;
    }

    public function hasNext(): bool
    {
        return $this->page < $this->totalPages();
    }

    public function previous(): int
    {
        return max(1, $this->page - 1);
    }

    public function next(): int
    {
        return min($this->totalPages(), $this->page + 1);
    }

    /**
     * @return array<int, int|null> page numbers with null as a gap marker
     */
    public function window(int $span = 2): array
    {
        $pages = [];
        for ($i = 1; $i <= $this->totalPages(); $i++) {
            if ($i === 1 || $i === $this->totalPages() || abs($i - $this->page) <= $span) {
                $pages[] = $i;
                continue;
            }
            if ($pages !== [] && end($pages) !== null) {
                $pages[] = null;
            }
        }
        return $pages;
    }

    public function rangeStart(): int
    {
        return $this->total === 0 ? 0 : $this->offset() + 1;
    }

    public function rangeEnd(): int
    {
        return min($this->offset() + $this->perPage, $this->total);
    }
}
