<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CalculatorController extends AbstractController
{
    #[Route('/calculator', name: 'calculator')]
    public function index(): Response
    {
        return $this->render('calculator/index.html.twig');
    }
}
