<?php

namespace App\Controller;

use App\Repository\JeuRepository;
use App\Service\GameRankingService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class JeuController extends AbstractController
{
    #[Route('/jeux/top', name: 'app_jeux_top')]
    public function top(
        JeuRepository $jeuRepository,
        GameRankingService $gameRankingService
    ): Response {
        $top = $jeuRepository->findTop(10);

        $since = new \DateTimeImmutable('-90 days');

        $tendanceRaw = $jeuRepository->findTrending($since, 20, [
            'type' => 'plateforme',
            'plateforme' => 'PS5',
        ]);

        $tendances = $gameRankingService->buildTop(
            $tendanceRaw,
            $since,
            20,
            ['plateforme' => 'PS5']
        );

        return $this->render('jeux/top.html.twig', [
            'top' => $top,
            'tendances' => $tendances,
        ]);
    }
}