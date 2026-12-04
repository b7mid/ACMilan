<?php

namespace App\Controller;

use App\Service\MilanDataService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

class HubPagesController extends AbstractController
{
    public function __construct(
        private readonly MilanDataService $data,
    ) {}

    private function page(string $view, array $params = []): Response
    {
        $response = $this->render($view, ['milanLogo' => MilanDataService::CREST] + $params);
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        return $response;
    }

    #[Route('/', name: 'milan_home', methods: ['GET'])]
    public function home(): Response
    {
        $squad = $this->data->getPlayersSplit();
        return $this->page('pages/home.html.twig', [
            'startersCount' => count($squad['starters']),
            'benchersCount' => count($squad['benchers']),
        ]);
    }

    #[Route('/players', name: 'milan_players', methods: ['GET'])]
    public function players(): Response
    {
        return $this->page('pages/players.html.twig', ['squad' => $this->data->getPlayersSplit()]);
    }

    #[Route('/tactics-amorim', name: 'milan_amorim', methods: ['GET'])]
    public function amorim(): Response
    {
        return $this->page('pages/amorim.html.twig', ['tactics' => $this->data->getAmorimTactics()]);
    }

    #[Route('/project-cardinale-krusche', name: 'milan_project', methods: ['GET'])]
    public function project(): Response
    {
        return $this->page('pages/project.html.twig', ['project' => $this->data->getCardinaleKruscheProject()]);
    }

    #[Route('/last-games', name: 'milan_last_games', methods: ['GET'])]
    public function lastGames(Request $request): Response
    {
        $games = $this->data->getLastGames();
        $slug = (string) $request->query->get('game', $games[0]['slug']);
        $selected = array_find($games, static fn(array $g): bool => $g['slug'] === $slug) ?? $games[0];

        return $this->page('pages/last_games.html.twig', [
            'games' => $games,
            'selectedGame' => $selected,
        ]);
    }

    #[Route('/history', name: 'milan_history', methods: ['GET'])]
    public function history(): Response
    {
        return $this->page('pages/history.html.twig', ['milestones' => $this->data->getHistory()]);
    }

    #[Route('/news', name: 'milan_news', methods: ['GET', 'POST'])]
    public function news(Request $request, CsrfTokenManagerInterface $csrf): Response
    {
        $posts = $request->getSession()->get('milan_news_posts', []);

        if ($request->isMethod('POST')) {
            $token = (string) $request->request->get('_csrf_token', '');
            if (!$csrf->isTokenValid(new CsrfToken('milan_news_post', $token))) {
                $this->addFlash('danger', 'Invalid CSRF token.');
                return $this->redirectToRoute('milan_news');
            }

            $headline = trim((string) $request->request->get('headline', ''));
            if ($headline !== '') {
                array_unshift($posts, ['tag' => 'Update', 'title' => $headline, 'date' => date('Y-m-d')]);
                $request->getSession()->set('milan_news_posts', $posts);
                $this->addFlash('success', 'News item added.');
            }

            return $this->redirectToRoute('milan_news');
        }

        return $this->page('pages/news.html.twig', ['feed' => $this->data->getLatestNews(), 'posts' => $posts]);
    }

    #[Route('/next-five', name: 'milan_next_five', methods: ['GET'])]
    public function nextTen(): Response
    {
        return $this->page('pages/next_five.html.twig', ['fixtures' => $this->data->getNextTenAnalysis()]);
    }

    #[Route('/videos', name: 'milan_videos', methods: ['GET'])]
    public function videos(): Response
    {
        return $this->page('pages/videos.html.twig', ['videos' => $this->data->getLatestVideos()]);
    }
}