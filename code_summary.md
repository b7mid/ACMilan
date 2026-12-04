# AC Milan Hub — Code Summary for Presentation

## 1. Architecture Overview
- **Framework:** Symfony 7 with Twig templates and Bootstrap 5 styling.
- **Database Usage:** Used **only** for `App\Entity\User` (`/login` and `/signup` with password hashing). Players, matches, tactics, project notes, history, and videos do **not** require database tables.
- **Service Layer (`src/Service/MilanDataService.php`):** Centralizes external API calls and structured data so controllers stay thin and easy to read.
- **Controller Layer (`src/Controller/HubPagesController.php` & `AuthController.php`):** Maps each page to its own route and Twig template.

## 2. Key Pages & Features
- **Home (`/`) & Players (`/players`):** Fetches squad players from TheSportsDB API (`verify_peer: true`, `verify_host: true`) with fallback data, split into **Starters** and **Benchers**.
- **Amorim Tactics (`/tactics-amorim`):** Explains the 3-4-2-1 back-three setup, key tactical metrics, and build-up/final-third/defensive phases.
- **Cardinale & Krusche Project (`/project-cardinale-krusche`):** Outlines ownership and football project pillars.
- **Last Games (`/last-games`):** Clickable match selector (`?game=...`) displaying each recent fixture's tactics, match stats, post-match notes, and crests.
- **Next 10 & Scale-O-Meter (`/next-five`):** Displays AC Milan's next 10 fixtures with a visual **Easy -> Hard** difficulty score and progress bar.
- **News (`/news`) & Latest Videos (`/videos`):** Combines live/fallback match feed items with a session-backed news form and a dedicated Latest Videos page.

## 3. Security Highlights
- **CSRF Protection:** Validates `_csrf_token` via `CsrfTokenManagerInterface` on `POST` actions and uses Symfony's form/login CSRF protection.
- **SSL & Transport Headers:** Enforces TLS peer/host verification on outbound `HttpClient` requests and attaches `Strict-Transport-Security`, `X-Content-Type-Options`, and `X-Frame-Options` headers on page responses.