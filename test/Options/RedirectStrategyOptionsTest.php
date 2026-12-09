<?php

declare(strict_types=1);

namespace LmcTest\Rbac\Mezzio\Options;

use Lmc\Rbac\Mezzio\Options\RedirectStrategyOptions;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(RedirectStrategyOptions::class)]
final class RedirectStrategyOptionsTest extends TestCase
{
    public function testAssertDefaultValues(): void
    {
        $redirectStrategyOptions = new RedirectStrategyOptions();

        $this->assertTrue($redirectStrategyOptions->getRedirectWhenConnected());
        $this->assertSame('login', $redirectStrategyOptions->getRedirectToRouteDisconnected());
        $this->assertSame('home', $redirectStrategyOptions->getRedirectToRouteConnected());
        $this->assertTrue($redirectStrategyOptions->getAppendPreviousUri());
        $this->assertSame('redirectTo', $redirectStrategyOptions->getPreviousUriQueryKey());
    }

    public function testSettersAndGetters(): void
    {
        $redirectStrategyOptions = new RedirectStrategyOptions([
            'redirect_when_connected'        => false,
            'redirect_to_route_connected'    => 'foo',
            'redirect_to_route_disconnected' => 'bar',
            'append_previous_uri'            => false,
            'previous_uri_query_key'         => 'redirect-to',
        ]);

        $this->assertFalse($redirectStrategyOptions->getRedirectWhenConnected());
        $this->assertSame('foo', $redirectStrategyOptions->getRedirectToRouteConnected());
        $this->assertSame('bar', $redirectStrategyOptions->getRedirectToRouteDisconnected());
        $this->assertFalse($redirectStrategyOptions->getAppendPreviousUri());
        $this->assertSame('redirect-to', $redirectStrategyOptions->getPreviousUriQueryKey());
    }
}
