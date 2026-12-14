# Plateforme de Gestion des Clubs Universitaires — Université Cadi Ayyad (UCA)

Application web permettant aux étudiants de l'**Université Cadi Ayyad** de découvrir les clubs universitaires, de soumettre une demande d'inscription, de suivre l'état de leur candidature en ligne et de contacter directement les différents clubs.

---

## 📋 Fonctionnalités

- **Vitrine des clubs (`Gestion-clubs/index.Html`)**
  - Présentation de l'université et catalogue des 7 clubs universitaires :
    - **Club Agora** — Débat et communication
    - **Club Économie** — Finance et business
    - **Club Astronomie** — Exploration de l’univers
    - **Club Santé** — Bien-être et santé
    - **Club E-team** — Créer, innover et programmer
    - **Club IA** — Intelligence artificielle
    - **Club Enactus** — Entrepreneuriat social
- **Inscription & suivi de candidature (`Gestion-clubs/Inscription.html`)**
  - **Vérification de statut** (`check_statut.php`) : consultation des demandes via **CNIE + Email** avec affichage du statut (`En attente`, `Accepté`, `Refusé`) et de la date d'inscription.
  - **Nouvelle demande d'intégration** (`save_inscription.php`) : formulaire complet (`nom`, `prenom`, `numero`, `cnie`, `club_desire`, `email`), validation côté serveur et blocage des doubles inscriptions pour un même couple `(CNIE, club)`.
- **Page de contact (`Gestion-clubs/contact.html`)**
  - **Envoi de message** (`save_message.php`) : formulaire asynchrone (`nom_complet`, `email`, `club_concerne`, `sujet`, `message`) enregistré en base de données.
  - **Annuaire des emails** des différents clubs universitaires.

---

## 🛠️ Technologies utilisées

- **Frontend** : HTML5, CSS3 (design glassmorphism avec mise en page Flexbox), JavaScript (Fetch API & `FormData` pour les appels AJAX sans rechargement de page)
- **Backend** : PHP (PDO, réponses JSON)
- **Base de données** : MySQL / MariaDB (`utf8mb4`)

---

## 📁 Structure du projet

```text
Projet-MalakElkadaoui-ImaneElbahloul-AssiyaKhouna/
├── Presentation-gestion des clubs.pptx   # Support de présentation du projet
└── Gestion-clubs/
    ├── index.Html                        # Page d'accueil et liste des clubs
    ├── Inscription.html                  # Formulaire d'inscription et vérification du statut
    ├── contact.html                      # Formulaire de contact et coordonnées des clubs
    ├── style.css                         # Styles de la page d'accueil
    ├── style-inscription.css             # Styles de la page d'inscription
    ├── style-contact.css                 # Styles de la page de contact
    ├── config.php                        # Connexion PDO à la base MySQL
    ├── save_inscription.php              # API POST : enregistrement d'une inscription
    ├── check_statut.php                  # API POST : consultation du statut par CNIE & email
    ├── save_message.php                  # API POST : enregistrement d'un message de contact
    ├── logo-uca.svg                      # Logo de l'Université Cadi Ayyad
    ├── background.jpeg                   # Image d'arrière-plan
    └── *.png / *.jpeg                    # Logos des clubs (Agora, IA, Astro, Économie, Enactus, E-team, Santé)
```

---

## ⚙️ Installation et configuration

### 1. Prérequis

- Un serveur web local avec **PHP** et **MySQL/MariaDB** (ex. **XAMPP**, **WAMP**, **Laragon** ou **MAMP**).

### 2. Mise en place de la base de données

> **Note :** Aucun fichier `.sql` n'étant fourni dans le dépôt, la structure ci-dessous correspond aux tables et colonnes attendues par `save_inscription.php`, `check_statut.php` et `save_message.php`.

Créez la base de données `gestion_clubs` puis exécutez le script SQL suivant :

```sql
CREATE DATABASE IF NOT EXISTS gestion_clubs
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gestion_clubs;

CREATE TABLE IF NOT EXISTS inscriptions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  numero VARCHAR(50) NOT NULL,
  cnie VARCHAR(50) NOT NULL,
  club_desire VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  statut ENUM('en_attente', 'accepte', 'refuse') NOT NULL DEFAULT 'en_attente',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_cnie_club (cnie, club_desire)
);

CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom_complet VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  club_concerne VARCHAR(100) NOT NULL,
  sujet VARCHAR(200) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 3. Configuration de la connexion (`Gestion-clubs/config.php`)

Par défaut, `config.php` est configuré ainsi :

```php
$host     = "localhost";
$dbname   = "gestion_clubs";
$username = "root";
$password = "";
// DSN : mysql:host=127.0.0.1;port=3307;dbname=gestion_clubs;charset=utf8mb4
```

- Si votre serveur MySQL écoute sur le port standard **`3306`** au lieu de **`3307`**, modifiez `port=3307` dans `Gestion-clubs/config.php`.
- Adaptez `$username` et `$password` selon votre environnement local.

### 4. Lancement en local

1. Copiez le dossier `Gestion-clubs` dans le répertoire racine de votre serveur web (ex. `htdocs/Gestion-clubs` sous XAMPP ou `www/Gestion-clubs` sous WAMP).
2. Démarrez **Apache** et **MySQL**.
3. Ouvrez votre navigateur à l'adresse :
   - `http://localhost/Gestion-clubs/index.Html`

---

## 🔌 Endpoints API (PHP / JSON)

| Fichier | Méthode | Paramètres `POST` | Rôle |
| --- | --- | --- | --- |
| `save_inscription.php` | `POST` | `nom`, `prenom`, `numero`, `cnie`, `club_desire`, `email` | Valide les données, vérifie l'absence de doublon `(cnie, club_desire)` et enregistre la demande. |
| `check_statut.php` | `POST` | `cnie`, `email` | Retourne la liste des inscriptions associées (`nom`, `prenom`, `club_desire`, `statut`, `created_at`). |
| `save_message.php` | `POST` | `nom_complet`, `email`, `club_concerne`, `sujet`, `message` | Valide et enregistre un message destiné à un club. |

---

## 📌 Remarques techniques

- **Sensibilité à la casse** : le fichier d'accueil s'appelle `index.Html` (avec un `H` majuscule), alors que son propre lien de navigation pointe vers `index.html`. Cela fonctionne sous Windows, mais nécessite de renommer le fichier en `index.html` pour un déploiement sur serveur Linux.
- **Éléments en attente d'implémentation** : le lien **Activités** de la barre de navigation et les boutons **Voir Plus** des cartes de clubs pointent actuellement vers `#`.

---

## 👥 Auteurs

Projet réalisé par :
- **Malak Elkadaoui**
- **Imane Elbahloul**
- **Assiya Khouna**

*Université Cadi Ayyad — Av. Abdelkrim Khattabi, B.P. 511 - 40000*
