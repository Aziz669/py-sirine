<?php

namespace App\Controller;

use App\Service\ExerciseApiService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;


class ExerciseController extends AbstractController
{
    #[Route('/exercises/{bodyPart}', name: 'exercises')]
    public function index(
        string $bodyPart,
        Request $request,
        ExerciseApiService $exerciseApiService
    ): Response {
        $page = $request->query->getInt('page', 1);
        $results = $exerciseApiService->getExercisesByBodyPart($bodyPart, $page);

        return $this->render('exercise/index.html.twig', [
            'bodyPart' => $bodyPart,
            'exercises' => $results['data'] ?? [],
            'metadata' => $results['metadata'] ?? [],
            'page' => $page
        ]);
    }
}
