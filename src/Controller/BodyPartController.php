<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

class BodyPartController extends AbstractController
{
    #[Route('/bodyparts', name: 'bodyparts')]
    public function index()
    {
        $bodyParts = [
            'chest',
            'back',
            'upper arms',
            'lower arms',
            'upper legs',
            'lower legs',
            'shoulders',
            'waist'
        ];

        return $this->render('bodypart/index.html.twig', [
            'bodyParts' => $bodyParts
        ]);
    }
}
