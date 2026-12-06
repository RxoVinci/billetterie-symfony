<?php

namespace App\Controller;

use App\Repository\CategorieRepository;
use App\Repository\EvenementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(Request $request, EvenementRepository $evenementRepository, CategorieRepository $categorieRepository): Response
    {
        // filtre par catégorie avec ?categorie=id dans l'url
        $categorieChoisie = null;
        $idCategorie = $request->query->getInt('categorie');
        if ($idCategorie > 0) {
            $categorieChoisie = $categorieRepository->find($idCategorie);
        }

        return $this->render('home/index.html.twig', [
            'evenements' => $evenementRepository->findAVenir($categorieChoisie),
            'categories' => $categorieRepository->findBy([], ['nom' => 'ASC']),
            'categorieChoisie' => $categorieChoisie,
        ]);
    }
}
