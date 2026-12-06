<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LangueController extends AbstractController
{
    // change la langue du site (enregistrée dans la session)
    #[Route('/langue/{locale}', name: 'app_langue', requirements: ['locale' => 'fr|en'])]
    public function changer(string $locale, Request $request): Response
    {
        $request->getSession()->set('_locale', $locale);

        // on revient sur la page d'avant si on la connaît
        $pagePrecedente = $request->headers->get('referer');
        if ($pagePrecedente) {
            return $this->redirect($pagePrecedente);
        }

        return $this->redirectToRoute('app_home');
    }
}
