<?php

namespace App\Repository;

use App\Entity\Categorie;
use App\Entity\Evenement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Evenement>
 */
class EvenementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Evenement::class);
    }

    /**
     * Événements à venir (date pas encore passée), du plus proche au plus lointain.
     * Si une catégorie est donnée, on filtre dessus.
     *
     * @return Evenement[]
     */
    public function findAVenir(?Categorie $categorie = null): array
    {
        $qb = $this->createQueryBuilder('e')
            ->andWhere('e.dateEvenement > :maintenant')
            ->setParameter('maintenant', new \DateTimeImmutable())
            ->orderBy('e.dateEvenement', 'ASC');

        if ($categorie) {
            $qb->andWhere('e.categorie = :categorie')
                ->setParameter('categorie', $categorie);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Requête personnalisée : les événements complets (plus aucune place restante).
     * On additionne les places des réservations non annulées.
     *
     * @return Evenement[]
     */
    public function findComplets(): array
    {
        return $this->createQueryBuilder('e')
            ->leftJoin('e.reservations', 'r', 'WITH', 'r.etat = true')
            ->groupBy('e.id')
            ->having('e.nbPlaces <= COALESCE(SUM(r.nbPlaces), 0)')
            ->orderBy('e.dateEvenement', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
