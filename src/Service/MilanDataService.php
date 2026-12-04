<?php

namespace App\Service;

final class MilanDataService
{
    public const CREST = '/images/milan-crest.svg';
    private const TEAM_ID = '133664';
    private const EXCLUDED_PLAYERS = ['theo hernandez', 'tijjani reijnders'];

    private function fetchJson(string $url, int $timeout = 4): array
    {
        $ctx = stream_context_create([
            'http' => ['timeout' => $timeout, 'header' => "User-Agent: ACMilanHub/1.0\r\n"],
            'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
        ]);
        $raw = @file_get_contents($url, false, $ctx);
        if (!is_string($raw) || $raw === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    public function getPlayersSplit(): array
    {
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

        $apiPlayers = $this->fetchJson('https://www.thesportsdb.com/api/v1/json/3/lookup_all_players.php?id=' . self::TEAM_ID)['player'] ?? [];
        if (!is_array($apiPlayers) || $apiPlayers === []) {
            return ['live' => false, 'starters' => $starters, 'benchers' => $benchers];
        }

        $filtered = [];
        foreach ($apiPlayers as $p) {
            $name = trim((string) ($p['strPlayer'] ?? ''));
            if ($name === '' || in_array(mb_strtolower($name), self::EXCLUDED_PLAYERS, true)) {
                continue;
            }
            $filtered[] = [
                'number' => ($p['strNumber'] ?? '') !== '' ? (string) $p['strNumber'] : '-',
                'name' => $name,
                'pos' => (string) ($p['strPosition'] ?? 'Squad'),
                'nat' => (string) ($p['strNationality'] ?? 'International'),
                'pic' => !empty($p['strThumb']) ? (string) $p['strThumb'] : self::CREST,
            ];
            if (count($filtered) >= 17) {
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

    public function getAmorimTactics(): array
    {
        return [
            'system' => '3-4-2-1 Tactical System',
            'summary' => 'Structured build-up, wing-back width, dual attacking midfielders, and compact rest defense.',
            'metrics' => [
                ['label' => 'Primary Shape', 'value' => '3-4-2-1', 'note' => 'Back three + double pivot + two inside forwards'],
                ['label' => 'Width & Overloads', 'value' => 'Wing-Backs', 'note' => 'Stretching flanks while number tens attack half-spaces'],
                ['label' => 'Defensive Rest', 'value' => 'Compact Block', 'note' => 'Controlled transitions and central lane protection'],
            ],
            'phases' => [
                ['phase' => 'Build-Up & Progression', 'detail' => 'Back three + double pivot create numerical superiority and progress through central or half-space lanes.'],
                ['phase' => 'Wide Overloads & Box Presence', 'detail' => 'Wing-backs stretch the pitch while the two number tens operate between the lines behind the striker.'],
                ['phase' => 'Out-of-Possession & Transitions', 'detail' => 'Compact mid-block shifting into a back five when needed, protecting central channels against counterattacks.'],
            ],
        ];
    }

    public function getCardinaleKruscheProject(): array
    {
        return [
            'headline' => 'Cardinale & Krosche — Club Project',
            'intro' => 'Football leadership, squad architecture, and long-term club growth at AC Milan under RedBird / Gerry Cardinale and CEO of Football Markus Krosche.',
            'pillars' => [
                ['title' => 'Ownership & Governance (Gerry Cardinale / RedBird)', 'detail' => 'Aligning financial sustainability, commercial partnerships, and stadium infrastructure with on-pitch competitiveness.'],
                ['title' => 'Football Operations (Markus Krosche)', 'detail' => 'Streamlining recruitment, squad balance, academy-to-first-team pathways, and data-informed decision-making.'],
                ['title' => 'Tactical & Squad Execution', 'detail' => 'Supporting a structured 3-4-2-1 system with clear wing-back width, central control, and transition speed.'],
            ],
        ];
    }

    public function getLastGames(): array
    {
        return [
            ['match' => 'Cagliari 0–1 AC Milan', 'comp' => 'Serie A', 'date' => '2026-11-30', 'pic' => self::CREST],
            ['match' => 'Olympiacos 2–4 AC Milan', 'comp' => 'Europa League', 'date' => '2026-11-26', 'pic' => self::CREST],
            ['match' => 'AC Milan 5–1 Frosinone', 'comp' => 'Serie A', 'date' => '2026-11-22', 'pic' => self::CREST],
            ['match' => 'Genoa 1–2 AC Milan', 'comp' => 'Serie A', 'date' => '2026-11-08', 'pic' => self::CREST],
            ['match' => 'AC Milan 3–0 Ferencvaros', 'comp' => 'Europa League', 'date' => '2026-11-05', 'pic' => self::CREST],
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

    public function getLatestVideos(): array
    {
        return [
            ['badge' => 'TRAINING', 'title' => 'Building Up to Parma | Inside Milanello Training', 'desc' => 'Latest Milanello training session ahead of AC Milan vs. Parma.', 'url' => 'https://www.youtube.com/@acmilan/videos', 'thumb' => self::CREST],
            ['badge' => 'LEADERSHIP', 'title' => 'Markus Krosche | Winning Through Teamwork Interview', 'desc' => 'AC Milan CEO of Football interview on club teamwork and project vision.', 'url' => 'https://www.youtube.com/@acmilan/videos', 'thumb' => self::CREST],
            ['badge' => 'SERIE A', 'title' => 'Extended Highlights | Cagliari 0–1 AC Milan', 'desc' => 'Away win in Sardinia in Serie A.', 'url' => 'https://www.youtube.com/watch?v=qu1Am4dtc5k', 'thumb' => 'https://ssl.gstatic.com/onebox/media/sports/videos/vita/K-K5WoR5KOJ6Waij_768x432.jpg'],
            ['badge' => 'EUROPA LEAGUE', 'title' => 'Highlights | Olympiacos 2–4 AC Milan', 'desc' => 'Four-goal European away victory in Athens.', 'url' => 'https://www.youtube.com/@acmilan/videos', 'thumb' => self::CREST],
            ['badge' => 'SERIE A', 'title' => 'Five Goals and Three Points | AC Milan 5–1 Frosinone', 'desc' => 'San Siro attacking display with five goals in Serie A.', 'url' => 'https://www.youtube.com/watch?v=88S0aBcQ0Bc', 'thumb' => 'https://ssl.gstatic.com/onebox/media/sports/videos/vita/VY_0kEaX7yZXtN2A_768x432.jpg'],
            ['badge' => 'SERIE A', 'title' => 'Extended Highlights | Genoa 1–2 AC Milan', 'desc' => 'Serie A away victory at Marassi.', 'url' => 'https://www.youtube.com/watch?v=uYtOT5EUDMc', 'thumb' => 'https://ssl.gstatic.com/onebox/media/sports/videos/vita/HemdMfckcFq26MOP_768x432.jpg'],
        ];
    }

    public function getLatestNews(): array
    {
        $fallback = [
            ['tag' => 'Club', 'title' => 'AC Milan announces Markus Krosche as CEO of Football', 'date' => '2026-12-01'],
            ['tag' => 'Serie A', 'title' => 'AC Milan defeats Cagliari 1–0 away; Rabiot named MVP', 'date' => '2026-12-01'],
            ['tag' => 'Schedule', 'title' => 'December fixtures underway ahead of Parma at San Siro', 'date' => '2026-12-01'],
            ['tag' => 'Sponsor', 'title' => 'AC Milan and Banco BPM renew long-standing partnership', 'date' => '2026-12-03'],
        ];

        $events = $this->fetchJson('https://www.thesportsdb.com/api/v1/json/3/eventslast.php?id=' . self::TEAM_ID)['results'] ?? [];
        if (!is_array($events) || $events === []) {
            return ['live' => false, 'items' => $fallback];
        }

        $items = array_map(static fn(array $r): array => [
            'tag' => 'API Live',
            'title' => ($r['strEvent'] ?? 'AC Milan Match') . ' (' . ($r['intHomeScore'] ?? '-') . ':' . ($r['intAwayScore'] ?? '-') . ')',
            'date' => (string) ($r['dateEvent'] ?? date('Y-m-d')),
        ], array_slice(array_reverse($events), 0, 5));

        return ['live' => true, 'items' => array_merge($items, $fallback)];
    }
}