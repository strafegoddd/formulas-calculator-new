<?php

namespace App\Controller;

use App\Entity\Formula;
use App\Entity\Subject;
use App\Form\FormulaType;
use App\Service\FormulaEngine;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;

class FormulaController extends AbstractController
{
    #[Route('/formula/calc/{id}/{subjectId}', name: 'formula_calc')]
    public function calc(
        Formula $formula,
        Subject $subject,
        FormulaEngine $engine
    ): Response {
        $result = $engine->calculate($formula, $subject, new \DateTime());

        return new Response("Result: " . $result);
    }

    #[Route('/formula/new', name: 'formula_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $formula = new Formula();

        $form = $this->createForm(FormulaType::class, $formula);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($formula);
            $em->flush();

            return $this->redirectToRoute('formula_list');
        }

        return $this->render('formula/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}