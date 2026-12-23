<?php

namespace App\Repository;

use App\Entity\Apples;
use DateInterval;
use DateTime;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\Tools\Pagination\OffsetPaginator;
use Doctrine\ORM\Tools\Pagination\Window;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Apples>
 */
class ApplesRepository extends ServiceEntityRepository
{
    public const APPLES_PER_PAGE = 10;
   
    
    public const FALL_COUNT_MAX = 5;

    public const GOOD_HOURS = 5;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Apples::class);
    }
    
    /** 
     * @return \Doctrine\ORM\Query Returns a query object for Apples entities based on the provided request parameters.
     */ 
    public function findByFieldsQuery($request): \Doctrine\ORM\Query
    {
        $query = $this->createQueryBuilder('a');

        if (isset($request['id'])) {
            $query->andWhere('a.id = :id')
                ->setParameter('id', $request['id']);
        }

        if (isset($request['grow_up'])) {
            $query->andWhere('a.grow_up = :grow_up')
                ->setParameter('grow_up', $request['grow_up']);
        }

        if(isset($request['fall'])) {
            $query->andWhere('a.fall = :fall')
                ->setParameter('fall', $request['fall']);
        }

        if(isset($request['eat_percent'])) {
            $query->andWhere('a.eat_percent = :eat_percent')
                ->setParameter('eat_percent', $request['eat_percent']);
        }

        if(isset($request['color'])) {
            $query->andWhere('a.color LIKE :color')
                ->setParameter('color', '%' . $request['color'] . '%');
        }

        return $query->getQuery();
    }


    /**
     * @return OffsetPaginator Returns a paginated list of Apples entities based on the provided request parameters and offset.
     */
    public function findByFields($request, $offset)
    {
        $query = $this->findByFieldsQuery($request);

         return (new OffsetPaginator())->paginate(
            $query,
            new Window($offset * self::APPLES_PER_PAGE, self::APPLES_PER_PAGE),
        );
    }

    public function findOneById($id): ?Apples
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.id = :val')
            ->setParameter('val', $id)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }

    public function deleteBed()
    {
        $dateCurrent = new DateTime('now');
        $dateCurrent->sub(new DateInterval('PT' . self::GOOD_HOURS . 'H'));
        $this->createQueryBuilder('a')
            ->where('a.fall < :date')
            ->setParameter('date', $dateCurrent->format('Y-m-d H:i:s'))
            ->delete()
            ->getQuery()
            ->execute();
        return true;
    }

    public function findFreshAppleIds(int $limit): array
    {
    return $this->createQueryBuilder('a')
        ->select('a.id')
        ->where('a.fall IS NULL')
        ->orderBy('a.id', 'ASC') // просто стабильный порядок, рандом сделаем в PHP
        ->setMaxResults($limit)
        ->getQuery()
        ->getSingleColumnResult();
    }

    public function fall()
    {
        $fallCount = mt_rand(1, self::FALL_COUNT_MAX);
        $ids = $this->findFreshAppleIds($fallCount * 3); // с запасом, чтобы перемешать
        shuffle($ids);
        $ids = array_slice($ids, 0, $fallCount);

        if (!$ids) {
            return 0;
        }

    return $this->createQueryBuilder('a')
        ->update()
        ->set('a.fall', ':now')
        ->where('a.id IN (:ids)')
        ->setParameter('now', new DateTime())
        ->setParameter('ids', $ids, ArrayParameterType::INTEGER)
        ->getQuery()
        ->execute();
    }
}
