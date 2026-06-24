<?php

namespace App\Controller;

use App\Entity\Indicator;
use App\Form\IndicatorType;
use App\Repository\IndicatorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/indicator')]
final class IndicatorController extends AbstractController
{
    #[Route(name: 'app_indicator_index', methods: ['GET'])]
    public function index(IndicatorRepository $indicatorRepository): Response
    {
        return $this->render('indicator/index.html.twig', [
            'indicators' => $indicatorRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_indicator_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $indicator = new Indicator();
        $form = $this->createForm(IndicatorType::class, $indicator);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($indicator);
            $entityManager->flush();

            return $this->redirectToRoute('app_indicator_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('indicator/new.html.twig', [
            'indicator' => $indicator,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_indicator_show', methods: ['GET'])]
    public function show(Indicator $indicator): Response
    {
        return $this->render('indicator/show.html.twig', [
            'indicator' => $indicator,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_indicator_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Indicator $indicator, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(IndicatorType::class, $indicator);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_indicator_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('indicator/edit.html.twig', [
            'indicator' => $indicator,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_indicator_delete', methods: ['POST'])]
    public function delete(Request $request, Indicator $indicator, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$indicator->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($indicator);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_indicator_index', [], Response::HTTP_SEE_OTHER);
    }
}
