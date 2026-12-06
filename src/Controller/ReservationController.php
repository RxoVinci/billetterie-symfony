<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class ReservationController extends AbstractController
{
    #[Route('/mes-reservations', name: 'app_mes_reservations')]
    public function mesReservations(ReservationRepository $reservationRepository): Response
    {
        // seulement les réservations de l'utilisateur connecté, les plus récentes en premier
        $reservations = $reservationRepository->findBy(
            ['utilisateur' => $this->getUser()],
            ['dateReservation' => 'DESC']
        );

        return $this->render('reservation/index.html.twig', [
            'reservations' => $reservations,
        ]);
    }

    #[Route('/reservation/{id}/annuler', name: 'app_reservation_annuler', methods: ['POST'])]
    public function annuler(Reservation $reservation, Request $request, EntityManagerInterface $em): Response
    {
        // on ne peut annuler que ses propres réservations
        if ($reservation->getUtilisateur() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        // vérification du jeton CSRF
        if (!$this->isCsrfTokenValid('annuler'.$reservation->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('danger', 'Jeton de sécurité invalide, l\'annulation n\'a pas été faite.');

            return $this->redirectToRoute('app_mes_reservations');
        }

        if (!$reservation->isEtat() || $reservation->getEvenement()->estPasse()) {
            $this->addFlash('danger', 'Cette réservation ne peut plus être annulée.');
        } else {
            $reservation->setEtat(false);
            $em->flush();
            $this->addFlash('success', 'Votre réservation a bien été annulée.');
        }

        return $this->redirectToRoute('app_mes_reservations');
    }
}
