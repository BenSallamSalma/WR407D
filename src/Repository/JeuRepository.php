<?php

namespace App\Repository;

use App\Entity\Jeu;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class JeuRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Jeu::class);
    }

    public function findTop(int $limit = 10): array
    {
        return $this->createQueryBuilder('j')
            ->andWhere('j.nbAvis >= :minReviews')
            ->setParameter('minReviews', 20)
            ->orderBy('j.note', 'DESC')
            ->addOrderBy('j.nbAvis', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function findTrending(\DateTimeImmutable $since, int $minReviews, array $extra = []): array
    {
        $qb = $this->createQueryBuilder('j')
            ->andWhere('j.dateSortie >= :since')
            ->andWhere('j.nbAvis >= :minReviews')
            ->setParameter('since', $since)
            ->setParameter('minReviews', $minReviews);

        if (($extra['type'] ?? null) === 'plateforme' && !empty($extra['plateforme'])) {
            $qb->andWhere('j.plateforme = :plateforme')
                ->setParameter('plateforme', $extra['plateforme']);
        }

        return $qb
            ->orderBy('j.note', 'DESC')
            ->addOrderBy('j.nbAvis', 'DESC')
            ->getQuery()
            ->getResult();
    }
}