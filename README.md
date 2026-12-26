# Portfolio personnel – TOUIHRI MOLKA

## Présentation du projet

Ce projet consiste à développer un portfolio personnel dynamique dans le cadre du cours de développement Web à l'Université SESAME, pour l'année universitaire 2026-2027.

Il permet de présenter mon parcours académique, mes projets et mes informations de contact à travers une interface moderne, responsive et interactive.

## Technologies utilisées

- **HTML5** : structure des pages.
- **CSS3** : mise en forme et design responsive.
- **PHP** : traitement des données et logique serveur.
- **MySQL** : gestion de la base de données.
- **PDO** : connexion sécurisée à la base de données.
- **JavaScript** : interactions côté client.
- **XAMPP** : environnement de développement local.
- **Git et GitHub** : gestion des versions et hébergement du code source.

## Fonctionnalités

### Partie publique

- Page d'accueil avec présentation personnelle.
- Affichage du parcours académique.
- Présentation des projets réalisés.
- Filtrage des projets par catégorie : classe ou individuel.
- Formulaire de contact avec validation des champs.
- Enregistrement des messages dans la base de données.

### Partie administrateur

- Authentification administrateur.
- Tableau de bord avec statistiques.
- Ajout, modification et suppression des projets (CRUD).
- Consultation et suppression des messages reçus.
- Protection des pages administrateur.
- Déconnexion.

## Structure du projet

```text
portfolio/
│
├── config/
│   ├── connexion.php       # Configuration locale (non publiée)
│   └── settings.php
│
├── css/
│   └── style.css
│
├── functions/
│   └── portfolio.php
│
├── images/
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
├── README.md
└── .gitignore
```

## Installation et exécution

### 1. Prérequis

- Installer [XAMPP](https://www.apachefriends.org/).
- Installer Git.

### 2. Récupération du projet

Cloner le dépôt GitHub :

```bash
git clone git@github.com:molka0305/portfolio-web-2026.git
```

Placer le dossier du projet dans le répertoire `htdocs` de XAMPP.

### 3. Configuration de la base de données

1. Démarrer Apache et MySQL depuis XAMPP.
2. Ouvrir phpMyAdmin.
3. Importer le fichier `sql/portfolio.sql`.
4. Créer localement le fichier `config/connexion.php`.
5. Configurer les paramètres de connexion à MySQL dans ce fichier.

**Remarque :** le fichier `config/connexion.php` n'est pas inclus dans le dépôt GitHub, car il contient les paramètres de connexion locaux à la base de données.

### 4. Lancement du projet

Ouvrir le navigateur et accéder à :

```text
http://localhost/portfolio/
```

## Base de données

La base de données utilisée est nommée `portfolio`.

Elle contient les tables suivantes :

- `admin` : gestion des comptes administrateurs.
- `messages` : stockage des messages envoyés via le formulaire de contact.
- `projets` : informations sur les projets.
- `parcours` : parcours académique.
- `stages` : expériences professionnelles.
- `certifications` : certifications obtenues.

## Auteur

**TOUIHRI MOLKA**

Prépa Informatique – 2ème année  
Université SESAME  
Année universitaire : 2026-2027

## Dépôt GitHub

[Consulter le repository du projet](https://github.com/molka0305/portfolio-web-2026)

[Consulter mon profil GitHub](https://github.com/molka0305)
