<?php

namespace EventManagerIntegration;

use Mockery;
use WP_Mock;
use WP_Mock\Tools\TestCase;

class EventArchiveQueryFiltersTest extends TestCase
{
    private const OCCASIONS_TABLE = 'wp_integrate_occasions';

    private const QUERY_FILTERS = [
        'posts_fields'  => 'eventFilterSelect',
        'posts_join'    => 'eventFilterJoin',
        'posts_where'   => 'eventFilterWhere',
        'posts_groupby' => 'eventFilterGroupBy',
        'posts_orderby' => 'eventFilterOrderBy',
    ];

    public function setUp(): void
    {
        parent::setUp();

        $GLOBALS['wpdb'] = (object) ['prefix' => 'wp_', 'posts' => 'wp_posts'];
        WP_Mock::userFunction('wp_cache_get')->andReturn(true);
    }

    public function tearDown(): void
    {
        unset($GLOBALS['wpdb']);

        parent::tearDown();
    }

    /**
     * @testdox registers every query filter so that it receives the query it filters
     */
    public function testRegistersQueryFiltersWithTheFilteredQuery(): void
    {
        WP_Mock::userFunction('is_post_type_archive')->andReturn(true);
        WP_Mock::userFunction('is_admin')->andReturn(false);
        $eventArchive = new EventArchive();

        foreach (self::QUERY_FILTERS as $hook => $method) {
            WP_Mock::expectFilterAdded($hook, [$eventArchive, $method], 10, 2);
        }

        $eventArchive->filterEvents($this->createQueryForPostType('event'));

        $this->assertConditionsMet();
    }

    /**
     * @testdox does not add occasion fields to a query for another post type
     */
    public function testDoesNotAddOccasionFieldsToOtherPostTypeQueries(): void
    {
        $fields = (new EventArchive())->eventFilterSelect('wp_posts.*', $this->createQueryForPostType('page'));

        $this->assertSame('wp_posts.*', $fields);
    }

    /**
     * @testdox does not join the occasions table into a query for another post type
     */
    public function testDoesNotJoinOccasionsIntoOtherPostTypeQueries(): void
    {
        $join = (new EventArchive())->eventFilterJoin('', $this->createQueryForPostType('page'));

        $this->assertSame('', $join);
    }

    /**
     * @testdox does not group a query for other post types by occasion
     */
    public function testDoesNotGroupOtherPostTypeQueriesByOccasion(): void
    {
        $groupBy = (new EventArchive())->eventFilterGroupBy('', $this->createQueryForPostType(['post', 'page']));

        $this->assertSame('', $groupBy);
    }

    /**
     * @testdox does not order a query for another post type by occasion start date
     */
    public function testDoesNotOrderOtherPostTypeQueriesByOccasion(): void
    {
        $orderBy = (new EventArchive())->eventFilterOrderBy('wp_posts.menu_order ASC', $this->createQueryForPostType('nav_menu_item'));

        $this->assertSame('wp_posts.menu_order ASC', $orderBy);
    }

    /**
     * @testdox adds occasion fields to an event query
     */
    public function testAddsOccasionFieldsToEventQueries(): void
    {
        $fields = (new EventArchive())->eventFilterSelect('wp_posts.*', $this->createQueryForPostType(['event']));

        $this->assertStringContainsString(self::OCCASIONS_TABLE . '.start_date', $fields);
    }

    /**
     * @testdox joins the occasions table into an event query
     */
    public function testJoinsOccasionsIntoEventQueries(): void
    {
        $join = (new EventArchive())->eventFilterJoin('', $this->createQueryForPostType(['event']));

        $this->assertStringContainsString('LEFT JOIN ' . self::OCCASIONS_TABLE, $join);
    }

    /**
     * @testdox groups an event query by occasion
     */
    public function testGroupsEventQueriesByOccasion(): void
    {
        $groupBy = (new EventArchive())->eventFilterGroupBy('', $this->createQueryForPostType(['event']));

        $this->assertStringContainsString(self::OCCASIONS_TABLE . '.start_date', $groupBy);
    }

    /**
     * @testdox orders an event query by occasion start date
     */
    public function testOrdersEventQueriesByOccasionStartDate(): void
    {
        $orderBy = (new EventArchive())->eventFilterOrderBy('wp_posts.post_date DESC', $this->createQueryForPostType(['event']));

        $this->assertSame(self::OCCASIONS_TABLE . '.start_date ASC', $orderBy);
    }

    /**
     * @param string|string[] $postType
     */
    private function createQueryForPostType(string|array $postType): \WP_Query
    {
        $query = Mockery::mock('WP_Query');
        $query->shouldReceive('get')->with('post_type')->andReturn($postType);
        $query->query = ['post_type' => $postType];

        return $query;
    }
}
