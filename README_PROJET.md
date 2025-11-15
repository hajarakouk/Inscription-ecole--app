# Application d'Inscription École - Sujet 3

## Description du Projet

Application mobile permettant l'inscription à une école et la vérification des informations des étudiants à partir des images du baccalauréat et de la carte d'identité nationale (CIN).

## Technologies Utilisées

- **Backend**: Laravel (API REST)
- **Frontend**: Flutter
- **Base de données**: MySQL
- **Authentification**: Laravel Sanctum

## Structure du Projet

```
inscription-ecole-app/
├── frontend/              # Application Flutter
│   ├── lib/
│   │   ├── main.dart
│   │   └── screens/
│   │       ├── welcome_screen.dart
│   │       ├── student_registration_screen.dart
│   │       ├── admin_verification_screen.dart
│   │       ├── login_screen.dart
│   │       └── create_account_screen.dart
│   └── assets/
│       └── images/
│           └── im1.png
│
└── (Laravel Backend)
    ├── app/
    │   ├── Models/
    │   │   ├── Student.php
    │   │   ├── Document.php
    │   │   └── Admin.php
    │   └── Http/Controllers/API/
    │       ├── StudentController.php
    │       └── AuthController.php
    ├── database/migrations/
    │   ├── create_students_table.php
    │   ├── create_documents_table.php
    │   └── create_admins_table.php
    └── routes/
        └── api.php
```

## Installation

### Backend (Laravel)

1. Installer les dépendances:
```bash
composer install
```

2. Configurer le fichier `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inscription_ecole
DB_USERNAME=root
DB_PASSWORD=
```

3. Créer la base de données:
```sql
CREATE DATABASE inscription_ecole;
```

4. Exécuter les migrations:
```bash
php artisan migrate
```

5. Créer le lien symbolique pour le stockage:
```bash
php artisan storage:link
```

6. Démarrer le serveur:
```bash
php artisan serve
```

Le serveur API sera accessible sur: `http://localhost:8000`

### Frontend (Flutter)

1. Installer les dépendances:
```bash
cd frontend
flutter pub get
```

2. Configurer l'URL de l'API dans le code (à faire)

3. Lancer l'application:
```bash
flutter run
```

## Fonctionnalités

### 1. Inscription Étudiant
- Formulaire d'inscription avec informations personnelles
- Upload d'image du baccalauréat
- Upload d'image de la CIN
- Validation et envoi à l'API

### 2. Vérification Admin
- Liste des étudiants inscrits
- Visualisation des documents
- Validation/Rejet des inscriptions
- Statut: En attente, Validé, Rejeté

### 3. Authentification
- Connexion admin
- Création de compte admin
- Protection des routes API

## API Endpoints

### Routes Publiques
- `POST /api/register` - Créer un compte admin
- `POST /api/login` - Connexion admin
- `POST /api/students` - Inscription étudiant

### Routes Protégées (nécessitent authentification)
- `GET /api/user` - Informations de l'admin connecté
- `POST /api/logout` - Déconnexion
- `GET /api/students` - Liste des étudiants
- `GET /api/students/{id}` - Détails d'un étudiant
- `PUT /api/students/{id}/status` - Mettre à jour le statut

## Base de Données

### Table: students
- id
- nom
- prenom
- email
- telephone
- cin
- bac_number
- status (pending, approved, rejected)
- rejection_reason
- timestamps

### Table: documents
- id
- student_id
- type (bac, cin)
- file_path
- extracted_data (JSON)
- timestamps

### Table: admins
- id
- name
- email
- password
- timestamps

## Prochaines Étapes

1. ✅ Structure de base créée
2. ⏳ Intégrer l'API dans Flutter
3. ⏳ Implémenter l'OCR pour extraction des données
4. ⏳ Tester l'application complète
5. ⏳ Déployer en production

## Notes

- L'OCR n'est pas encore implémenté (à faire avec une bibliothèque comme Tesseract OCR)
- Les images sont stockées dans `storage/app/public/documents/`
- L'authentification utilise Laravel Sanctum

## Date limite: 15 décembre 2025


