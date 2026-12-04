<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class MilanService
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
    ) {}

    public function getHistory(): array
    {
        return [
            ['year' => '1899', 'title' => 'Club Foundation', 'text' => 'Founded on December 16, 1899 as Milan Foot-Ball and Cricket Club.'],
            ['year' => '1963', 'title' => 'First European Cup', 'text' => 'Lifted the club\'s first European Cup at Wembley with Gianni Rivera and Cesare Maldini.'],
            ['year' => '1989–1994', 'title' => 'Golden Rossoneri Era', 'text' => 'Back-to-back European crowns and Serie A dominance under Arrigo Sacchi and Fabio Capello.'],
            ['year' => '2007', 'title' => '7th Champions League', 'text' => 'Defeated Liverpool 2-1 in Athens with Filippo Inzaghi scoring twice.'],
            ['year' => '2022', 'title' => '19th Scudetto', 'text' => 'Clinched the Serie A title on the final matchday.'],
        ];
    }

    public function getLatestVideos(): array
    {
        return [
            [
                'title' => 'Latest Rossoneri Training & Matchday Clips',
                'label' => 'LATEST',
                'url' => 'https://www.youtube.com/@acmilan/videos',
                'desc' => 'Recent Milanello drills, tactical sessions, and match highlights.',
            ],
            [
                'title' => 'San Siro Nights & Derby Moments',
                'label' => 'HIGHLIGHTS',
                'url' => 'https://www.youtube.com/@acmilan/videos',
                'desc' => 'Atmosphere under the San Siro lights and key attacking sequences.',
            ],
            [
                'title' => 'Squad Spotlight: Leao, Pulisic & Maignan',
                'label' => 'SQUAD',
                'url' => 'https://www.youtube.com/@acmilan/videos',
                'desc' => 'Key saves, pace on the wing, and midfield control.',
            ],
        ];
    }

    public function getLatestApiNews(): array
    {
        $fallback = [
            ['tag' => 'News', 'title' => 'Milanello tactical preparation underway for upcoming fixture', 'date' => date('Y-m-d')],
            ['tag' => 'News', 'title' => 'Squad fitness and set-piece work emphasized ahead of matchday', 'date' => date('Y-m-d')],
            ['tag' => 'News', 'title' => 'San Siro matchday readiness and supporter updates', 'date' => date('Y-m-d')],
        ];

        try {
            $res = $this->httpClient->request(
                'GET',
                'https://www.thesportsdb.com/api/v1/json/3/eventslast.php?id=133664',
                [
                    'timeout' => 4,
                    'verify_peer' => true,
                    'verify_host' => true,
                ]
            );

            if ($res->getStatusCode() === 200) {
                $data = $res->toArray(false);
                $rows = $data['results'] ?? [];
                if (is_array($rows) && $rows !== []) {
                    $items = [];
                    foreach (array_slice(array_reverse($rows), 0, 4) as $row) {
                        $items[] = [
                            'tag' => 'API (SSL)',
                            'title' => ($row['strEvent'] ?? 'AC Milan Match') . ' (' . ($row['intHomeScore'] ?? '-') . ':' . ($row['intAwayScore'] ?? '-') . ')',
                            'date' => $row['dateEvent'] ?? date('Y-m-d'),
                        ];
                    }
                    return ['live' => true, 'items' => $items];
                }
            }
        } catch (\Throwable) {
        }

        return ['live' => false, 'items' => $fallback];
    }
}