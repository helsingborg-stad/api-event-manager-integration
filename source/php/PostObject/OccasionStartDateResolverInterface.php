<?php

declare(strict_types=1);

namespace EventManagerIntegration\PostObject;

use Municipio\PostObject\PostObjectInterface;

/**
 * Resolves the start date of the event occasion a post object represents.
 */
interface OccasionStartDateResolverInterface
{
    /**
     * Resolve the occasion start date.
     *
     * @return int|null Unix timestamp, or null when the post represents no specific occasion.
     */
    public function resolve(PostObjectInterface $post): ?int;
}
