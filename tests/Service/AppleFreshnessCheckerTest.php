<?php

namespace App\Tests\Service;

use App\Service\AppleFreshnessChecker;
use DateTime;
use PHPUnit\Framework\TestCase;

final class AppleFreshnessCheckerTest extends TestCase
{
    public function testAppleIsFreshBeforeTheRottingThreshold(): void
    {
        self::assertFalse((new AppleFreshnessChecker())->isBad(new DateTime('-4 hours')));
    }

    public function testAppleIsRottenAfterTheRottingThreshold(): void
    {
        self::assertTrue((new AppleFreshnessChecker())->isBad(new DateTime('-6 hours')));
    }

    public function testAppleOnTheTreeHasNotStartedRotting(): void
    {
        self::assertFalse((new AppleFreshnessChecker())->isBad(null));
    }
}
