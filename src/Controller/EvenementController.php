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
                    $this->addFlash('danger', 'Cet événement est déjà passé, vous ne pouvez plus réserver.');
                } elseif ($reservation->getNbPlaces() > $evenement->getPlacesRestantes()) {
                    // on bloque si on demande plus de places qu'il n'en reste
                    $this->addFlash('danger', 'Il ne reste pas assez de places pour cet événement.');
                } else {
                    /** @var Utilisateur $utilisateur */
                    $utilisateur = $this->getUser();

                    // l'utilisateur connecté est attribué automatiquement à la réservation
                    $reservation->setUtilisateur($utilisateur);
                    $reservation->setEvenement($evenement);

                    $em->persist($reservation);
                    $em->flush();

                    $this->addFlash('success', 'Votre réservation a bien été enregistrée.');

                    return $this->redirectToRoute('app_mes_reservations');
                }

                return $this->redirectToRoute('app_evenement_show', ['id' => $evenement->getId()]);
            }

            if ($form->isSubmitted()) {
                $this->addFlash('danger', 'La réservation n\'a pas pu être enregistrée, vérifiez le formulaire.');
            }
        }

        return $this->render('evenement/show.html.twig', [
            'evenement' => $evenement,
            'form' => $form,
        ]);
    }
}
