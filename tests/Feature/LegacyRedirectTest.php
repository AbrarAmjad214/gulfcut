<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LegacyRedirectTest extends TestCase
{
    #[DataProvider('redirects')]
    public function test_legacy_urls_redirect_in_one_301(string $from, string $to): void
    {
        $response = $this->get($from);

        $response->assertStatus(301);
        $this->assertSame($to, parse_url($response->headers->get('Location'), PHP_URL_PATH));
    }

    public static function redirects(): array
    {
        return [
            'public root' => ['/public', '/'],
            'public page' => ['/public/our-services', '/our-services'],
            'public blog slash' => ['/public/blog/slab-core-cutting-guide/', '/blog/slab-core-cutting-guide'],
            'public twice' => ['/public/public/contact-us', '/contact-us'],
            'old service url' => ['/service/core-cutting/', '/core-cutting-services-uae'],
            'legacy slug' => ['/concrete-demolition', '/concrete-demolition-services-uae'],
        ];
    }

    public function test_real_pages_are_not_redirected(): void
    {
        $this->get('/our-services')->assertOk();
        $this->get('/publicity')->assertNotFound();
    }
}
