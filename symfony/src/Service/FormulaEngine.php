<?php

namespace App\Service;

use App\Repository\IndicatorValueRepository;
use App\Entity\Subject;
use App\Entity\Formula;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;

class FormulaEngine
{
    public function __construct(
        private IndicatorValueRepository $indicatorValueRepository
    ) {
    }

    public function calculate(Formula $formula, $subject, \DateTimeInterface $date): float
    {
        // 1. получить все аргументы формулы
        $arguments = $formula->getFormulaArguments();

        $values = [];

        foreach ($arguments as $arg) {
            $indicator = $arg->getIndicator();

            $value = $this->indicatorValueRepository
                ->findOneBy([
                    'indicator' => $indicator,
                    'subject' => $subject,
                ], ['time' => 'DESC']);

            $values[$indicator->getId()] = $value ? $value->getValue() : 0;
        }

        // 2. ПРИМЕР простой формулы (пока вручную)
        // дальше улучшим до парсера

        $revenue = $values[1] ?? 0;
        $cost = $values[2] ?? 0;
        $users = $values[3] ?? 1;

        return ($revenue - $cost) / max($users, 1);
    }

    #[Route('/formula/calc/{id}/{subjectId}')]
    public function calc(
        Formula $formula,
        Subject $subject,
        FormulaEngine $engine
    ): Response {
        $result = $engine->calculate($formula, $subject, new \DateTime());

        return new Response("Result: " . $result);
    }
}