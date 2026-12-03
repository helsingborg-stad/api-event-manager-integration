<?php

declare(strict_types=1);

namespace EventManagerIntegration\Settings;

use WpService\Contracts\GetOption;

/**
 * The setting that enables the events post type, with its sync and presentation.
 *
 * Disabled until it is saved as enabled.
 */
class EventsPostTypeSetting
{
    private const OPTION_NAME = 'options_enable_events_post_type';

    /**
     * Constructor.
     */
    public function __construct(private GetOption $wpService)
    {
    }

    /**
     * Whether the events post type is enabled.
     */
    public function isEnabled(): bool
    {
        return filter_var($this->wpService->getOption(self::OPTION_NAME, false), FILTER_VALIDATE_BOOLEAN);
    }
}
