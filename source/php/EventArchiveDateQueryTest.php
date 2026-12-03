<?php

namespace EventManagerIntegration;

use Mockery;
use WP_Mock;
use WP_Mock\Tools\TestCase;

class EventArchiveDateQueryTest extends TestCase
{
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
     * @testdox leaves the where clause of an event query without a date filter unchanged
     */
    public function testLeavesWhereUnchangedWithoutDateQuery(): void
    {
        $where = " AND wp_posts.post_type = 'event'";

        $filteredWhere = (new EventArchive())->eventFilterWhere($where, $this->createEventQuery([]));

        $this->assertSame($where, $filteredWhere);
    }

    /**
     * @testdox filters an event query with a date range on the occasion start date
     */
    public function testFiltersDateRangeOnOccasionStartDate(): void
    {
        $where = " AND ( wp_posts.post_date >= '2026-12-01 00:00:00' AND wp_posts.post_date <= '2026-12-31 23:59:59' )";
        $query = $this->createEventQuery(['date_query' => ['after' => '2026-12-01', 'before' => '2026-12-31']]);

        $filteredWhere = (new EventArchive())->eventFilterWhere($where, $query);

        $this->assertSame(" AND ( wp_integrate_occasions.start_date BETWEEN CAST('2026-12-01' AS DATE) AND CAST('2027-01-01' AS DATE)  )", $filteredWhere);
    }

    private function createEventQuery(array $queryArgs): \WP_Query
    {
        $query = Mockery::mock('WP_Query');
        $query->shouldReceive('get')->with('post_type')->andReturn('event');
        $query->query = ['post_type' => 'event', ...$queryArgs];

        return $query;
    }
}
