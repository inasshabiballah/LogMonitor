# LogMonitor

Application de surveillance des connexions suspectes, développée avec Laravel.

## Objectifs
- Journaliser chaque tentative de connexion (réussie ou échouée).
- Attribuer un score de risque à chaque adresse IP.
- Bloquer automatiquement les IP trop suspectes (HTTP 403).
- Permettre à un administrateur de superviser et d'agir.

## Technologies
PHP 8, Laravel, MySQL, Blade, Tailwind CSS (Breeze), PHPUnit.

## Fonctionnalités
- Authentification (Laravel Breeze) et rôles `admin` / `user`.
- Journalisation automatique via les événements `Login` et `Failed`.
- Scoring par règles configurables, avec déduplication des événements.
- Middleware de blocage avec cache de 30 secondes.
- Gestion des IP : blocage, déblocage, liste blanche, historique des actions.
- Dashboard, historique filtrable, historique des événements de score.
- Décroissance automatique des scores (commande planifiée).
- Commande de simulation sans attaque réelle.

## Architecture
```
Login / Failed (événements Laravel)
   -> Listeners (LogSuccessfulLogin, LogFailedLogin)
   -> LoginLogger  (table login_logs)
   -> RiskScorer   (tables score_events et ip_scores)
   -> Middleware BlockBlockedIps (403 si statut "blocked")
```

## Installation
```bash
git clone <url-du-depot> LogMonitor
cd LogMonitor
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
```

## Base de données
Crée une base MySQL `logmonitor`, puis dans `.env` :
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=logmonitor
DB_USERNAME=root
DB_PASSWORD=
```
```bash
php artisan migrate
php artisan db:seed --class=AdminSeeder
php artisan db:seed --class=DemoSeeder   # données de démonstration (facultatif)
php artisan serve
```

## Comptes de démonstration
| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | admin@logmonitor.test | secret~+removed! |

Ces identifiants sont réservés à l'environnement local.

## Règles de scoring
| Règle | Points |
|---|---|
| failed_login | +5 |
| unknown_account | +10 |
| unusual_hour (0h-6h) | +10 |
| empty_user_agent | +15 |
| success_after_failures | +25 |
| multiple_failures (5 échecs en 10 min) | +30 |
| multiple_accounts (3 e-mails en 10 min) | +40 |

Statuts : 0-29 normale, 30-70 surveillée, 71 et plus bloquée.
Décroissance : -10 points par heure sans événement (IP bloquées et en liste blanche exclues).
`127.0.0.1` et `::1` sont en liste blanche (`config/logmonitor.php`).

## Commandes utiles
```bash
php artisan scores:simulate        # simule une attaque sur 192.0.2.20
php artisan scores:decay           # applique la décroissance
php artisan schedule:work          # lance le planificateur en local
```

## Tests
```bash
php artisan test
```

## Limites
Le blocage agit au niveau de l'application Laravel, pas du pare-feu ni du réseau.