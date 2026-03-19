## README.md

# WebMaintenance - Site de Maintenance Informatique

## Description
WebMaintenance est un site web dynamique en PHP qui aide les utilisateurs à maintenir et réparer leurs ordinateurs. Il propose des guides pour la maintenance préventive et corrective, des tutoriels, un outil de diagnostic et un formulaire de contact.

## Fonctionnalités
- **Maintenance Préventive** - Guides pour prévenir les problèmes
- **Maintenance Corrective** - Solutions aux problèmes courants
- **Tutoriels** - Articles détaillés avec instructions
- **Diagnostic en ligne** - Outil interactif pour identifier les problèmes
- **Contact** - Formulaire de contact avec validation

## Technologies utilisées
- **Backend** : PHP 8.0+
- **Frontend** : HTML5, CSS3, JavaScript
- **Framework CSS** : Bootstrap 5.3
- **Base de données** : MySQL/MariaDB
- **Animations** : Animate.css
- **Icônes** : Font Awesome

## Installation

### Prérequis
- Serveur web (Apache/Nginx)
- PHP 8.0 ou supérieur
- MySQL/MariaDB
- phpMyAdmin (optionnel)

### Étapes d'installation

1. **Créer la base de données** :
```sql
CREATE DATABASE webmaintenance;
USE webmaintenance;
```

2. **Importer la base de données** :
```sql
SOURCE database.sql;
```

3. **Configuration** :
- Modifier `config/database.php` avec vos paramètres de connexion
- Modifier `config/config.php` avec vos paramètres de site

4. **Déploiement** :
- Placer les fichiers sur votre serveur web
- Accéder à `http://localhost/webmaintenance/`

## Structure du projet

├── admin/
│   ├── index.php
│   ├── login.php
│   └── logout.php
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── images/
│   │   └── README.md
│   └── videos/
│       └── README.md
├── config/
│   ├── config.php
│   └── database.php
├── includes/
│   ├── footer.php
│   └── header.php
├── README.md
├── contact.php
├── diagnostic.php
├── index.php
├── maintenance-corrective.php
├── maintenance-preventive.php
└── tutoriels.php

## Utilisation

1. **Accès à la page d'accueil** : `index.php`
2. **Maintenance préventive** : `maintenance-preventive.php`
3. **Maintenance corrective** : `maintenance-corrective.php`
4. **Tutoriels** : `tutoriels.php`
5. **Diagnostic** : `diagnostic.php`
6. **Contact** : `contact.php`

## Support

Pour toute question ou problème, contactez-nous via le formulaire de contact ou à contact@webmaintenance.fr
"# webmaintenance" 
