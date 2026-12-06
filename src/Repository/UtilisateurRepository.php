<?php

namespace App\Repository;

use App\Entity\Utilisateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Utilisateur>
 */
class UtilisateurRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Utilisateur::class);
    }

    /**
     * Utilisateurs inscrits aujourd'hui, du plus récent au plus ancien.
     *
     * @return Utilisateur[]
     */
    public function findInscritsAujourdhui(): array
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.dateInscription >= :debutJournee')
            ->setParameter('debutJournee', new \DateTimeImmutable('today'))
            ->orderBy('u.dateInscription', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
