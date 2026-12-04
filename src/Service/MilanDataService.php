<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class MilanDataService
{
    public const CREST = 'https://ssl.gstatic.com/onebox/media/sports/logos/optimized/0E1JciuKLW0EbG48I5cFRQ_500x500.png';

    public function __construct(
        private readonly HttpClientInterface $http,
    ) {}

    private function fetchJson(string $url): array
    {
        try {
            $res = $this->http->request('GET', $url, [
                'timeout' => 4,
                'verify_peer' => true,
                'verify_host' => true,
            ]);
            return $res->getStatusCode() === 200 ? $res->toArray(false) : [];
        } catch (\Throwable) {
            return [];
        }
    }

    public function getPlayersSplit(): array
    {
        $excluded = ['theo hernandez', 'tijjani reijnders'];

        $starters = [
            ['number' => '16', 'name' => 'Mike Maignan', 'pos' => 'Goalkeeper', 'nat' => 'France', 'pic' => self::CREST],
            ['number' => '23', 'name' => 'Fikayo Tomori', 'pos' => 'Defender', 'nat' => 'England', 'pic' => self::CREST],
            ['number' => '46', 'name' => 'Matteo Gabbia', 'pos' => 'Defender', 'nat' => 'Italy', 'pic' => self::CREST],
            ['number' => '31', 'name' => 'Strahinja Pavlovic', 'pos' => 'Defender', 'nat' => 'Serbia', 'pic' => self::CREST],
            ['number' => '2', 'name' => 'Pervis Estupinan', 'pos' => 'Defender', 'nat' => 'Ecuador', 'pic' => self::CREST],
            ['number' => '12', 'name' => 'Adrien Rabiot', 'pos' => 'Midfielder', 'nat' => 'France', 'pic' => self::CREST],
            ['number' => '14', 'name' => 'Luka Modric', 'pos' => 'Midfielder', 'nat' => 'Croatia', 'pic' => self::CREST],
            ['number' => '11', 'name' => 'Christian Pulisic', 'pos' => 'Midfielder / Attacker', 'nat' => 'USA', 'pic' => self::CREST],
            ['number' => '70', 'name' => 'Alphadjo Cisse', 'pos' => 'Midfielder', 'nat' => 'Italy', 'pic' => self::CREST],
            ['number' => '9', 'name' => 'Goncalo Ramos', 'pos' => 'Forward', 'nat' => 'Portugal', 'pic' => self::CREST],
            ['number' => '21', 'name' => 'Samuel Chukwueze', 'pos' => 'Forward', 'nat' => 'Nigeria', 'pic' => self::CREST],
        ];

        $benchers = [
            ['number' => '1', 'name' => 'Pietro Terracciano', 'pos' => 'Goalkeeper', 'nat' => 'Italy', 'pic' => self::CREST],
            ['number' => '5', 'name' => 'Koni De Winter', 'pos' => 'Defender', 'nat' => 'Belgium', 'pic' => self::CREST],
            ['number' => '8', 'name' => 'Ruben Loftus-Cheek', 'pos' => 'Midfielder', 'nat' => 'England', 'pic' => self::CREST],
            ['number' => '30', 'name' => 'Ardon Jashari', 'pos' => 'Midfielder', 'nat' => 'Switzerland', 'pic' => self::CREST],
            ['number' => '20', 'name' => 'Omari Hutchinson', 'pos' => 'Forward', 'nat' => 'Jamaica', 'pic' => self::CREST],
            ['number' => '73', 'name' => 'Francesco Camarda', 'pos' => 'Forward', 'nat' => 'Italy', 'pic' => self::CREST],
        ];

        $apiPlayers = $this->fetchJson('https://www.thesportsdb.com/api/v1/json/3/lookup_all_players.php?id=133664')['player'] ?? [];
        if (!is_array($apiPlayers) || $apiPlayers === []) {
            return ['live' => false, 'starters' => $starters, 'benchers' => $benchers];
        }

        $filtered = [];
        foreach ($apiPlayers as $p) {
            $name = (string) ($p['strPlayer'] ?? '');
            if ($name === '' || in_array(mb_strtolower($name), $excluded, true)) {
                continue;
            }
            $filtered[] = [
                'number' => $p['strNumber'] ?: '-',
                'name' => $name,
                'pos' => $p['strPosition'] ?? 'Squad',
                'nat' => $p['strNationality'] ?? 'International',
                'pic' => !empty($p['strThumb']) ? $p['strThumb'] : self::CREST,
            ];
            if (count($filtered) >= 18) {
                break;
            }
        }

        if ($filtered === []) {
            return ['live' => false, 'starters' => $starters, 'benchers' => $benchers];
        }

        return [
            'live' => true,
            'starters' => array_slice($filtered, 0, 11),
            'benchers' => array_slice($filtered, 11),
        ];
    }

    public function getLatestNews(): array
    {
        $fallback = [
            ['tag' => 'Club', 'title' => 'AC Milan announces Markus Krösche as CEO of Football', 'date' => '2026-12-01'],
            ['tag' => 'Serie A', 'title' => 'AC Milan defeats Cagliari 1–0 away; Rabiot named MVP', 'date' => '2026-12-01'],
            ['tag' => 'Schedule', 'title' => 'December fixtures underway ahead of Parma at San Siro', 'date' => '2026-12-01'],
            ['tag' => 'Sponsor', 'title' => 'AC Milan and Banco BPM renew long-standing partnership', 'date' => '2026-12-03'],
        ];

        $events = $this->fetchJson('https://www.thesportsdb.com/api/v1/json/3/eventslast.php?id=133664')['results'] ?? [];
        if (is_array($events) && $events !== []) {
            $items = array_map(static fn(array $r): array => [
                'tag' => 'API Live',
                'title' => ($r['strEvent'] ?? 'AC Milan Match') . ' (' . ($r['intHomeScore'] ?? '-') . ':' . ($r['intAwayScore'] ?? '-') . ')',
                'date' => $r['dateEvent'] ?? date('Y-m-d'),
            ], array_slice(array_reverse($events), 0, 5));

            return ['live' => true, 'items' => array_merge($items, $fallback)];
        }

        return ['live' => false, 'items' => $fallback];
    }

    public function getAmorimTactics(): array
    {
        return [
            'system' => '3-4-2-1 Fluid Back-Three',
            'summary' => 'Back-three build-up, high wingbacks, and two inside attackers operating between lines.',
            'metrics' => [
                ['label' => 'Build-Up', 'value' => '3 + 2 Pivot'],
                ['label' => 'Pressing', 'value' => 'High / Touchline Trap'],
                ['label' => 'Attack Focus', 'value' => 'Half-Space Overloads'],
                ['label' => 'Rest Defense', 'value' => '3 CBs + Holding Mid'],
            ],
            'phases' => [
                ['phase' => 'Build-Up', 'detail' => 'Wide center-backs step up while wingbacks stretch width to open vertical passes.'],
                ['phase' => 'Final Third', 'detail' => 'Inside forwards link centrally to release wingbacks and box runners.'],
                ['phase' => 'Out of Possession', 'detail' => 'Compact mid/high block forces opponents wide and triggers coordinated pressing traps.'],
            ],
        ];
    }

    public function getCardinaleKruscheProject(): array
    {
        return [
            'headline' => 'Cardinale & Krusche Project',
            'intro' => 'RedBird ownership strategy paired with football methodology focused on sustainability and competitiveness.',
            'pillars' => [
                ['title' => 'Gerry Cardinale', 'detail' => 'Long-term ownership vision, data-driven decisions, and commercial/stadium growth.'],
                ['title' => 'Markus Krusche', 'detail' => 'Structured football operations, recruitment alignment, and player progression.'],
                ['title' => 'Squad Strategy', 'detail' => 'Balanced squad depth, smart contract discipline, and youth pathways.'],
                ['title' => 'Rossoneri Identity', 'detail' => 'Preserving Milan\'s winning heritage while expanding global reach.'],
            ],
        ];
    }

    public function getLastGames(): array
    {
        return [
            [
                'slug' => 'cagliari-milan-2026-11-30',
                'title' => 'Cagliari Calcio 0–1 AC Milan',
                'result' => 'W 1-0',
                'competition' => 'Serie A (MD13)',
                'date' => 'Nov 30, 2026',
                'pic' => 'https://ssl.gstatic.com/onebox/media/sports/logos/optimized/e9XfySyGdfyJ4UzEkYwENw_500x500.png',
                'tactics' => 'Compact away defensive shape and clean-sheet control at Unipol Domus.',
                'stats' => ['Scoreline' => '0 - 1', 'Venue' => 'Unipol Domus', 'Result' => 'Away Win', 'Clean Sheet' => 'Yes'],
                'interviews' => ['Away clean sheet in Cagliari keeps Milan right in the Serie A top-four race.'],
            ],
            [
                'slug' => 'olympiacos-milan-2026-11-26',
                'title' => 'Olympiacos F.C. 2–4 AC Milan',
                'result' => 'W 4-2',
                'competition' => 'Europa League (MD5)',
                'date' => 'Nov 26, 2026',
                'pic' => 'https://ssl.gstatic.com/onebox/media/sports/logos/FqnQ9nu7UDiSgnXKohdIgg_500x500.png',
                'tactics' => 'Direct vertical attacks and four goals on the road in Piraeus.',
                'stats' => ['Scoreline' => '2 - 4', 'Venue' => 'Karaiskakis Stadium', 'Result' => 'Away Win', 'Goals' => '4'],
                'interviews' => ['Four away goals in Europe highlighted strong attacking efficiency.'],
            ],
            [
                'slug' => 'milan-frosinone-2026-11-22',
                'title' => 'AC Milan 5–1 Frosinone Calcio',
                'result' => 'W 5-1',
                'competition' => 'Serie A (MD12)',
                'date' => 'Nov 22, 2026',
                'pic' => 'https://ssl.gstatic.com/onebox/media/sports/logos/optimized/_J6w-PL2RjW-fRR-D7Dl-w_500x500.png',
                'tactics' => 'High-tempo San Siro attack with wide overloads and clinical finishing.',
                'stats' => ['Scoreline' => '5 - 1', 'Venue' => 'San Siro', 'Result' => 'Home Win', 'Goal Diff' => '+4'],
                'interviews' => ['Five goals at San Siro underscored fluid movement in the final third.'],
            ],
            [
                'slug' => 'genoa-milan-2026-11-08',
                'title' => 'Genoa CFC 1–2 AC Milan',
                'result' => 'W 2-1',
                'competition' => 'Serie A (MD11)',
                'date' => 'Nov 8, 2026',
                'pic' => 'https://ssl.gstatic.com/onebox/media/sports/logos/optimized/85QkdgIOpAt-_EuQ9mKTPg_500x500.png',
                'tactics' => 'Composed away response in Genoa after a midweek setback.',
                'stats' => ['Scoreline' => '1 - 2', 'Venue' => 'Luigi Ferraris', 'Result' => 'Away Win', 'Points' => '3'],
                'interviews' => ['Strong mentality to bounce back away from home in Serie A.'],
            ],
            [
                'slug' => 'milan-ferencvaros-2026-11-05',
                'title' => 'AC Milan 0–2 Ferencvárosi TC',
                'result' => 'L 0-2',
                'competition' => 'Europa League (MD4)',
                'date' => 'Nov 5, 2026',
                'pic' => 'https://ssl.gstatic.com/onebox/media/sports/logos/optimized/LrmKpl-VKgGyE5F3HK7Quw_500x500.png',
                'tactics' => 'Punished on transitions at San Siro despite heavy territorial ball.',
                'stats' => ['Scoreline' => '0 - 2', 'Venue' => 'San Siro', 'Result' => 'Home Loss', 'Goals' => '0'],
                'interviews' => ['Difficult European night at home that prompted a quick response in the league.'],
            ],
        ];
    }

    public function getNextTenAnalysis(): array
    {
        return [
            ['match' => 'AC Milan vs. Parma Calcio 1913', 'comp' => 'Serie A (MD14) — San Siro • Dec 6, 2026 (20:45 CET)', 'tier' => 'Easy–Moderate', 'score' => 3.5, 'pct' => 35, 'pic' => 'https://ssl.gstatic.com/onebox/media/sports/logos/optimized/Pr7ZXZlx34eEXdUMTkLvkw_500x500.png', 'note' => 'San Siro home advantage supports early control and structured build-up.'],
            ['match' => 'AC Milan vs. Sunderland A.F.C.', 'comp' => 'Europa League (MD6) — San Siro • Dec 10, 2026 (21:00 CET)', 'tier' => 'Moderate', 'score' => 5.0, 'pct' => 50, 'pic' => 'https://ssl.gstatic.com/onebox/media/sports/logos/optimized/CQFeTfHrtxqgr3VKWtTwfA_500x500.png', 'note' => 'European group-stage match at San Siro requiring squad rotation and set-piece focus.'],
            ['match' => 'SSC Napoli vs. AC Milan', 'comp' => 'Serie A (MD15) — Stadio Maradona • Dec 13, 2026 (20:45 CET)', 'tier' => 'Hard', 'score' => 8.8, 'pct' => 88, 'pic' => 'https://ssl.gstatic.com/onebox/media/sports/logos/optimized/ueX_32AIja-hLmJSHpUuFg_500x500.png', 'note' => 'High-difficulty away trip in Naples requiring tight transition defense.'],
            ['match' => 'AC Milan vs. Como 1907', 'comp' => 'Serie A (MD16) — San Siro • Dec 19, 2026 (18:00 CET)', 'tier' => 'Moderate', 'score' => 5.2, 'pct' => 52, 'pic' => 'https://ssl.gstatic.com/onebox/media/sports/logos/13phr148I8nZgDiw1df0dQ_500x500.png', 'note' => 'Home league test requiring patience against compact blocks and counters.'],
            ['match' => 'AC Monza vs. AC Milan', 'comp' => 'Serie A (MD17) — Stadio Brianteo • Jan 2, 2027 (20:45 CET)', 'tier' => 'Moderate', 'score' => 5.5, 'pct' => 55, 'pic' => 'https://ssl.gstatic.com/onebox/media/sports/logos/optimized/g2S0HUWrWZX9hwKC87W11Q_500x500.png', 'note' => 'New Year away league fixture in Monza testing midfield control.'],
            ['match' => 'AC Milan vs. ACF Fiorentina', 'comp' => 'Serie A (MD18) — San Siro • Jan 5, 2027 (20:45 CET)', 'tier' => 'Moderate–Hard', 'score' => 6.8, 'pct' => 68, 'pic' => 'https://ssl.gstatic.com/onebox/media/sports/logos/optimized/h-HS2cEVCwMJZFSlwYeWmA_500x500.png', 'note' => 'Competitive Serie A matchup at San Siro demanding high intensity.'],
            ['match' => 'AS Roma vs. AC Milan', 'comp' => 'Serie A (MD19) — Stadio Olimpico • Jan 9, 2027 (18:00 CET)', 'tier' => 'Hard', 'score' => 8.0, 'pct' => 80, 'pic' => 'https://ssl.gstatic.com/onebox/media/sports/logos/optimized/BQdP4jUBFJfG7U_JBsFIMg_500x500.png', 'note' => 'Tough away test in Rome where defensive discipline and transitions matter.'],
            ['match' => 'AC Milan vs. AC Monza', 'comp' => 'Coppa Italia (Round of 16) — San Siro • Jan 13, 2027 (21:00 CET)', 'tier' => 'Moderate', 'score' => 5.8, 'pct' => 58, 'pic' => 'https://ssl.gstatic.com/onebox/media/sports/logos/optimized/g2S0HUWrWZX9hwKC87W11Q_500x500.png', 'note' => 'Knockout cup tie at San Siro where game management and finishing count.'],
            ['match' => 'AC Milan vs. Torino FC', 'comp' => 'Serie A (MD20) — San Siro • Jan 17, 2027 (14:00 CET)', 'tier' => 'Moderate–Hard', 'score' => 6.0, 'pct' => 60, 'pic' => 'https://ssl.gstatic.com/onebox/media/sports/logos/optimized/ovE3HSEx4GWXkW8GU7KVhA_500x500.png', 'note' => 'Physical league tie testing spacing and build-up rhythm.'],
            ['match' => 'PFC Levski Sofia vs. AC Milan', 'comp' => 'Europa League (MD7) — Sofia • Jan 21, 2027 (21:00 CET)', 'tier' => 'Easy–Moderate', 'score' => 4.2, 'pct' => 42, 'pic' => 'https://ssl.gstatic.com/onebox/media/sports/logos/optimized/N-qUcR8Qj7BHaPZFfFCKtA_500x500.png', 'note' => 'Europa League trip to Sofia with strong control potential.'],
        ];
    }

    public function getHistory(): array
    {
        return [
            ['year' => '1899', 'title' => 'Club Founding', 'text' => 'Founded on December 16, 1899 as Milan Foot-Ball and Cricket Club.'],
            ['year' => '1963', 'title' => 'First European Cup', 'text' => 'Won the club\'s first European Cup at Wembley.'],
            ['year' => '1989–1994', 'title' => 'Golden Era', 'text' => 'European crowns and Serie A titles under Sacchi and Capello.'],
            ['year' => '2007', 'title' => '7th Champions League', 'text' => 'Defeated Liverpool 2-1 in Athens.'],
            ['year' => '2022', 'title' => '19th Scudetto', 'text' => 'Won the Serie A championship.'],
        ];
    }

    public function getLatestVideos(): array
    {
        return [
            [
                'badge' => 'TRAINING',
                'title' => 'Building Up to Parma | Inside Milanello Training',
                'desc' => 'Latest Milanello training session ahead of AC Milan vs. Parma.',
                'url' => 'https://www.youtube.com/@acmilan/videos',
                'thumb' => self::CREST,
            ],
            [
                'badge' => 'LEADERSHIP',
                'title' => 'Markus Krösche | Winning Through Teamwork Interview',
                'desc' => 'AC Milan CEO of Football interview on club teamwork and project vision.',
                'url' => 'https://www.youtube.com/@acmilan/videos',
                'thumb' => self::CREST,
            ],
            [
                'badge' => 'SERIE A',
                'title' => 'Extended Highlights | Cagliari 0–1 AC Milan',
                'desc' => 'Away win in Sardinia in Serie A.',
                'url' => 'https://www.youtube.com/watch?v=qu1Am4dtc5k',
                'thumb' => 'https://ssl.gstatic.com/onebox/media/sports/videos/vita/K-K5WoR5KOJ6Waij_768x432.jpg',
            ],
            [
                'badge' => 'EUROPA LEAGUE',
                'title' => 'Highlights | Olympiacos 2–4 AC Milan',
                'desc' => 'Four-goal European away victory in Athens.',
                'url' => 'https://www.youtube.com/@acmilan/videos',
                'thumb' => self::CREST,
            ],
            [
                'badge' => 'SERIE A',
                'title' => 'Five Goals and Three Points | AC Milan 5–1 Frosinone',
                'desc' => 'San Siro attacking display with five goals in Serie A.',
                'url' => 'https://www.youtube.com/watch?v=88S0aBcQ0Bc',
                'thumb' => 'https://ssl.gstatic.com/onebox/media/sports/videos/vita/VY_0kEaX7yZXtN2A_768x432.jpg',
            ],
            [
                'badge' => 'SERIE A',
                'title' => 'Extended Highlights | Genoa 1–2 AC Milan',
                'desc' => 'Serie A away victory at Marassi.',
                'url' => 'https://www.youtube.com/watch?v=uYtOT5EUDMc',
                'thumb' => 'https://ssl.gstatic.com/onebox/media/sports/videos/vita/HemdMfckcFq26MOP_768x432.jpg',
            ],
        ];
    }
}