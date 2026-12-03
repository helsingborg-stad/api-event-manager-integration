<?php

declare(strict_types=1);

namespace EventManagerIntegration\Settings;

use PHPUnit\Framework\TestCase;
use WpService\Implementations\FakeWpService;

class EventsPostTypeSettingTest extends TestCase
{
    private const OPTION_NAME = 'options_enable_events_post_type';

    /**
     * @testdox disables the events post type when the setting has never been saved
     */
    public function testIsDisabledWhenOptionWasNeverSaved(): void
    {
        $setting = new EventsPostTypeSetting($this->createWpServiceWithStoredOptions([]));

        $this->assertFalse($setting->isEnabled());
    }

    /**
     * @testdox enables the events post type when the setting is saved as enabled
     */
    public function testIsEnabledWhenOptionIsSavedAsEnabled(): void
    {
        $setting = new EventsPostTypeSetting($this->createWpServiceWithStoredOptions([self::OPTION_NAME => '1']));

        $this->assertTrue($setting->isEnabled());
    }

    /**
     * @testdox disables the events post type when the setting is saved as disabled
     */
    public function testIsDisabledWhenOptionIsSavedAsDisabled(): void
    {
        $setting = new EventsPostTypeSetting($this->createWpServiceWithStoredOptions([self::OPTION_NAME => '0']));

        $this->assertFalse($setting->isEnabled());
    }

    /**
     * Fake get_option(): returns the stored value, or the given default when the option does not exist.
     */
    private function createWpServiceWithStoredOptions(array $storedOptions): FakeWpService
    {
        return new FakeWpService([
            'getOption' => fn(string $option, mixed $defaultValue = false): mixed => array_key_exists($option, $storedOptions)
                ? $storedOptions[$option]
                : $defaultValue,
        ]);
    }
}
