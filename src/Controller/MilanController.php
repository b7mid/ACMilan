<?php

namespace App\Controller;

use App\Repository\JoueurRepository;
use App\Repository\TeamRepository;
use App\Service\MilanService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

class MilanController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        TeamRepository $teamRepository,
        JoueurRepository $joueurRepository,
        MilanService $milanService,
        CsrfTokenManagerInterface $csrfTokenManager,
    ): Response {
        $notes = $request->getSession()->get('milan_news_notes', []);

        if ($request->isMethod('POST')) {
            $token = (string) $request->request->get('_csrf_token', '');
            if (!$csrfTokenManager->isTokenValid(new CsrfToken('milan_news_form', $token))) {
                $this->addFlash('danger', 'Invalid CSRF token.');
                return $this->redirectToRoute('app_home');
            }

            $headline = trim((string) $request->request->get('headline', ''));
            if ($headline !== '') {
                array_unshift($notes, [
                    'tag' => 'News',
                    'title' => $headline,
                    'date' => date('Y-m-d'),
                ]);
                $request->getSession()->set('milan_news_notes', $notes);
                $this->addFlash('success', 'News update added.');
            }

            return $this->redirectToRoute('app_home');
        }

        $response = $this->render('milan/hub.html.twig', [
            'teams' => $teamRepository->findAll(),
            'joueurs' => $joueurRepository->findAll(),
            'history' => $milanService->getHistory(),
            'videos' => $milanService->getLatestVideos(),
            'apiNews' => $milanService->getLatestApiNews(),
            'notes' => $notes,
        ]);

        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        return $response;
    }
}