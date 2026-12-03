<?php

namespace EventManagerIntegration\tests\AcfFields;

use WP_Mock;
use WP_Mock\Tools\TestCase;

class OptionsFieldGroupTest extends TestCase
{
    private const ACF_FIELDS_DIR = __DIR__ . '/../../../../AcfFields';
    private const EVENTS_POST_TYPE_FIELD = 'enable_events_post_type';

    /**
     * @testdox shows the events post type switch as disabled until the setting is saved
     */
    public function testEventsPostTypeFieldDefaultsToDisabled(): void
    {
        $fieldGroup = null;
        WP_Mock::userFunction('acf_add_local_field_group', [
            'return' => function (array $group) use (&$fieldGroup): void {
                $fieldGroup = $group;
            },
        ]);

        include self::ACF_FIELDS_DIR . '/php/options.php';

        $this->assertSame(0, $this->findField($fieldGroup['fields'], self::EVENTS_POST_TYPE_FIELD)['default_value']);
    }

    /**
     * @testdox exports the events post type switch as disabled until the setting is saved
     */
    public function testExportedEventsPostTypeFieldDefaultsToDisabled(): void
    {
        $fieldGroups = json_decode(file_get_contents(self::ACF_FIELDS_DIR . '/json/options.json'), true);

        $this->assertSame(0, $this->findField($fieldGroups[0]['fields'], self::EVENTS_POST_TYPE_FIELD)['default_value']);
    }

    private function findField(array $fields, string $name): array
    {
        $matchingFields = array_values(array_filter($fields, fn(array $field): bool => $field['name'] === $name));

        $this->assertCount(1, $matchingFields, "Expected exactly one field named {$name}");

        return $matchingFields[0];
    }
}
