# Billetterie Rap - Projet Symfony 8

Plateforme de réservation de concerts (rap, pop, électro...) réalisée pour l'évaluation Symfony de l'IIM.

## Membre

- Xavier Okola (projet réalisé en individuel)

## Fonctionnalités

- Accueil : concerts à venir triés par date, filtre par catégorie
- Fiche événement : détail, places restantes, réservation (utilisateur connecté)
- Mes réservations : liste avec montant, annulation protégée par un jeton CSRF
- Mon compte : modification du nom, du prénom et de l'email
- Administration (ROLE_ADMIN) : ajout, modification et suppression des événements et des catégories, upload des affiches
- Super admin (ROLE_SUPER_ADMIN, hérite de ROLE_ADMIN) : événements complets, réservations d'un événement, inscrits du jour
- Site traduit en français et en anglais (liens FR / EN dans le menu)
- Pages d'erreur 403, 404 et 500 personnalisées

## Installation

```bash
git clone https://github.com/RxoVinci/billetterie-symfony.git
cd billetterie-symfony
composer install
```

Dupliquer le fichier `.env` en `.env.local` et y mettre les accès à la base de données, par exemple :

```
DATABASE_URL="mysql://root:root@127.0.0.1:3306/billetterie?serverVersion=8.0.44&charset=utf8mb4"
APP_SECRET=une_chaine_au_hasard
```

Puis créer la base et lancer les migrations :

```bash
php bin/console d:d:c
php bin/console d:m:m
symfony server:start
```

## Créer un compte administrateur

1. S'inscrire sur le site (page Inscription).
2. Donner le rôle voulu à ce compte (remplacer l'email) :

```bash
php bin/console dbal:run-sql "UPDATE utilisateur SET roles = JSON_ARRAY('ROLE_SUPER_ADMIN') WHERE email = 'mon@email.fr'"
```

Mettre `ROLE_ADMIN` à la place de `ROLE_SUPER_ADMIN` pour un simple admin. Se déconnecter puis se reconnecter pour que le rôle soit pris en compte.
