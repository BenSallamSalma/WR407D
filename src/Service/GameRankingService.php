<?php

namespace App\Service;

use App\Entity\Jeu;

class GameRankingService
{
    public function buildTop(array $games, \DateTimeImmutable $since, int $minReviews, array $extra = []): array
    {
        $results = [];

        foreach ($games as $game) {
            if (!$game instanceof Jeu) {
                continue;
            }

            if ($game->getDateSortie() < $since) {
                continue;
            }

            if ($game->getNbAvis() < $minReviews) {
                continue;
            }

            if (isset($extra['prix_max']) && (float) $game->getPrix() > $extra['prix_max']) {
                continue;
            }

            if (isset($extra['plateforme']) && $extra['plateforme'] !== null) {
                if ($game->getPlateforme() !== $extra['plateforme']) {
                    continue;
                }
            }

            $results[] = $game;
        }

        usort($results, function (Jeu $a, Jeu $b) {
            if ($a->getNote() === $b->getNote()) {
                return $b->getNbAvis() <=> $a->getNbAvis();
            }

            return $b->getNote() <=> $a->getNote();
        });

        return $results;
    }
}