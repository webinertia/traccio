<?php

declare(strict_types=1);

/**
 * This file is part of the Webware Traccio package.
 *
 * Copyright (c) 2026 Joey Smith <jsmith@webinertia.net>
 * and contributors.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace WebwareTest\Traccio\PhpDb;

use PhpDb\Adapter\Adapter;
use PhpDb\Adapter\Profiler\Profiler;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Webware\Traccio\PhpDb\ProfilingDelegator;

#[CoversClass(ProfilingDelegator::class)]
final class ProfilingDelegatorTest extends TestCase
{
    #[Test]
    public function invokeInstallsAProfilerOnTheAdapter(): void
    {
        $adapter = $this->createMock(Adapter::class);
        $adapter
            ->expects($this->once())
            ->method('setProfiler')
            ->with($this->isInstanceOf(Profiler::class));

        $delegator = new ProfilingDelegator();

        $result = $delegator(
            $this->createStub(ContainerInterface::class),
            Adapter::class,
            static fn(): Adapter => $adapter,
        );

        $this->assertSame($adapter, $result);
    }
}
