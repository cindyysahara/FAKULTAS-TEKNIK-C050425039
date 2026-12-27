<?php

namespace App\Support;

use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Membuat paginator dari array data contoh dengan menjaga query string filter.
 * Akan dihapus setelah seluruh halaman memakai query Eloquent ->paginate().
 */
class PaginatorFactory
{
    /**
     * @param array<int, mixed> $items
     */
    public static function make(array $items, int $perPage, int $page, string $path): LengthAwarePaginator
    {
        $page = max(1, $page);
        $total = count($items);

        return (new LengthAwarePaginator(
            array_slice($items, ($page - 1) * $perPage, $perPage),
            $total,
            $perPage,
            $page,
            ['path' => $path]
        ))->withQueryString();
    }
}
