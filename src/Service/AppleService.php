<?php
namespace App\Service;

use App\Entity\Apples;
use App\Repository\ApplesRepository;
use DateTime;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;

class AppleService
{
    public const CREATE_COUNT_MAX = 10;
    
    public const COLORS = ['green', 'red', 'yellow'];

    public function __construct(
        private readonly ApplesRepository $applesRepository,
        private readonly EntityManagerInterface $em,
        private readonly AppleFreshnessChecker $checker,
    ) {}

    public function create()
    {
        $createCount = mt_rand(1, self::CREATE_COUNT_MAX);
        $colors = self::COLORS;

        for ($i = 0; $i < $createCount; $i++) {
            $color = $colors[mt_rand(0, 2)];
            $date = mt_rand(1,intval(date('d')));
            $month = mt_rand(1, intval(date('m')));
            if ($date == date('d') && $month == date('m')){
                $hours = mt_rand(0, intval(date('H')));
                $minutes = mt_rand(0, intval(date('i')));
                $sec = 0;
            } else {
                $hours = mt_rand(0, 24);
                $minutes = mt_rand(0, 59);
                $sec = mt_rand(0, 59);
            }
            
            $apple = new Apples();
            $apple->setColor($color);
            $apple->setGrowUp(  new DateTime(date("Y-m-d H:i:s",
                mktime($hours,
                    $minutes,
                    $sec,
                    $month,
                    $date,
                    intval(date('Y'))))));
            $apple->setEatPercent('0.00');
            $this->em->persist($apple);
        }
        $this->em->flush();
    }

    public function eat(Apples $apple, int $id, mixed $eatPercent): array
    {
        if (!is_numeric($eatPercent) || round((float) $eatPercent, 2) <= 0) {
            return [
                'message' => 'Укажите размер укуса больше нуля.',
                'eat_percent' => $apple->getEatPercent(),
                'id' => $id,
                'status' => 'error'];
        }
        if ($apple->getFall() === null) {
            return [
                'message' => 'Сначала сорвите яблоко',
                'eat_percent' => $apple->getEatPercent(),
                'id' => $id,
                'status' => 'error'];
        }
        if($this->checker->isBad($apple->getFall())) {
            return [
                'message' => 'Фу, это яблоко уже испорчено!',
                'eat_percent' => $apple->getEatPercent(),
                'id' => $id,
                'status' => 'error'];
        }

        $eatPercent = round((float) ($apple->getEatPercent() ?? 0) + (float) $eatPercent, 2);
        if ($eatPercent > 100) {
            return [
                'message' => 'Ну и как вы себе это представляете?',
                'eat_percent' => $apple->getEatPercent(),
                'id' => $id,
                'status' => 'error'];
        }
        if ($eatPercent == 100) {
            $this->em->remove($apple);
            $this->em->flush();

            return [
                'message' => 'Вы съели яблоко полностью!',
                'eat_percent' => $eatPercent,
                'id' => $id,
                'status' => 'success'];
        }

        $apple->setEatPercent(number_format($eatPercent, 2, '.', ''));
        $this->em->flush();
        if ((float) $apple->getEatPercent() == $eatPercent) {
            return [
                'message' => 'Приятного аппетита!',
                'eat_percent' => $eatPercent,
                'id' => $id,
                'status' => 'success'];
        }

        return [
            'message' => 'Что-то пошло не так!',
            'eat_percent' => $eatPercent,
            'id' => $id,
            'status' => 'error'];
    }

    public function pick(Apples $apple, int $id)
    {
        if ($apple->getFall() !== null) {
            return [
                'message' => 'Яблоко уже сорвано',
                'id' => $id,
                'status' => 'error'];
        }
        $apple->setFall(new DateTime('now'));
        $this->em->flush();
        $this->em->clear();
        $fall = $this->em->find(Apples::class, $id)->getFall();
        if ($fall !== null) {
            $date = new DateLocalizer();
            return [
                'message' => 'Вы сорвали яблоко!',
                'id' => $id,
                'status' => 'success',
                'fall' => $date->format($fall)
                ];
        }

        return [
            'message' => 'Что-то пошло не так!',
            'id' => $id,
            'status' => 'error'];
    }
}
