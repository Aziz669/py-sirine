<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CompetitionController extends AbstractController
{
    #[Route('/competitions', name: 'competitions')]
    public function index(): Response
    {
        $competitions = [
            [
                'nom' => 'Bodybuilding Cup',
                'lieu' => 'Paris',
                'date' => '2026-06-15',
                'description' => 'Compétition nationale de bodybuilding'
            ],
            [
                'nom' => 'Fitness Challenge',
                'lieu' => 'Rabat',
                'date' => '2026-07-10',
                'description' => 'Challenge fitness amateur'
            ]
        ];

        return $this->render('competition/index.html.twig', [
            'competitions' => $competitions
        ]);
    }
}
