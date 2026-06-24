<?php

namespace App\Controller;

use App\Entity\Organization;
use App\Form\OrganizationType;
use App\Repository\OrganizationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;

class OrganizationController extends AbstractController
{
    #[Route('/organizations', name: 'organizations_list')]
    public function index(OrganizationRepository $organizationRepository): Response
    {
        return $this->render('organization/index.html.twig', [
            'organizations' => $organizationRepository->findAll(),
        ]);
    }

    #[Route('/organizations/new', name: 'organization_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $organization = new Organization();

        $form = $this->createForm(OrganizationType::class, $organization);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($organization);
            $em->flush();

            return $this->redirectToRoute('organizations_list');
        }

        return $this->render('organization/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/organizations/{id}/edit', name: 'organization_edit')]
    public function edit(
        Organization $organization,
        Request $request,
        EntityManagerInterface $em
    ): Response
    {
        $form = $this->createForm(OrganizationType::class, $organization);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $em->flush();

            return $this->redirectToRoute('organizations_list');
        }

        return $this->render('organization/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/organizations/{id}/delete', name: 'organization_delete')]
    public function delete(
        Organization $organization,
        EntityManagerInterface $em
    ): Response
    {
        $em->remove($organization);
    
        $em->flush();
    
        return $this->redirectToRoute('organizations_list');
    }
}
