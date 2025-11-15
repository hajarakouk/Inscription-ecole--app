# Guide Android Studio - Résolution de l'erreur Flutter

## 🔧 Résolution de l'erreur "Unknown run configuration type FlutterRunConfigurationType"

### Étape 1 : Vérifier les plugins Flutter et Dart

1. **Ouvrez Android Studio**
2. **Allez dans** : `File` → `Settings` (ou `Ctrl + Alt + S`)
3. **Dans le panneau gauche**, cliquez sur `Plugins`
4. **Recherchez et installez** (si pas déjà installés) :
   - ✅ **Flutter** (par flutter.dev)
   - ✅ **Dart** (par dart.dev)
5. **Cliquez sur** `Apply` puis `OK`
6. **Redémarrez Android Studio** quand demandé

### Étape 2 : Configurer le SDK Flutter

1. **Allez dans** : `File` → `Settings` → `Languages & Frameworks` → `Flutter`
2. **Dans "Flutter SDK path"**, cliquez sur le bouton `...`
3. **Sélectionnez le dossier** où Flutter est installé
   - Exemple : `C:\src\flutter` ou `C:\flutter`
   - Si Flutter n'est pas installé, téléchargez-le depuis : https://flutter.dev/docs/get-started/install/windows
4. **Cliquez sur** `Apply` puis `OK`

### Étape 3 : Ouvrir le projet Flutter correctement

1. **Fermez le projet actuel** : `File` → `Close Project`
2. **Sur l'écran d'accueil**, cliquez sur `Open`
3. **Naviguez vers** : `C:\Users\Ce Pc\Desktop\inscription-ecole-app\frontend`
4. **Sélectionnez le dossier `frontend`** (pas le dossier parent)
5. **Cliquez sur** `OK`

⚠️ **Important** : Ouvrez le dossier `frontend`, pas le dossier parent `inscription-ecole-app`

### Étape 4 : Invalider les caches et recharger

1. **Allez dans** : `File` → `Invalidate Caches...`
2. **Cochez toutes les options** :
   - ✅ Clear file system cache and Local History
   - ✅ Clear downloaded shared indexes
   - ✅ Clear VCS Log caches and indexes
3. **Cliquez sur** `Invalidate and Restart`
4. **Attendez** qu'Android Studio redémarre

### Étape 5 : Recharger le projet Flutter

1. **Une fois Android Studio redémarré**, le projet devrait se charger automatiquement
2. **Si ce n'est pas le cas**, allez dans : `File` → `Sync Project with Gradle Files`
3. **Attendez** que la synchronisation se termine (barre en bas)

### Étape 6 : Créer une configuration de run Flutter

1. **En haut à droite**, à côté du bouton Run (▶️), cliquez sur la flèche déroulante
2. **Cliquez sur** `Edit Configurations...`
3. **Cliquez sur** le `+` en haut à gauche
4. **Sélectionnez** `Flutter`
5. **Configurez** :
   - **Name** : `frontend` (ou le nom que vous voulez)
   - **Dart entrypoint** : `lib/main.dart` (devrait être automatique)
   - **Working directory** : Le chemin vers le dossier `frontend`
6. **Cliquez sur** `Apply` puis `OK`

### Étape 7 : Vérifier que tout fonctionne

1. **En haut à droite**, vous devriez voir "frontend" dans le menu déroulant
2. **À côté**, sélectionnez un appareil :
   - Un émulateur Android (si vous en avez un)
   - Un appareil physique connecté
   - Chrome (pour tester dans le navigateur)
3. **Cliquez sur** le bouton Run (▶️) ou appuyez sur `Shift + F10`

## 🚀 Lancer l'application

### Option A : Via le bouton Run
1. Sélectionnez la configuration "frontend" en haut à droite
2. Sélectionnez un appareil/émulateur
3. Cliquez sur le bouton Run (▶️) vert

### Option B : Via le terminal intégré
1. **Ouvrez le terminal** : `View` → `Tool Windows` → `Terminal` (ou `Alt + F12`)
2. **Tapez** :
   ```bash
   flutter run
   ```

## 📱 Créer un émulateur Android (si vous n'en avez pas)

1. **Allez dans** : `Tools` → `Device Manager`
2. **Cliquez sur** `Create Device`
3. **Sélectionnez** un appareil (ex: Pixel 5)
4. **Sélectionnez** une image système (ex: API 33)
5. **Cliquez sur** `Finish`
6. **Démarrez l'émulateur** en cliquant sur le bouton Play (▶️)

## ✅ Vérification finale

Pour vérifier que tout est bien configuré :

1. **Ouvrez le terminal** dans Android Studio (`Alt + F12`)
2. **Tapez** :
   ```bash
   flutter doctor
   ```
3. **Tous les éléments doivent être marqués** avec ✓ (sauf ceux que vous n'utilisez pas)

## ⚠️ Si le problème persiste

### Solution alternative : Utiliser le terminal

1. **Ouvrez PowerShell** ou **Command Prompt**
2. **Naviguez vers le projet** :
   ```bash
   cd "C:\Users\Ce Pc\Desktop\inscription-ecole-app\frontend"
   ```
3. **Lancez l'application** :
   ```bash
   flutter run
   ```

### Réinstaller les plugins

1. `File` → `Settings` → `Plugins`
2. **Désinstallez** Flutter et Dart
3. **Redémarrez** Android Studio
4. **Réinstallez** Flutter et Dart
5. **Redémarrez** à nouveau

## 📝 Notes importantes

- ⚠️ **Toujours ouvrir le dossier `frontend`**, pas le dossier parent
- ⚠️ **Le SDK Flutter doit être configuré** dans les paramètres
- ⚠️ **Les plugins Flutter et Dart doivent être installés**
- ✅ **Utilisez `flutter doctor`** pour vérifier la configuration


