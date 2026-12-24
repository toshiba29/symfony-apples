<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class AppleControllerTest extends KernelTestCase
{
    public function testIndex(): void
    {
        self::bootKernel();
        $route = static::getContainer()->get('router')->match('/apples');

        self::assertSame('apples', $route['_route']);
    }
}
