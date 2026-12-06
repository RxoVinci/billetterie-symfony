<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Entity\Reservation;
use App\Entity\Utilisateur;
use App\Form\ReservationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EvenementController extends AbstractController
{
    // fiche d'un événement : l'événement est récupéré automatiquement grâce à l'id (ParamConverter)
    #[Route('/evenement/{id}', name: 'app_evenement_show', requirements: ['id' => '\d+'])]
    public function show(Evenement $evenement, Request $request, EntityManagerInterface $em): Response
    {
        $form = null;

        // le formulaire de réservation est seulement pour les personnes connectées
        if ($this->getUser()) {
            $reservation = new Reservation();
            $form = $this->createForm(ReservationType::class, $reservation);
            $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                if ($evenement->estPasse()) {
                    $this->addFlash('danger', 'flash.reservation.passe');
                } elseif ($reservation->getNbPlaces() > $evenement->getPlacesRestantes()) {
                    // on bloque si on demande plus de places qu'il n'en reste
                    $this->addFlash('danger', 'flash.reservation.pas_assez');
                } else {
                    /** @var Utilisateur $utilisateur */
                    $utilisateur = $this->getUser();

                    // l'utilisateur connecté est attribué automatiquement à la réservation
                    $reservation->setUtilisateur($utilisateur);
                    $reservation->setEvenement($evenement);

                    $em->persist($reservation);
                    $em->flush();

                    $this->addFlash('success', 'flash.reservation.ok');

                    return $this->redirectToRoute('app_mes_reservations');
                }

                return $this->redirectToRoute('app_evenement_show', ['id' => $evenement->getId()]);
            }

            if ($form->isSubmitted()) {
                $this->addFlash('danger', 'flash.reservation.erreur');
            }
        }

        return $this->render('evenement/show.html.twig', [
            'evenement' => $evenement,
            'form' => $form,
        ]);
    }
}
