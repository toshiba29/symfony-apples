<?php
namespace App\Twig;

use App\Repository\ApplesRepository;
use App\Service\AppleFreshnessChecker;
use DateInterval;
use DateTime;
use DateTimeInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

class AppleExtension extends AbstractExtension
{
    public function __construct(
        private readonly AppleFreshnessChecker $checker,
    ) {}
    
    public function getFilters(): array
    {
        return [
            new TwigFilter('formatDate', [$this, 'formatDate']),
            new TwigFilter('apple_condition_text', [$this, 'checkIfBedText']),
            new TwigFilter('apple_condition', [$this, 'checkIfBedText']),
        ];
    }

    public function formatDate(\DateTime $date): string
    {
        return $date->format('d.m.Y H:i:s');
    }

    public function checkIfBed(?DateTimeInterface $fallDate): bool
    {
        return $this->checker->isBad($fallDate);
    }

    
    public function checkIfBedText(?DateTimeInterface $fallDate): string
    {
        return $this->checker->getStatusText($fallDate);
    }
}
