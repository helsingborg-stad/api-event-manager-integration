<?php

declare(strict_types=1);

namespace EventManagerIntegration\PostObject;

use Municipio\PostObject\PostObjectInterface;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use WpService\Implementations\FakeWpService;

class DecorateEventPostObjectWithStartDateTest extends TestCase
{
    private const START_DATE = 1_798_106_400;
    private const POST_ARCHIVE_DATE = 1_764_547_200;

    #[TestDox('replaces the published time of an event post with its occasion start date on archives')]
    public function testUsesOccasionStartDateAsPublishedTimeOnArchives(): void
    {
        $decorator = $this->createDecorator(new FakeWpService(['isArchive' => true]), self::START_DATE);

        $decorated = $decorator->decorate($this->createPostOfType('event'));

        $this->assertSame(self::START_DATE, $decorated->getPublishedTime());
    }

    #[TestDox('keeps the rest of the event post intact when decorating it')]
    public function testKeepsInnerPostData(): void
    {
        $decorator = $this->createDecorator(new FakeWpService(['isArchive' => true]), self::START_DATE);

        $decorated = $decorator->decorate($this->createPostOfType('event'));

        $this->assertSame(42, $decorated->getId());
    }

    #[TestDox('returns the post unchanged outside archives')]
    public function testReturnsPostUnchangedOutsideArchives(): void
    {
        $post = $this->createPostOfType('event');
        $decorator = $this->createDecorator(new FakeWpService(['isArchive' => false]), self::START_DATE);

        $this->assertSame($post, $decorator->decorate($post));
    }

    #[TestDox('returns the post unchanged when it is not an event')]
    public function testReturnsNonEventPostUnchanged(): void
    {
        $post = $this->createPostOfType('page');
        $decorator = $this->createDecorator(new FakeWpService(['isArchive' => true]), self::START_DATE);

        $this->assertSame($post, $decorator->decorate($post));
    }

    #[TestDox('returns the post unchanged when the event has no occasion start date')]
    public function testReturnsPostUnchangedWithoutStartDate(): void
    {
        $post = $this->createPostOfType('event');
        $decorator = $this->createDecorator(new FakeWpService(['isArchive' => true]), null);

        $this->assertSame($post, $decorator->decorate($post));
    }

    /**
     * @testdox uses the occasion start date as archive date on archives that show the publish date
     */
    public function testUsesOccasionStartDateAsArchiveDateOnArchivesShowingPublishDate(): void
    {
        $wpService = new FakeWpService([
            'isArchive'   => true,
            'getThemeMod' => fn(string $name, mixed $defaultValue = false): mixed => $defaultValue,
        ]);
        $decorator = $this->createDecorator($wpService, self::START_DATE);

        $decorated = $decorator->decorate($this->createPostOfType('event'));

        $this->assertSame(self::START_DATE, $decorated->getArchiveDateTimestamp());
    }

    /**
     * @testdox keeps the archive date of the event post on archives that show the modified date
     */
    public function testKeepsArchiveDateOnArchivesShowingModifiedDate(): void
    {
        $wpService = new FakeWpService([
            'isArchive'   => true,
            'getThemeMod' => fn(string $name, mixed $defaultValue = false): mixed => $name === 'archive_event_date_field' ? 'post_modified' : $defaultValue,
        ]);
        $decorator = $this->createDecorator($wpService, self::START_DATE);

        $decorated = $decorator->decorate($this->createPostOfType('event'));

        $this->assertSame(self::POST_ARCHIVE_DATE, $decorated->getArchiveDateTimestamp());
    }

    private function createDecorator(FakeWpService $wpService, ?int $startDate): DecorateEventPostObjectWithStartDate
    {
        $startDateResolver = $this->createStub(OccasionStartDateResolverInterface::class);
        $startDateResolver->method('resolve')->willReturn($startDate);

        return new DecorateEventPostObjectWithStartDate($wpService, $startDateResolver, 'event');
    }

    private function createPostOfType(string $postType): PostObjectInterface
    {
        $post = $this->createStub(PostObjectInterface::class);
        $post->method('getPostType')->willReturn($postType);
        $post->method('getId')->willReturn(42);
        $post->method('getArchiveDateTimestamp')->willReturn(self::POST_ARCHIVE_DATE);

        return $post;
    }
}
