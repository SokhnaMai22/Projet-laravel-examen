# API REST Gestion Étudiants & Cours

## Installation

1. Cloner le projet
2. Installer les dépendances :
composer install
3. Copier le fichier .env :
cp .env.example .env
4. Configurer la base de données dans .env
5. Lancer les migrations :
php artisan migrate
6. Lancer le serveur :
php artisan serve

## Endpoints

### Auth
- POST /api/v1/auth/register
- POST /api/v1/auth/login
- POST /api/v1/auth/logout
- GET  /api/v1/auth/me

### Étudiants
- GET    /api/v1/etudiants
- POST   /api/v1/etudiants
- GET    /api/v1/etudiants/{id}
- PUT    /api/v1/etudiants/{id}
- DELETE /api/v1/etudiants/{id}

### Cours
- GET    /api/v1/cours
- POST   /api/v1/cours
- GET    /api/v1/cours/{id}
- PUT    /api/v1/cours/{id}
- DELETE /api/v1/cours/{id}

### Many-to-Many
- POST /api/v1/etudiants/{id}/cours/attach
- POST /api/v1/etudiants/{id}/cours/detach
- POST /api/v1/etudiants/{id}/cours/sync

## Query params
- ?per_page= (pagination)
- ?include=cours (inclure relations)
- ?q= (recherche étudiants)
- ?professeur= (filtre cours)

## Références
- https://laravel.com/docs/12.x/eloquent-resources
- https://laravel.com/docs/12.x/testing
- https://laravel.com/docs/12.x/authentication
- https://laravel.com/docs/11.x/sanctum