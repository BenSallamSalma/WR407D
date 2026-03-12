<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class ScoreExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('score', [$this, 'formatScore'], ['is_safe' => ['html']]),
        ];
    }

    public function formatScore(?float $note, int $nbAvis = 0, string $mode = 'stars'): string
    {
        if ($note === null) {
            return '<span>-</span>';
        }

        $label = $this->getLabel($note);
        $tooltip = sprintf('%.0f/20 — %d avis', $note, $nbAvis);

        if ($mode === 'stars') {
            $starsValue = round(($note / 20) * 5 * 2) / 2;
            $starsHtml = $this->renderStars($starsValue);

            return sprintf(
                '<span class="score score-%s" title="%s">%s <small>%s</small></span>',
                $label,
                htmlspecialchars($tooltip, ENT_QUOTES),
                $starsHtml,
                $label
            );
        }

        return sprintf(
            '<span class="score score-%s" title="%s">%.0f/20</span>',
            $label,
            htmlspecialchars($tooltip, ENT_QUOTES),
            $note
        );
    }

    private function getLabel(float $note): string
    {
        if ($note < 8) {
            return 'faible';
        }
        if ($note < 12) {
            return 'moyen';
        }
        if ($note < 16) {
            return 'bon';
        }

        return 'excellent';
    }

    private function renderStars(float $stars): string
    {
        $full = (int) floor($stars);
        $half = ($stars - $full) === 0.5 ? 1 : 0;
        $empty = 5 - $full - $half;

        return str_repeat('★', $full)
            . ($half ? '☆' : '')
            . str_repeat('✩', $empty);
    }
}