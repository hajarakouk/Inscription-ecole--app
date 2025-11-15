# Instructions pour lancer l'application Flutter

## 🔧 Résolution de l'erreur "Unknown run configuration type FlutterRunConfigurationType"

### Solution 1 : Utiliser le Terminal (Recommandé)

1. **Ouvrez un terminal dans VS Code** :
   - Appuyez sur `Ctrl + ù` (backtick) ou
   - Menu : `Terminal` → `New Terminal`

2. **Naviguez vers le dossier frontend** :
   ```bash
   cd frontend
   ```

3. **Vérifiez que Flutter est installé** :
   ```bash
   flutter doctor
   ```

4. **Lancez l'application** :
   ```bash
   flutter run
   ```

### Solution 2 : Reconfigurer dans VS Code

1. **Installez l'extension Flutter** :
   - Appuyez sur `Ctrl + Shift + X` pour ouvrir les extensions
   - Recherchez "Flutter"
   - Installez l'extension "Flutter" (par Dart Code)
   - Installez aussi "Dart" si ce n'est pas déjà fait

2. **Rechargez VS Code** :
   - Appuyez sur `Ctrl + Shift + P`
   - Tapez "Reload Window" et appuyez sur Entrée

3. **Sélectionnez le SDK Flutter** :
   - Appuyez sur `Ctrl + Shift + P`
   - Tapez "Flutter: Change SDK"
   - Sélectionnez le chemin de votre installation Flutter

4. **Créez une nouvelle configuration de lancement** :
   - Cliquez sur l'icône "Run and Debug" dans la barre latérale (ou `Ctrl + Shift + D`)
   - Cliquez sur "create a launch.json file"
   - Sélectionnez "Flutter" ou "Dart"
   - Une configuration sera créée automatiquement

### Solution 3 : Configuration manuelle (si les autres ne fonctionnent pas)

Créez un fichier `.vscode/launch.json` dans le dossier `frontend` avec ce contenu :

```json
{
    "version": "0.2.0",
    "configurations": [
        {
            "name": "frontend",
            "request": "launch",
            "type": "dart",
            "program": "lib/main.dart"
        },
        {
            "name": "frontend (profile mode)",
            "request": "launch",
            "type": "dart",
            "flutterMode": "profile",
            "program": "lib/main.dart"
        },
        {
            "name": "frontend (release mode)",
            "request": "launch",
            "type": "dart",
            "flutterMode": "release",
            "program": "lib/main.dart"
        }
    ]
}
```

## 🚀 Lancer l'application

### Option A : Via le terminal
```bash
cd frontend
flutter run
```

### Option B : Via VS Code
1. Appuyez sur `F5` ou
2. Cliquez sur le bouton "Run" dans la barre d'outils ou
3. Menu : `Run` → `Start Debugging`

## 📱 Sélectionner un appareil

Avant de lancer, assurez-vous qu'un appareil est connecté :
- **Émulateur Android** : Démarrez un émulateur depuis Android Studio
- **Appareil physique** : Connectez votre téléphone via USB avec le mode développeur activé
- **Chrome** : Pour tester dans le navigateur
- **Windows** : Pour tester sur Windows

Pour voir les appareils disponibles :
```bash
flutter devices
```

## ⚠️ Si Flutter n'est pas installé

1. Téléchargez Flutter depuis : https://flutter.dev/docs/get-started/install/windows
2. Extrayez-le dans un dossier (ex: `C:\src\flutter`)
3. Ajoutez Flutter au PATH :
   - Recherchez "Variables d'environnement" dans Windows
   - Ajoutez `C:\src\flutter\bin` au PATH
4. Redémarrez VS Code

## ✅ Vérification

Après installation, vérifiez avec :
```bash
flutter doctor
```

Tous les éléments doivent être marqués avec ✓ (sauf ceux que vous n'utilisez pas).


