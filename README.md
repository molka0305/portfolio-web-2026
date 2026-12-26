# My Portfolio – Portfolio personnel

## Présentation du projet

Ce projet consiste à développer un portfolio personnel dynamique dans le cadre du cours de développement Web à l'Université SESAME, pour l'année universitaire 2026-2027.

Il permet de présenter mon parcours académique, mes projets et mes informations de contact à travers une interface simple et responsive.

## Technologies utilisées

- HTML5
- CSS3
- PHP
- MySQL
- PDO
- JavaScript
- XAMPP

## Fonctionnalités

### Partie publique
- Page d'accueil avec présentation personnelle.
- Affichage du parcours académique.
- Présentation des projets réalisés.
- Filtrage des projets par type : académique ou individuel.
- Formulaire de contact avec enregistrement des messages dans la base de données.

### Partie administrateur
- Authentification administrateur.
- Tableau de bord.
- Ajout, modification et suppression des projets (CRUD).
- Consultation et suppression des messages reçus.
- Déconnexion sécurisée.

## Structure du projet

```text
portfolio/
│
├── config/
│   ├── connexion.php
│   └── settings.php
│
├── css/
│   └── style.css
│
├── functions/
│   └── portfolio.php
│
├── image/
│   └── profile3.jpeg
│
├── includes/
│   ├── footer.php
│   ├── header.php
│   ├── navbar.php
│   └── protection.php
│
├── sql/
│   └── portfolio.sql
│
├── admin.php
├── contact.php
├── gestion_messages.php
├── gestion_projets.php
├── index.php
├── login.php
├── logout.php
├── parcours.php
├── projets.php
└── .gitignore
```

## Installation et exécution

1. Installer XAMPP.
2. Copier le dossier `portfolio` dans le répertoire `htdocs`.
3. Démarrer Apache et MySQL depuis XAMPP.
4. Ouvrir phpMyAdmin.
5. Importer le fichier `sql/portfolio.sql`.
6. Vérifier les paramètres de connexion dans `config/connexion.php`.
7. Ouvrir le navigateur et accéder à :

```text
http://localhost/portfolio/
```

## Base de données

La base de données utilisée est `portfolio`.

Elle contient les tables suivantes :

- `admin`
- `messages`
- `projets`
- `parcours`
- `stages`
- `certifications`

## Auteur

**TOUIHRI MOLKA**

Prépa Informatique – 2ème année

Université SESAME

Année universitaire : 2026-2027

## Dépôt GitHub

[Mon profil GitHub](https://github.com/molka0305)