<?php
// src/WordPress/RoleMenu.php
declare(strict_types=1);

namespace TaskBoard\WordPress;

use WP_Post;

final class RoleMenu
{
    private const EDITORS_ONLY = 'tb-editors-only';

    /**
     * @param array<int, WP_Post> $items
     * @return array<int, WP_Post>
     */
    public function filter(array $items): array
    {
        if (current_user_can('edit_posts')) {
            return $items;
        }

        return array_filter(
            $items,
            static fn (WP_Post $item): bool => !in_array(self::EDITORS_ONLY, (array) $item->classes, true)
        );
    }
}
