<?php

declare(strict_types=1);

namespace App\Component\Common\Application\Pagination;

/** @template T */
readonly class PaginatedResult
{
    /** @param array<T> $items */
    public function __construct(
        public array $items,
        public int $currentPage,
        public int $perPage,
        public int $total,
        public int $lastPage,
    ) {}

    /**
     * Maps items one-to-one without changing pagination semantics.
     *
     * Do not filter, remove or add items here. Filtering must happen
     * before pagination, at the query/repository level.
     *
     * @template U
     *
     * @param callable(T): U $callback
     *
     * @return PaginatedResult<U>
     */
    public function map(callable $callback): self
    {
        return new self(
            items: array_map($callback, $this->items),
            currentPage: $this->currentPage,
            perPage: $this->perPage,
            total: $this->total,
            lastPage: $this->lastPage,
        );
    }
}
