# Plan du Projet - Application d'Inscription École

## Sujet 3 : Application d'inscription à une école avec vérification des informations

### Fonctionnalités principales

1. **Inscription Étudiant**
   - Formulaire d'inscription
   - Upload d'image du baccalauréat
   - Upload d'image de la CIN (Carte d'Identité Nationale)
   - Extraction automatique des données via OCR
   - Sauvegarde en base de données

2. **Vérification Admin**
   - Liste des étudiants inscrits
   - Visualisation des documents (baccalauréat + CIN)
   - Vérification des informations extraites
   - Validation/Rejet des inscriptions
   - Statut : En attente, Validé, Rejeté

3. **Authentification**
   - Connexion admin
   - Création de compte admin
   - Sécurité API

### Structure technique

#### Backend (Laravel)
- API REST
- Base de données MySQL
- Upload et stockage d'images
- OCR pour extraction de données
- Authentification (Sanctum)

#### Frontend (Flutter)
- Page d'accueil
- Écran d'inscription étudiant
- Écran de vérification admin
- Écran de connexion
- Écran de création de compte

### Base de données

#### Tables
1. **students** - Informations des étudiants
2. **admins** - Comptes administrateurs
3. **documents** - Documents uploadés (baccalauréat, CIN)
4. **verifications** - Historique des vérifications


