<?php 
namespace App\Service;

class DateLocalizer
{
    private \IntlDateFormatter $formatter;

    public function __construct(string $locale = 'ru_RU', string $timezone = 'Europe/Moscow')
    {
        $this->formatter = new \IntlDateFormatter(
            $locale,
            \IntlDateFormatter::MEDIUM,
            \IntlDateFormatter::MEDIUM,
            $timezone
        );
    }

    public function format(\DateTimeInterface $date): string
    {
        return $this->formatter->format($date);
    }
}
