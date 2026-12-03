<?php 

namespace EventManagerIntegration;

use Municipio\PostObject\Date\ArchiveDateSourceResolverInterface;
use Municipio\PostObject\PostObjectInterface;
use PHPUnit\Framework\TestCase;

class EventPostObjectTest extends TestCase {
    /**
     * @testdox creates a EventPostObject with given published time
     */
    public function testGetPublishedTime() {
        $publishedTime = 1672531199; // Example timestamp
        $postObject = $this->createMock(PostObjectInterface::class);
        $eventPostObject = EventPostObject::create($postObject, $publishedTime, $this->createArchiveDateSource('post_date'));

        $this->assertEquals($publishedTime, $eventPostObject->getPublishedTime());
    }

    private const OCCASION_START_DATE = 1_798_106_400;
    private const POST_ARCHIVE_DATE = 1_764_547_200;

    /**
     * @testdox uses the occasion start date as archive date when the archive shows the publish date
     */
    public function testArchiveDateIsOccasionStartDateWhenArchiveShowsPublishDate(): void
    {
        $eventPostObject = EventPostObject::create(
            $this->createPostWithArchiveDate(self::POST_ARCHIVE_DATE),
            self::OCCASION_START_DATE,
            $this->createArchiveDateSource('post_date')
        );

        $this->assertSame(self::OCCASION_START_DATE, $eventPostObject->getArchiveDateTimestamp());
    }

    /**
     * @testdox keeps the archive date of the post when the archive shows $archiveDateSource
     * @dataProvider otherArchiveDateSourcesProvider
     */
    public function testKeepsArchiveDateForOtherArchiveDateSources(string $archiveDateSource, ?int $postArchiveDate): void
    {
        $eventPostObject = EventPostObject::create(
            $this->createPostWithArchiveDate($postArchiveDate),
            self::OCCASION_START_DATE,
            $this->createArchiveDateSource($archiveDateSource)
        );

        $this->assertSame($postArchiveDate, $eventPostObject->getArchiveDateTimestamp());
    }

    public function otherArchiveDateSourcesProvider(): array
    {
        return [
            'the modified date' => ['post_modified', self::POST_ARCHIVE_DATE],
            'a meta field'      => ['custom_date_meta_key', self::POST_ARCHIVE_DATE],
            'no date'           => ['none', null],
        ];
    }

    private function createPostWithArchiveDate(?int $archiveDate): PostObjectInterface
    {
        $post = $this->createStub(PostObjectInterface::class);
        $post->method('getArchiveDateTimestamp')->willReturn($archiveDate);

        return $post;
    }

    private function createArchiveDateSource(string $archiveDateSource): ArchiveDateSourceResolverInterface
    {
        $resolver = $this->createStub(ArchiveDateSourceResolverInterface::class);
        $resolver->method('resolve')->willReturn($archiveDateSource);

        return $resolver;
    }
}
