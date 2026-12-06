<?php

namespace App\Controller\Admin;

use App\Entity\Evenement;
use App\Form\EvenementType;
use App\Repository\EvenementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

// tout ce contrôleur est réservé aux admins (le super admin hérite de ROLE_ADMIN)
#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/evenement')]
final class EvenementAdminController extends AbstractController
{
    #[Route('', name: 'app_admin_evenement_index', methods: ['GET'])]
    public function index(EvenementRepository $evenementRepository): Response
    {
        return $this->render('admin/evenement/index.html.twig', [
            'evenements' => $evenementRepository->findBy([], ['dateEvenement' => 'DESC']),
        ]);
    }

    #[Route('/nouveau', name: 'app_admin_evenement_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, SluggerInterface $slugger): Response
    {
        $evenement = new Evenement();
        $form = $this->createForm(EvenementType::class, $evenement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile $fichier */
            $fichier = $form->get('afficheFichier')->getData();
            $evenement->setAffiche($this->uploaderAffiche($fichier, $slugger));

            $em->persist($evenement);
            $em->flush();

            $this->addFlash('success', 'L\'événement a bien été ajouté.');

            return $this->redirectToRoute('app_admin_evenement_index');
        }

        if ($form->isSubmitted()) {
            $this->addFlash('danger', 'L\'événement n\'a pas pu être ajouté, vérifiez le formulaire.');
        }

        return $this->render('admin/evenement/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/modifier', name: 'app_admin_evenement_edit', methods: ['GET', 'POST'])]
    public function edit(Evenement $evenement, Request $request, EntityManagerInterface $em, SluggerInterface $slugger): Response
    {
        // à la modification l'affiche n'est pas obligatoire (on garde l'ancienne)
        $form = $this->createForm(EvenementType::class, $evenement, ['affiche_obligatoire' => false]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile|null $fichier */
            $fichier = $form->get('afficheFichier')->getData();

            if ($fichier) {
                // on supprime l'ancienne affiche avant de mettre la nouvelle
                $ancienneAffiche = $evenement->getAffiche();
                if ($ancienneAffiche && file_exists($this->getParameter('affiches_directory').'/'.$ancienneAffiche)) {
                    unlink($this->getParameter('affiches_directory').'/'.$ancienneAffiche);
                }
                $evenement->setAffiche($this->uploaderAffiche($fichier, $slugger));
            }

            $em->flush();

            $this->addFlash('success', 'L\'événement a bien été modifié.');

            return $this->redirectToRoute('app_evenement_show', ['id' => $evenement->getId()]);
        }

        if ($form->isSubmitted()) {
            $this->addFlash('danger', 'L\'événement n\'a pas pu être modifié, vérifiez le formulaire.');
        }

        return $this->render('admin/evenement/edit.html.twig', [
            'evenement' => $evenement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'app_admin_evenement_delete', methods: ['POST'])]
    public function delete(Evenement $evenement, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$evenement->getId(), $request->getPayload()->getString('_token'))) {
            // l'affiche est supprimée du serveur par le PostRemove dans l'entité Evenement
            $em->remove($evenement);
            $em->flush();
            $this->addFlash('success', 'L\'événement a bien été supprimé.');
        } else {
            $this->addFlash('danger', 'Jeton de sécurité invalide, l\'événement n\'a pas été supprimé.');
        }

        return $this->redirectToRoute('app_admin_evenement_index');
    }

    // déplace le fichier dans le dossier des affiches avec un nom unique et retourne ce nom
    private function uploaderAffiche(UploadedFile $fichier, SluggerInterface $slugger): string
    {
        $nomOriginal = pathinfo($fichier->getClientOriginalName(), PATHINFO_FILENAME);
        $nouveauNom = $slugger->slug($nomOriginal).'-'.uniqid().'.'.$fichier->guessExtension();

        $fichier->move($this->getParameter('affiches_directory'), $nouveauNom);

        return $nouveauNom;
    }
}
