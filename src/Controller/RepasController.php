<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class RepasController extends AbstractController
{
    #[Route('/repas', name: 'repas')]
    public function index(): Response
    {
        $repas = [
            [
                'nom' => 'Poulet grillé + riz',
                'description' => 'Repas riche en protéines',
                'calories' => 650,
                'type' => 'Déjeuner'
            ],
            [
                'nom' => 'Omelette aux légumes',
                'description' => 'Œufs, légumes frais',
                'calories' => 400,
                'type' => 'Petit-déjeuner'
            ],
            [
                'nom' => 'Saumon + quinoa',
                'description' => 'Riche en oméga-3',
                'calories' => 550,
                'type' => 'Dîner'
            ]
        ];

        return $this->render('repas/index.html.twig', [
            'repas' => $repas
        ]);
    }
}
