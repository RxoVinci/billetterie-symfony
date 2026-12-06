<?php

namespace App\Controller\Admin;

use App\Entity\Categorie;
use App\Form\CategorieType;
use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/categorie')]
final class CategorieAdminController extends AbstractController
{
    #[Route('', name: 'app_admin_categorie_index', methods: ['GET'])]
    public function index(CategorieRepository $categorieRepository): Response
    {
        return $this->render('admin/categorie/index.html.twig', [
            'categories' => $categorieRepository->findBy([], ['nom' => 'ASC']),
        ]);
    }

    #[Route('/nouvelle', name: 'app_admin_categorie_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $categorie = new Categorie();
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($categorie);
            $em->flush();

            $this->addFlash('success', 'flash.categorie.ajoutee');

            return $this->redirectToRoute('app_admin_categorie_index');
        }

        if ($form->isSubmitted()) {
            $this->addFlash('danger', 'flash.categorie.erreur');
        }

        return $this->render('admin/categorie/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/modifier', name: 'app_admin_categorie_edit', methods: ['GET', 'POST'])]
    public function edit(Categorie $categorie, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'flash.categorie.modifiee');

            return $this->redirectToRoute('app_admin_categorie_index');
        }

        if ($form->isSubmitted()) {
            $this->addFlash('danger', 'flash.categorie.erreur');
        }

        return $this->render('admin/categorie/edit.html.twig', [
            'categorie' => $categorie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'app_admin_categorie_delete', methods: ['POST'])]
    public function delete(Categorie $categorie, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('delete'.$categorie->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('danger', 'flash.csrf_invalide');
        } elseif (count($categorie->getEvenements()) > 0) {
            // on ne supprime pas une catégorie qui contient encore des événements
            $this->addFlash('danger', 'flash.categorie.non_vide');
        } else {
            $em->remove($categorie);
            $em->flush();
            $this->addFlash('success', 'flash.categorie.supprimee');
        }

        return $this->redirectToRoute('app_admin_categorie_index');
    }
}
