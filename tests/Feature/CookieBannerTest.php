<?php

namespace Tests\Feature;

use Statamic\Facades\Cascade;
use Tests\TestCase;

class CookieBannerTest extends TestCase
{
    public function test_banner_exposes_the_consent_cookie_name_from_config(): void
    {
        // The cascade provides the `config` variable that Antlers templates read.
        $html = view('partials._cookie_banner', Cascade::hydrate()->toArray())->render();

        $this->assertStringContainsString('data-consent-cookie="cookie_consent"', $html);
    }
}
