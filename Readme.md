# 📱 School Connect — Suivi Scolaire Parent-Enfant

> 🎓 Projet académique — Université Joseph Ki-Zerbo, UFR/SEA
> 📚 Module : Développement Mobile
> 👨‍🏫 Enseignant : Lionel Marcus G. KABORET

---

## 📋 Sujet

**School Connect** est une application mobile Android permettant aux **parents d’élèves du primaire (CP1 → CM2)** de suivre en temps réel la scolarité de leurs enfants.

L’application permet de consulter :

* 📊 Les notes et moyennes
* 🏆 Le rang dans la classe
* 💰 Les paiements scolaires
* 📅 Les absences
* 📢 Les annonces de l’établissement

Elle repose sur une **API REST développée avec Laravel**, issue et étendue du projet web de gestion scolaire.

---

## Membres du groupe N°5

- Sawadogo Wendwaoga Kevin Marie
- Sam Ibrahim

---

## 🏗️ Architecture du projet

Le projet est structuré en **deux parties principales** :

```
school-connect/
├── backend-api/      → API REST Laravel + système de gestion scolaire
└── android-app/      → Application mobile Android (Kotlin)
```

---

## ⚙️ Stack technique

### 🔙 Backend

* Laravel 12
* Laravel Sanctum (authentification par token)
* MySQL / SQLite
* DomPDF (génération des reçus)

### 📱 Mobile

* Kotlin
* Android SDK
* Retrofit 2 (API)
* Coroutines
* ViewModel / LiveData
* DataBinding
* Material Design 3
* DataStore (stockage local du token)

---

## 🔐 Système d’authentification

### 🧑‍👦 Inscription parent (IMPORTANT)

Pour créer un compte, le parent doit fournir :

* Nom
* Email
* Mot de passe
* ✅ **Matricule de son enfant**

👉 Le **matricule est obligatoire** et permet :

* de **lier automatiquement le parent à l’élève**
* d’éviter les inscriptions frauduleuses

⚠️ Cela signifie que :

> L’élève doit déjà exister dans le système (créé par l’administration).

---

### 🔑 Fonctionnalités auth

* Connexion (email + mot de passe)
* Déconnexion (token révoqué côté serveur)
* Modification du mot de passe
* Persistance de session

---

## 🚀 Fonctionnalités principales

### 👶 Gestion des enfants

* Sélection d’un enfant
* Gestion multi-enfants
* Affichage :

  * Nom
  * Classe
  * Photo

---

### 📊 Tableau de bord

* Moyenne générale
* Rang
* Résumé des notes récentes

---

### 📚 Notes

* Notes par matière
* Moyennes trimestrielles
* Calcul pondéré

---

### 💰 Paiements

* Historique des paiements
* Montant total payé
* Reste à payer
* 📄 Téléchargement des reçus PDF

---

### 📅 Absences

* Liste des absences
* Statut (justifiée / non justifiée)
* Motif

---

### 📢 Annonces

* Annonces générales
* Annonces par classe
* Catégories (examens, réunions, etc.)

---

## 🔧 Installation

# 🧩 1. Backend (Laravel API)

### 📌 Prérequis

* PHP ≥ 8.2
* Composer
* Node.js + npm

---

### ⚙️ Étapes

```bash
cd backend-api

# Installer dépendances
composer install
npm install

# Config environnement
cp .env.example .env
php artisan key:generate

# Base de données (SQLite simple)
touch database/database.sqlite

# Migration
php artisan migrate

# Seeders
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=AnneeScolaireSeeder
php artisan db:seed --class=ParentSeeder
php artisan db:seed --class=AbsenceSeeder
php artisan db:seed --class=AnnonceSeeder

# Stockage fichiers
php artisan storage:link

# Build frontend (optionnel)
npm run build

# Lancer serveur
php artisan serve
```

---

### ⚠️ Important

Avant d’utiliser l’application mobile :

✔️ Créer :

* des classes
* des élèves

✔️ Chaque élève doit avoir :

* un **matricule unique**

---

## 📱 2. Application Android

### 📌 Prérequis

* Android Studio (Iguana+)
* JDK 17

---

### ⚙️ Étapes

1. Ouvrir `android-app/` dans Android Studio

2. Synchroniser Gradle

3. Configurer l’API dans :

```kotlin
BASE_URL = "http://10.0.2.2:8000/api/"
```

---

### 📡 Cas d’utilisation

| Cas            | URL API                |
| -------------- | ---------------------- |
| Émulateur      | `10.0.2.2`             |
| Téléphone réel | `http://IP_LOCAL:8000` |

Lancer Laravel avec :

```bash
php artisan serve --host=0.0.0.0
```

---

4. Lancer l’application ▶

---

## 🔌 API (extraits)

| Méthode | Endpoint                     | Description                         |
| ------- | ---------------------------- | ----------------------------------- |
| POST    | `/api/register`              | Inscription parent (avec matricule) |
| POST    | `/api/login`                 | Connexion                           |
| GET     | `/api/mes-enfants`           | Liste enfants                       |
| GET     | `/api/eleves/{id}/notes`     | Notes                               |
| GET     | `/api/eleves/{id}/paiements` | Paiements                           |
| GET     | `/api/eleves/{id}/absences`  | Absences                            |
| GET     | `/api/annonces`              | Annonces                            |

---

## 🧪 Comptes de test

| Type   | Email                                       | Mot de passe |
| ------ | ------------------------------------------- | ------------ |
| Parent | [parent@ecole.com](mailto:parent@ecole.com) | password     |
| Admin  | [admin@gmail.com](mailto:admin@gmail.com)   | 123456       |
| Prof   | [prof@gmail.com](mailto:prof@gmail.com)     | 123456       |

---

