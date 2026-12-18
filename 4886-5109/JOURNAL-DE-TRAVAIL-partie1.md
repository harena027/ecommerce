# Journal de travail : TD E-commerce FlightPHP, partie 1 (site public)

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL-partie1.md`. La partie 2 aura son propre journal.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | DSP6 |
| Date du TD | 17/12/2026 |
| Dépôt Git (URL) | https://github.com/harena027/ecommerce.git |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | etape |
| Lien vers le dépôt public ou accès donné à l'enseignant | https://github.com/harena027/ecommerce.git |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | RABENJA | Ainan'Itiana Kevin J | 5109 | j0kr.snake@gmail.com | kevinrabenja5363 |
| 2 | ANDRIANOMEMBOAVONJY | Harena Irintsoa | 4886 | irintsoaharena@gmail.com | harena027 |

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape de la partie 1 (étapes 0 à 3). Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, extraction du CSS (`style.css`), chemins `/assets/images` | Kevin | GitHub Copilot | terminé | À compléter |
| 1 | Table `categorie`, menu, bande, vignettes et footer issus de la base | Kevin | GitHub Copilot | terminé | À compléter |
| 2 | Table `produit`, page `/produits` et filtre par catégorie, nouveautés de l'accueil | Kevin | GitHub Copilot | terminé | À compléter |
| 3 | Fiche produit dynamique (prix, quantité et total), produits similaires | Kevin | GitHub Copilot | terminé | À compléter |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| 17/12/2026 | Non enregistré | Non enregistré | Kevin | 0 | Séparation des règles CSS communes dans une feuille externe commune aux pages HTML. | `assets/css/style.css`, `index.html`, `products.html`, `single-product.html` | À compléter | OK |
| 17/12/2026 | Non enregistré | Non enregistré | Kevin | 0 | Remplacement des attributs `style="..."` des trois pages par des classes sémantiques centralisées dans `style.css`. | `public/assets/css/style.css`, pages HTML et vues PHP | À compléter | OK |
| 17/12/2026 | Non enregistré | Non enregistré | Kevin | 0 | Installation FlightPHP avec Composer, création du layout, du header et du footer. | `composer.json`, `composer.lock`, `app/views/layout.php`, `app/views/header.php`, `app/views/footer.php` | À compléter | OK |
| 17/12/2026 | Non enregistré | Non enregistré | Kevin | 0 | Application de la structure `public/`, `app/views/`, `app/models/` et `database/` du modèle ZIP. | `public/index.php`, `app/views/*.php`, `public/assets/` | À compléter | OK |
| 17/12/2026 | Non enregistré | Non enregistré | Kevin | 0 | Correction du namespace de la classe Flight après une réponse HTTP 500. | `public/index.php` | À compléter | OK |
| 17/12/2026 | Non enregistré | Non enregistré | Kevin | 1 | Création de la table `categorie` dans la base de données SQLite et vérification de son contenu. | `database.sqlite`, `app/models/Categorie.php`, `app/controllers/CategorieController.php` | À compléter | OK |
| 17/12/2026 | Non enregistré | Non enregistré | Kevin | 1 | Intégration dynamique du menu, de la bande et des vignettes dans la vue d'accueil à partir de la table `categorie`. | `app/views/home.php`, `public/index.php` | À compléter | OK |
| 17/12/2026 | Non enregistré | Non enregistré | Kevin | 2 | Création de la table `produit`, du modèle `ProduitModel`, de la grille dynamique, du filtre par catégorie et des nouveautés depuis SQLite. | `sql/schema.sql`, `app/models/ProduitModel.php`, `app/views/products.php`, `app/views/home.php`, `public/index.php` | À compléter | OK |
| 17/12/2026 | Non enregistré | Non enregistré | Kevin | 3 | Création de la fiche produit dynamique avec prix, description, image unique, quantité, total et produits similaires. | `app/models/ProduitModel.php`, `app/views/product.php`, `public/index.php`, `sql/schema.sql` | À compléter | OK |

---

## 4. Journal des prompts (usage d'une IA)

### Prompt n° 1

- **Date et heure :** 17/12/2026, heure non enregistrée
- **Auteur :** Kevin
- **Outil et modèle :** GitHub Copilot, MAI Code 2 Flash
- **Étape concernée :** 0
- **Objectif visé :** Séparer les règles CSS dans un fichier individuel.

**Prompt envoyé :**

```text

```

### Prompt n° 2

- **Date et heure :** 17/12/2026, heure non enregistrée
- **Auteur :** Kevin
- **Outil et modèle :** GitHub Copilot, MAI Code 2 Flash
- **Étape concernée :** 0
- **Objectif visé :** Supprimer les attributs `style` des fichiers HTML.

**Prompt envoyé :**

```text

```

### Prompt n° 3

- **Date et heure :** 17/12/2026, heure non enregistrée
- **Auteur :** Kevin
- **Outil et modèle :** GitHub Copilot, MAI Code 2 Flash
- **Étape concernée :** 0
- **Objectif visé :** Installer FlightPHP et créer layout, header et footer.

**Prompt envoyé :**

```text

```

### Prompt n° 4

- **Date et heure :** 17/12/2026, heure non enregistrée
- **Auteur :** Kevin
- **Outil et modèle :** GitHub Copilot, MAI Code 2 Flash
- **Étape concernée :** 0
- **Objectif visé :** Comprendre l'emplacement du dossier public.

**Prompt envoyé :**

```text

```

### Prompt n° 5

- **Date et heure :** 17/12/2026, heure non enregistrée
- **Auteur :** Kevin
- **Outil et modèle :** GitHub Copilot, MAI Code 2 Flash
- **Étape concernée :** 0
- **Objectif visé :** Reprendre la structure fournie dans l'archive ZIP.

**Prompt envoyé :**

```text

```

### Prompt n° 6

- **Date et heure :** 17/12/2026, heure non enregistrée
- **Auteur :** Kevin
- **Outil et modèle :** GitHub Copilot, MAI Code 2 Flash
- **Étape concernée :** 0
- **Objectif visé :** Corriger une erreur HTTP 500 provoquée par FlightPHP.

**Prompt envoyé :**

```text

```

### Prompt n° 7

- **Date et heure :** 17/12/2026, heure non enregistrée
- **Auteur :** Kevin
- **Outil et modèle :** GitHub Copilot, MAI Code 2 Flash
- **Étape concernée :** 0 à 3
- **Objectif visé :** Remplir le journal de travail à partir du code réalisé.

**Prompt envoyé :**

```text

```

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| 17/12/2026 | Kevin | 0 | `[500]: GET / - Uncaught Error: Class "Flight\Flight" not found in public/index.php:6` | Mauvais namespace utilisé pour FlightPHP ; l'import `Flight\Flight` ne correspond pas à la classe globale installée. | Suppression du namespace erroné et utilisation de `Flight::set()`, `Flight::route()` et `Flight::render()`. | GitHub Copilot |
| 17/12/2026 | Kevin | 0 | Les fichiers HTML contenaient de nombreux attributs `style="..."`. | Les styles avaient été écrits directement dans le HTML du template. | Transformation des attributs en classes puis déplacement des règles dans `public/assets/css/style.css`. | GitHub Copilot |
| 17/12/2026 | Kevin | 0 | Le dossier `public/` n'existait pas au début. | La première structure utilisée démarrait depuis la racine du projet. | Application de la structure issue de `flight-sqlite-demo.zip` avec `public/index.php`, `app/views/` et `public/assets/`. | Archive ZIP / GitHub Copilot |
| 17/12/2026 | Kevin | 1 | La table `categorie` n'existe pas dans la base de données. | Oubli de création de la table `categorie` dans le fichier de schéma SQL. | Ajout de la création de la table `categorie` et de quelques catégories par défaut dans `sql/schema.sql`. | GitHub Copilot |
| 17/12/2026 | Kevin | 2 | L'affichage des produits ne correspondait pas à la base SQLite. | Les vues utilisaient encore des cartes HTML statiques. | Création de `ProduitModel`, ajout des requêtes préparées et remplacement des cartes statiques par des boucles sur les résultats. | GitHub Copilot |
| 17/12/2026 | Kevin | 2 | Certains produits avaient été configurés avec plusieurs champs d'image. | Le schéma avait été modifié pendant les essais visuels. | Simplification de la table : un seul champ `image` par produit, puis adaptation des vues. | GitHub Copilot |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Les informations Git seront complétées avec les statistiques du dépôt à la fin du travail.

```text
À compléter avec la commande : git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| Kevin | À compléter | À compléter | Structure FlightPHP, layout, vues et CSS externe |
| À compléter | À compléter | À compléter | À compléter |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/images/...` du template ont-ils été remplacés par `/assets/images/...` ? | Une URL commençant par `/` part de la racine du serveur web. Elle reste donc valable sur les routes `/produits` et `/produit/...` qui ne sont pas dans le dossier courant du navigateur. | À compléter |
| Pourquoi les styles écrits en ligne dans les pages du template ont-ils été regroupés dans `style.css` avec des variables CSS ? | Le fichier CSS centralise la mise en forme, évite les répétitions et permet de modifier une couleur dans une seule variable. Les variables comme `--cream`, `--ink` et `--rust` donnent des noms cohérents aux couleurs. | À compléter |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | Les requêtes préparées séparent les données du SQL avec `?` puis transmettent les valeurs par `execute()` ou `bindValue()`. Elles empêchent qu'une valeur modifie la requête et sécurisent notamment les filtres et les slugs. | À compléter |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | La composition du layout et des vues a été la plus délicate, car il faut transmettre séparément le header, le contenu et le footer au template commun tout en conservant les styles et les scripts. | À compléter |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | Oui, partiel à finaliser | Vérifier les trois routes dans le navigateur, conserver les assets sous `public/assets/`, compléter les tests et les commits. |
| 1 | Oui | Vérifier l'affichage dynamique des catégories, vignettes et footer sur la page d'accueil. |
| 2 | Oui | La liste `/produits`, le filtre par catégorie et les nouveautés de l'accueil sont alimentés par la table `produit` SQLite. |
| 3 | Oui | La fiche charge un produit par slug, calcule la quantité côté JavaScript et affiche les produits similaires de la même catégorie. |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [x] Le fichier `sql/schema.sql` crée la base et insère des données de test (catégories et produits)
- [x] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [x] Les pages d'accueil, de liste et de fiche sont fidèles au template, avec les images, couleurs et polices du projet
- [x] Les chemins des images et des feuilles CSS commencent par `/` et les styles sont dans `public/assets/`
- [x] Les sections 2, 3, 4 et 6 sont remplies
- [x] Chaque prompt IA figure dans la section 4, avec son auteur
- [x] Les lignes d'exemple ont été supprimées
