# Decoupage du travail — Sprint S5

## 1. Mission globale

Creer une page PHP modulaire qui charge 3 articles depuis un tableau PHP et les affiche sur la page d’accueil du Blog.

## 2. Plan des sous-tâches

### etape 1 — Preparer les donnees
- **Action :** Creer un tableau PHP contenant 3 articles.
- **Fichier :** `data/articles.php`
- **Validation :** Le tableau `$articles` contient 3 articles valides.

### etape 2 — Creer une fonction
- **Action :** Creer une fonction qui reçoit un article et retourne son HTML.
- **Fichier :** `includes/functions.php`
- **Validation :** Le HTML contient le titre et le resume de l’article.

### etape 3 — Integrer les articles
- **Action :** Inclure les fichiers necessaires et utiliser une boucle `foreach`.
- **Fichier :** `index.php`
- **Validation :** Les 3 articles sont parcourus sans erreur PHP.

### etape 4 — Effectuer les tests
- **Action :** Verifier l’affichage dans le navigateur.
- **Fichier :** Navigateur Web
- **Validation :** Les 3 articles s’affichent correctement, sans erreur PHP.

## 3. Verification finale

La dernière etape consiste à effectuer une recette visuelle pour verifier que tous les articles sont correctement affiches sur la page d’accueil du Blog.