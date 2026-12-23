<?php
namespace App\Service;

use App\Repository\ApplesRepository;
use DateTime;
use DateTimeInterface;

class AppleFreshnessChecker
{

    public function isBad(?DateTimeInterface $fallDate): bool
    {
        if ($fallDate === null) {
            return false;
        }

        $threshold = new DateTime('now');
        $threshold->sub(new \DateInterval('PT' . ApplesRepository::GOOD_HOURS . 'H'));

        return $fallDate <= $threshold;
    }

    public function getStatusText(?DateTimeInterface $fallDate): string
    {
        return $this->isBad($fallDate) ? 'Испорчено' : 'Съедобно';
    }
}
