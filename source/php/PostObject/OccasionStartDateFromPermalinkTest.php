<?php

declare(strict_types=1);

namespace EventManagerIntegration\PostObject;

use Municipio\PostObject\PostObjectInterface;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class OccasionStartDateFromPermalinkTest extends TestCase
{
    #[TestDox('resolves the occasion start date from the date argument of the permalink')]
    public function testResolvesStartDateFromPermalinkDateArgument(): void
    {
        $resolver = new OccasionStartDateFromPermalink();

        $startDate = $resolver->resolve($this->createPostWithPermalink('https://example.com/event/concert/?date=20261224100000'));

        $this->assertSame(strtotime('2026-12-24 10:00:00'), $startDate);
    }

    #[TestDox('resolves the occasion start date when the permalink has html encoded query arguments')]
    public function testResolvesStartDateFromHtmlEncodedPermalink(): void
    {
        $resolver = new OccasionStartDateFromPermalink();

        $startDate = $resolver->resolve($this->createPostWithPermalink('https://example.com/event/concert/?lang=sv&#038;date=20261224100000'));

        $this->assertSame(strtotime('2026-12-24 10:00:00'), $startDate);
    }

    #[TestDox('returns null when the permalink has no date argument')]
    public function testReturnsNullWithoutDateArgument(): void
    {
        $resolver = new OccasionStartDateFromPermalink();

        $this->assertNull($resolver->resolve($this->createPostWithPermalink('https://example.com/event/concert/')));
    }

    #[TestDox('returns null when the date argument is not a full date and time')]
    public function testReturnsNullForMalformedDateArgument(): void
    {
        $resolver = new OccasionStartDateFromPermalink();

        $this->assertNull($resolver->resolve($this->createPostWithPermalink('https://example.com/event/concert/?date=202612')));
    }

    #[TestDox('returns null when the post has no permalink')]
    public function testReturnsNullForEmptyPermalink(): void
    {
        $resolver = new OccasionStartDateFromPermalink();

        $this->assertNull($resolver->resolve($this->createPostWithPermalink('')));
    }

    private function createPostWithPermalink(string $permalink): PostObjectInterface
    {
        $post = $this->createStub(PostObjectInterface::class);
        $post->method('getPermalink')->willReturn($permalink);

        return $post;
    }
}
