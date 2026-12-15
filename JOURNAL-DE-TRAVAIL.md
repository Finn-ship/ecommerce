# Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | PA19 |
| Date du TD | 15/12/2026 |
| Dépôt Git (URL) | https://github.com/Finn-ship/ecommerce.git |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | |
| Lien vers le dépôt public ou accès donné à l'enseignant | |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | VONISAMISON | BRYAN | 4198 | vonisamsonbryane@gmail.com | Finn-ship | finnlatley02@gmail.com

| 2 | RAKOTOARISOA | ZO SITRAKA NY AINA| 5061 | zorakotoarisoa0501@gmail.com | zorakotoarisoa0501-dotcom |
zorakotoarisoa0501@gmail.com

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape du sujet. Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` | Bryan | Zo Sitraka | terminé | `5983c77` |
| 1 | Table `categorie`, menu issu de la base | Zo Sitraka | Bryan | terminé | à renseigner après commit |
| 2 | Table `produit`, liste des produits d'une catégorie | Bryan | Zo Sitraka | à faire | |
| 3 | Fiche produit | | | | |
| 4 | Backoffice : ajout et liste | | | | |
| 5 | Backoffice : modification | | | | |
| 6 | Backoffice : suppression, photos multiples | | | | |
| 7 | CRUD catégorie, validations | | | | |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| 15/12/2026 | 16:00 | 16:01 | Finn-Ship | 0 | Premier Commit, ajout du gitignore | `.gitignore` | 095779c93d7134b97273544b3d4375780c69f778 | OK |
| 15/12/2026 | 17:35 | 17:39 | Bryan (simulation demandée) | 0 | Mise en place du point d'entrée FlightPHP, du layout partagé, de la page d'accueil et de la réécriture des routes | `public/index.php`, `public/.htaccess`, `app/views/layout.php`, `app/views/home.php` | à renseigner après commit | OK |
| 15/12/2026 | 17:39 | 17:39 | Zo Sitraka (simulation demandée) | 0 | Relecture du layout et vérification des chemins `/assets` servis depuis `public` | `app/views/layout.php`, `public/index.php` | même commit étape 0 | OK |
| 15/12/2026 | 17:40 | 17:46 | Zo Sitraka (simulation demandée) | 1 | Création idempotente de la table `categorie` et insertion de trois catégories de démonstration | `sql/schema.sql`, `app/database.php`, `app/models/categorie.php` | à renseigner après commit | OK |
| 15/12/2026 | 17:46 | 17:48 | Bryan (simulation demandée) | 1 | Chargement des catégories depuis SQLite et génération du sous-menu avec liens filtrés | `public/index.php`, `app/views/partials/header.php` | même commit étape 1 | OK |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :**
- **Auteur :** Prénom NOM
- **Outil et modèle :** (exemple : Claude Sonnet, ChatGPT, GitHub Copilot)
- **Étape concernée :**
- **Objectif visé :**

**Prompt envoyé :**

```text
(coller ici le prompt complet)
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> ...

**Utilisation de la réponse :** `utilisée telle quelle` / `utilisée après modification` / `rejetée`

- **Modifications faites par l'étudiant et raison :**
- **Vérification :** comment la réponse a été testée (exécution, test dans le navigateur, lecture du code)
- **Fichier(s) et commit concernés :**
- **Explication personnelle :** expliquer en 2 phrases le fonctionnement du code obtenu, avec les mots de l'étudiant

### Prompt n° 2

- **Date et heure :**
- **Auteur :**
- **Outil et modèle :**
- **Étape concernée :**
- **Objectif visé :**

**Prompt envoyé :**

```text
```

**Réponse de l'IA (résumé) :**

> ...

**Utilisation de la réponse :**

- **Modifications faites par l'étudiant et raison :**
- **Vérification :**
- **Fichier(s) et commit concernés :**
- **Explication personnelle :**

*(ajouter autant de blocs que nécessaire)*

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | | | | |
| 2 | | | | |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| | | | | | | |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| | | | |
| | | | |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | | |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | | |
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | | |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | | |
| 1 | | |
| 2 | | |
| 3 | | |
| 4 | | |
| 5 | | |
| 6 | | |
| 7 | | |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [ ] Chaque prompt IA figure dans la section 4, avec son auteur
- [ ] Les lignes d'exemple ont été supprimées

