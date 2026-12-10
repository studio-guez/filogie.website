<?php

namespace Tests\Feature;

use Statamic\Facades\Cascade;
use Tests\TestCase;

class MatomoTest extends TestCase
{
    private function configureMatomo(string $env, ?string $url, ?string $siteId): void
    {
        config([
            'app.env' => $env,
            'services.matomo.url' => $url,
            'services.matomo.site_id' => $siteId,
        ]);
    }

    private function renderMatomoPartial(): string
    {
        // The cascade provides the `config` variable that Antlers templates read.
        return trim(view('partials._matomo', Cascade::hydrate()->toArray())->render());
    }

    public function test_it_renders_the_tracker_in_production_when_configured(): void
    {
        $this->configureMatomo('production', 'https://matomo.example.test', '7');

        $html = $this->renderMatomoPartial();

        $this->assertStringContainsString("var u = 'https://matomo.example.test/';", $html);
        $this->assertStringContainsString("_paq.push(['setSiteId', '7']);", $html);
    }

    public function test_it_keeps_a_single_trailing_slash_on_the_url(): void
    {
        $this->configureMatomo('production', 'https://matomo.example.test/', '7');

        $this->assertStringContainsString("var u = 'https://matomo.example.test/';", $this->renderMatomoPartial());
    }

    public function test_it_reads_the_consent_cookie_before_tracking_the_page_view(): void
    {
        $this->configureMatomo('production', 'https://matomo.example.test', '7');

        $this->assertMatchesRegularExpression(
            "/requireCookieConsent.*'cookie_consent=granted'.*setCookieConsentGiven.*trackPageView/s",
            $this->renderMatomoPartial(),
        );
    }

    public function test_it_renders_nothing_outside_production(): void
    {
        $this->configureMatomo('local', 'https://matomo.example.test', '7');

        $this->assertSame('', $this->renderMatomoPartial());
    }

    public function test_it_renders_nothing_without_url(): void
    {
        $this->configureMatomo('production', null, '7');

        $this->assertSame('', $this->renderMatomoPartial());
    }

    public function test_it_renders_nothing_without_site_id(): void
    {
        $this->configureMatomo('production', 'https://matomo.example.test', null);

        $this->assertSame('', $this->renderMatomoPartial());
    }
}
