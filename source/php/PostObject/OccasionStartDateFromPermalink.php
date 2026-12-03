<?php

declare(strict_types=1);

namespace EventManagerIntegration\PostObject;

use DateTimeImmutable;
use Municipio\PostObject\PostObjectInterface;

/**
 * Reads the occasion start date from the `date` argument that the event archive adds to event permalinks.
 */
class OccasionStartDateFromPermalink implements OccasionStartDateResolverInterface
{
    private const DATE_ARGUMENT = 'date';
    private const DATE_FORMAT = '!YmdHis';
    private const DATE_PATTERN = '/^\d{14}$/';

    /**
     * @inheritDoc
     */
    public function resolve(PostObjectInterface $post): ?int
    {
        $date = $this->getDateArgument($post->getPermalink());

        if ($date === null || preg_match(self::DATE_PATTERN, $date) !== 1) {
            return null;
        }

        $startDate = DateTimeImmutable::createFromFormat(self::DATE_FORMAT, $date);

        return $startDate === false ? null : $startDate->getTimestamp();
    }

    /**
     * Get the date argument from a permalink.
     */
    private function getDateArgument(string $permalink): ?string
    {
        $query = parse_url(html_entity_decode($permalink), PHP_URL_QUERY);

        if (!is_string($query)) {
            return null;
        }

        parse_str($query, $arguments);
        $date = $arguments[self::DATE_ARGUMENT] ?? null;

        return is_string($date) ? $date : null;
    }
}
