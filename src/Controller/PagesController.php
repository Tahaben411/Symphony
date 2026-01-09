<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PagesController extends AbstractController
{
    #[Route('/mentions-legales', name: 'mentions')]
    public function mentions(): Response
    {
        return $this->render('pages/simple.html.twig', [
            'title' => 'Mentions légales',
        ]);
    }

    #[Route('/cgu', name: 'cgu')]
    public function cgu(): Response
    {
        return $this->render('pages/simple.html.twig', [
            'title' => 'CGU',
        ]);
    }

    #[Route('/politique-confidentialite', name: 'politique')]
    public function politique(): Response
    {
        return $this->render('pages/simple.html.twig', [
            'title' => 'Politique de confidentialité',
        ]);
    }

    #[Route('/qui-sommes-nous', name: 'qsn')]
    public function qsn(): Response
    {
        return $this->render('pages/simple.html.twig', [
            'title' => 'Qui sommes-nous',
        ]);
    }
}
