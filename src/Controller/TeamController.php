<?php

namespace App\Controller;

use App\Entity\Team;
use App\Form\TeamType;
use App\Repository\TeamRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/teams')]
class TeamController extends AbstractController
{
    #[Route('', name: 'team_index', methods: ['GET'])]
    public function index(TeamRepository $teamRepository): Response
    {
        return $this->render('team/index.html.twig', [
            'teams' => $teamRepository->findAll(),
        ]);
    }

    #[Route('/add', name: 'team_addE', methods: ['GET', 'POST'])]
    public function addE(Request $request, EntityManagerInterface $em): Response
    {
        $team = new Team();
        $form = $this->createForm(TeamType::class, $team);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($team);
            $em->flush();
            $this->addFlash('success', 'Equipe ajoutee avec succes.');

            return $this->redirectToRoute('team_index');
        }

        return $this->render('team/form.html.twig', [
            'form' => $form->createView(),
            'page_title' => 'Ajouter une Equipe',
        ]);
    }

    #[Route('/{id}/edit', name: 'team_editAll', methods: ['GET', 'POST'])]
    public function editAll(Team $team, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(TeamType::class, $team);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('info', 'Equipe mise a jour.');

            return $this->redirectToRoute('team_index');
        }

        return $this->render('team/form.html.twig', [
            'form' => $form->createView(),
            'page_title' => 'Modifier l\'equipe : ' . $team->getNomEquipe(),
        ]);
    }

    #[Route('/{id}/delete', name: 'team_delete', methods: ['POST'])]
    public function delete(Team $team, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete_team_' . $team->getId(), (string) $request->request->get('_token'))) {
            $em->remove($team);
            $em->flush();
            $this->addFlash('warning', 'Equipe supprimee.');
        }

        return $this->redirectToRoute('team_index');
    }
}
