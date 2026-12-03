<?php 

namespace EventManagerIntegration;

use Municipio\PostObject\Date\ArchiveDateSourceResolverInterface;
use Municipio\PostObject\Decorators\AbstractPostObjectDecorator;
use Municipio\PostObject\PostObjectInterface;

class EventPostObject extends AbstractPostObjectDecorator implements PostObjectInterface {
    private const PUBLISHED_TIME_DATE_SOURCE = 'post_date';

    public function __construct(
        PostObjectInterface $postObject,
        private int $publishedTime,
        private ArchiveDateSourceResolverInterface $archiveDateSource
    ) {
        return parent::__construct($postObject);
    }

    public function getPublishedTime(bool $gmt = false): int
    {
        return $this->publishedTime;
    }

    /**
     * Use the occasion start date as archive date when the archive shows the published time.
     */
    public function getArchiveDateTimestamp(): ?int
    {
        if ($this->archiveDateSource->resolve() !== self::PUBLISHED_TIME_DATE_SOURCE) {
            return parent::getArchiveDateTimestamp();
        }

        return $this->publishedTime;
    }

    public static function create(
        PostObjectInterface $innerPost,
        int $publishedTime,
        ArchiveDateSourceResolverInterface $archiveDateSource
    ): PostObjectInterface {
        return new self($innerPost, $publishedTime, $archiveDateSource);
    }
}
