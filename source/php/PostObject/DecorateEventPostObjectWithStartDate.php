<?php

declare(strict_types=1);

namespace EventManagerIntegration\PostObject;

use EventManagerIntegration\EventPostObject;
use Municipio\PostObject\Date\ArchiveDateSourceResolver;
use Municipio\PostObject\PostObjectInterface;
use WpService\Contracts\GetThemeMod;
use WpService\Contracts\IsArchive;

/**
 * Shows the occasion start date instead of the publish date for event posts in archives,
 * also as archive date when the archive shows the publish date.
 */
class DecorateEventPostObjectWithStartDate
{
    /**
     * Constructor.
     */
    public function __construct(
        private IsArchive&GetThemeMod $wpService,
        private OccasionStartDateResolverInterface $startDateResolver,
        private string $eventPostType,
    ) {
    }

    /**
     * Decorate an event post object with its occasion start date as published time.
     */
    public function decorate(PostObjectInterface $post): PostObjectInterface
    {
        if ($post->getPostType() !== $this->eventPostType || !$this->wpService->isArchive()) {
            return $post;
        }

        $startDate = $this->startDateResolver->resolve($post);

        if ($startDate === null) {
            return $post;
        }

        return EventPostObject::create($post, $startDate, new ArchiveDateSourceResolver($post, $this->wpService));
    }
}
