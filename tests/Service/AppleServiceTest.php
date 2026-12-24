<?php

namespace App\Tests\Service;

use App\Entity\Apples;
use App\Repository\ApplesRepository;
use App\Service\AppleFreshnessChecker;
use App\Service\AppleService;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\Column;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

final class AppleServiceTest extends TestCase
{
    public function testCannotEatAnAppleBeforeItFallsOrIsPicked(): void
    {
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(self::never())->method('remove');

        $result = $this->createService($entityManager)->eat($this->createApple(), 1, 100);

        self::assertSame('error', $result['status']);
        self::assertSame('0.00', $result['eat_percent']);
    }

    public function testCannotEatACompletelyRottenApple(): void
    {
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(self::never())->method('remove');

        $apple = $this->createApple(new DateTime('-6 hours'));
        $result = $this->createService($entityManager)->eat($apple, 1, 100);

        self::assertSame('error', $result['status']);
        self::assertSame('0.00', $result['eat_percent']);
    }

    public function testCanPartiallyEatAFreshFallenApple(): void
    {
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(self::once())->method('flush');
        $entityManager->expects(self::never())->method('remove');

        $apple = $this->createApple(new DateTime());
        $result = $this->createService($entityManager)->eat($apple, 1, 25);

        self::assertSame('success', $result['status']);
        self::assertSame('25.00', $apple->getEatPercent());
    }

    public function testRemovesAFreshAppleWhenItIsCompletelyEaten(): void
    {
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(self::once())->method('remove');
        $entityManager->expects(self::once())->method('flush');

        $result = $this->createService($entityManager)->eat(
            $this->createApple(new DateTime()),
            1,
            100,
        );

        self::assertSame('success', $result['status']);
        self::assertEquals(100, $result['eat_percent']);
    }

    public function testRejectsZeroAndNonNumericBites(): void
    {
        foreach ([0, '0.001', 'not-a-number'] as $bite) {
            $entityManager = $this->createMock(EntityManagerInterface::class);
            $entityManager->expects(self::never())->method('flush');

            $result = $this->createService($entityManager)->eat(
                $this->createApple(new DateTime()),
                1,
                $bite,
            );

            self::assertSame('error', $result['status']);
        }
    }

    public function testRejectsBitesThatWouldExceedOneHundredPercent(): void
    {
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(self::never())->method('flush');

        $apple = $this->createApple(new DateTime());
        $apple->setEatPercent('90.00');
        $result = $this->createService($entityManager)->eat($apple, 1, 15);

        self::assertSame('error', $result['status']);
        self::assertSame('90.00', $apple->getEatPercent());
    }

    public function testEatPercentageColumnCanStoreOneHundred(): void
    {
        $column = (new ReflectionProperty(Apples::class, 'eat_percent'))
            ->getAttributes(Column::class)[0]
            ->newInstance();

        self::assertSame(5, $column->precision);
        self::assertSame(2, $column->scale);
    }

    private function createService(EntityManagerInterface $entityManager): AppleService
    {
        return new AppleService(
            $this->createStub(ApplesRepository::class),
            $entityManager,
            new AppleFreshnessChecker(),
        );
    }

    private function createApple(?DateTime $fall = null): Apples
    {
        $apple = new Apples();
        $apple->setEatPercent('0.00');
        $apple->setFall($fall);

        return $apple;
    }
}
