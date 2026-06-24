<?php

namespace App\Controller;

use App\Entity\IndicatorValue;
use App\Form\IndicatorValueType;
use App\Repository\IndicatorValueRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/indicator/value')]
final class IndicatorValueController extends AbstractController
{
    #[Route(name: 'app_indicator_value_index', methods: ['GET'])]
    public function index(IndicatorValueRepository $indicatorValueRepository): Response
    {
        return $this->render('indicator_value/index.html.twig', [
            'indicator_values' => $indicatorValueRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_indicator_value_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $indicatorValue = new IndicatorValue();
        $form = $this->createForm(IndicatorValueType::class, $indicatorValue);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($indicatorValue);
            $entityManager->flush();

            return $this->redirectToRoute('app_indicator_value_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('indicator_value/new.html.twig', [
            'indicator_value' => $indicatorValue,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_indicator_value_show', methods: ['GET'])]
    public function show(IndicatorValue $indicatorValue): Response
    {
        return $this->render('indicator_value/show.html.twig', [
            'indicator_value' => $indicatorValue,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_indicator_value_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, IndicatorValue $indicatorValue, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(IndicatorValueType::class, $indicatorValue);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_indicator_value_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('indicator_value/edit.html.twig', [
            'indicator_value' => $indicatorValue,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_indicator_value_delete', methods: ['POST'])]
    public function delete(Request $request, IndicatorValue $indicatorValue, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$indicatorValue->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($indicatorValue);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_indicator_value_index', [], Response::HTTP_SEE_OTHER);
    }
}
