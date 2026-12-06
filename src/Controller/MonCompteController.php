<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\ProfilType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class MonCompteController extends AbstractController
{
    #[Route('/mon-compte', name: 'app_mon_compte')]
    public function index(Request $request, EntityManagerInterface $em, Security $security): Response
    {
        /** @var Utilisateur $utilisateur */
        $utilisateur = $this->getUser();

        $form = $this->createForm(ProfilType::class, $utilisateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            // on reconnecte l'utilisateur au cas où il a changé son email (c'est son identifiant)
            $security->login($utilisateur, 'form_login', 'main');

            $this->addFlash('success', 'flash.compte.ok');

            return $this->redirectToRoute('app_mon_compte');
        }

        if ($form->isSubmitted()) {
            // si le formulaire n'est pas valide on recharge l'utilisateur depuis la base
            // pour ne pas garder les mauvaises valeurs dans la session
            $em->refresh($utilisateur);
            $this->addFlash('danger', 'flash.compte.erreur');
        }

        return $this->render('mon_compte/index.html.twig', [
            'form' => $form,
        ]);
    }
}
