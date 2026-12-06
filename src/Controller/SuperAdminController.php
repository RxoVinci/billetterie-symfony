<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Repository\EvenementRepository;
use App\Repository\ReservationRepository;
use App\Repository\UtilisateurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

// pages réservées au super admin
#[IsGranted('ROLE_SUPER_ADMIN')]
#[Route('/super-admin')]
final class SuperAdminController extends AbstractController
{
    #[Route('', name: 'app_super_admin')]
    public function index(EvenementRepository $evenementRepository): Response
    {
        return $this->render('super_admin/index.html.twig', [
            'evenements' => $evenementRepository->findBy([], ['dateEvenement' => 'ASC']),
        ]);
    }

    #[Route('/complets', name: 'app_super_admin_complets')]
    public function complets(EvenementRepository $evenementRepository): Response
    {
        return $this->render('super_admin/complets.html.twig', [
            'evenements' => $evenementRepository->findComplets(),
        ]);
    }

    #[Route('/evenement/{id}/reservations', name: 'app_super_admin_reservations', requirements: ['id' => '\d+'])]
    public function reservations(Evenement $evenement, ReservationRepository $reservationRepository): Response
    {
        return $this->render('super_admin/reservations.html.twig', [
            'evenement' => $evenement,
            'reservations' => $reservationRepository->findParEvenement($evenement),
        ]);
    }

    #[Route('/inscrits-aujourdhui', name: 'app_super_admin_inscrits')]
    public function inscrits(UtilisateurRepository $utilisateurRepository): Response
    {
        return $this->render('super_admin/inscrits.html.twig', [
            'utilisateurs' => $utilisateurRepository->findInscritsAujourdhui(),
        ]);
    }
}
