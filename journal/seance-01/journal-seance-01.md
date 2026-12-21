# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002439 |
| **Nom et prénom** | MAHAFALIARIMBOLA Fanomezantsoa |
| **Date** | 21/12/2026 |
| **Durée réelle** | 3h07 |
| **Dépôt public** | https://github.com/FanouMah/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | complétion final journal |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 16h30 - 17h | 1 | remplissage de la page liste.html; verification de la page sur navigateur et validation de https://validatehtml.com/; reponse de la question 1; complétion du journal |  |  |
| 19h - 19h10 | 2 | remplissage de formulaire.html; teste de validarion sur navigateur |  |  |
| 20h34 - 21h20 | 3 | Ajout des liens bootstrap; modification des pages liste et formulaire selon le cahier de charge; complétion du journal |  |  |
| 21h25 - 21H43 | 4 | Capture d'ecran de la page liste en mode responsive; reponse que la question pour partie 4 |  |  |
| 22h10 - 22h39 | 5 | creation de la page detail.html |  |  |
| 23h30 - 23h54 | 6 | redifinition des couleur primary et success selon le chart ITU | recherche des couleurs dans la documentation | faire analyser directement le fichier bootstrap.min.css par l'IA |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. 
Séparer `thead` et `tbody` distingue sémantiquement les en-têtes des données, ce qui permet de styliser ou de manipuler chaque partie séparément (en CSS ou en JS), et fait répéter les en-têtes sur chaque page à l'impression d'un long tableau.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` sert d'identité unique d'un élément dans toute la page. `name` et surtout utiliser à nommer la donnée envoyée par le formulaire. C'est `name` qui servira dans séance 2. 

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Elle se remplie a 768px de largeur. c'est la classe navbar-expand-md qui le commande.

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : même resultat que l'IA sauf au niveau des balises `<header>`, `<nav>`, `<main>` et `<footer>` où j'ai mis des `<div>`. 
- **Prompt envoyé** : « analyse les élément vide "___" et suppose valeur a remplir avec des explication et justification »
- **Réponse retenue** (résumé) : explication des trous sans modifier le fichier : `lang="fr"`, `charset="UTF-8"`, `<header>` + `<nav>` pour l'en-tête et le menu, `<main>` pour le contenu principal, `<footer>` pour le pied de page, lien « Voir » vers `detail.html` (éventuellement `detail.html?ref=VP-001`). Notions : balises sémantiques, accessibilité (lecteurs d'écran, langue), encodage des accents.
- **Réponse rejetée ou modifiée**, avec la raison : aucune pour l'instant
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : ouveture dans le navigateur pour voir si les accents sont bien affichés et recherche sur le web a propos des des balises sémantiques.
- **Apprentissage** (une phrase, avec vos mots) : Utilisation des balises sémantiques pour structurer le code et aider les SEO (moteurs de recherche).

### Échange n° 2

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 15min, résultat similaire mais sans les strucuration a l'aide des div.
- **Prompt envoyé** : « a partir du tableau de cahier de charge suivant, indique les balise et class bootstrap a utilisé, ou le mettre et pourquoi dans les pages html. On est sous la version de 5.3.3 de bootstrap » (suivi du tableau des 7 éléments : navigation, mise en page, tableau, actions, formulaire, bouton principal, pied de page)
- **Réponse retenue** (résumé) :
  - navigation : `navbar navbar-expand-md bg-body-tertiary`, `navbar-brand` (lien vers l'accueil) + 2 liens, `navbar-toggler` + `collapse navbar-collapse` (JS `bootstrap.bundle` chargé), `navbar-nav` / `nav-item` / `nav-link` ;
  - mise en page : `container my-4` sur `<main>` ;
  - tableau : `table table-striped table-hover` dans un `div.table-responsive`, état en `badge text-bg-success / warning / danger` ;
  - actions : bouton « Voir » en `btn btn-sm btn-outline-primary` ;
  - formulaire : `mb-3` par champ, `form-label`, `form-control`, `form-select`, dates en `row` + `col-md-6` ;
  - bouton principal : `btn btn-primary` ;
  - pied de page : `text-center text-body-secondary border-top py-3`, et `<p class="mb-0">`.
- **Réponse rejetée ou modifiée**, avec la raison :
  - **Lien de la page courante** : la proposition initiale (`active` + `aria-current="page"` écrits en dur sur un lien) a été rejetée. Elle oblige à changer le HTML sur chaque page, et un en-tête identique doit marquer le bon lien tout seul. Remplacée par un petit script, suggéré ensuite par l'IA : il compare le `href` de chaque `nav-link` au nom du fichier de la page et ajoute `active` et `aria-current="page"`.
  - **Pied de page** : `mt-5` (proposition initiale) a été rejeté. Le pied de page doit rester en bas de la fenêtre même quand la page est courte. Remplacé par `d-flex flex-column min-vh-100` sur `<body>` et `mt-auto` sur `<footer>`.
  - **Taille du texte du pied de page** : Ajout de la classe `small`sur `<footer>` pour rendre le texte plus petit.
  - **`textarea`** : Ajout du style `form-control` après consultation de la documentation Bootstrap qui n'était pas suggérer par l'IA.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : Comparaison avec la documentation Bootstrap 5.3 des Navbar, Tables, Badge, Forms... et teste des pages en mode responsive du navigateur.
- **Apprentissage** (une phrase, avec vos mots) : Bootstrap possède des structruration propre a lui pour la gestion des div.

### Échange n° 3

- **Partie / niveau** : Partie 6, niveau 3
- **Essai seul avant le prompt** (durée, résultat) : 10min, je n'ai pu couvrir que les boutons et les textes en me référant à la documentation.
- **Prompt envoyé** : « analyse https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css et reprend toutes les couleurs primary et success et change les respecrivement en 222E76 et 76B729 dans style.css »
- **Réponse retenue** (résumé) : `seance-01/css/style.css` redéfinit les variables `--bs-primary` et `--bs-success` (thèmes clair et sombre) et les composants où Bootstrap écrit ces couleurs en dur (boutons, liens, tableaux, champs de formulaire, navigation, accordéon). Les nuances sont recalculées avec les formules de Bootstrap.
- **Réponse rejetée ou modifiée**, avec la raison :
  - **Texte noir sur fond success** : retiré `.text-bg-success { color: #000 }` et `.valid-tooltip { color: #000 }` pour garder les textes en blanc quand on a un backgroud vert.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : vérification des bouton, les badges et le focus des champs, puis changement de couleur du navbar en utilisant `bg-primary`.
- **Apprentissage** (une phrase, avec vos mots) : L'IA a permis de couvrir toutes les classes existant dans bootstrap.min.css qui utilisent primary et success, en moins de temps que si je les avais faites une par une.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** : B  
- **Démarche suivie** : Recherche des classe qui utilise les couleurs dans la documentaion; réecriture dans style.css des classe cibles; faire analyser le fichier css de bootstrap pour reecrit toutes les classe qui utilise les couleurs primary et success.
- **Résultat** (captures dans `journal/seance-01/captures/`) :  `journal\seance-01\captures\defie-niveau-3.png`
- **Limites constatées** : Dificile de trouver toutes les classes de couleur de toutes les éléments dans la documentation. encore moins dans le fichier css de bootstrap avec des milliers de lignes de code.

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**
> Réponse : `header` pour mettre les éléments d'en-tête, `nav` pour les liens de navigation, `main` pour le contenu principal de la page, `footer` pour les éléments à mettre en bas de page.

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**
> Réponse : pour que le label soit lié au champ. 

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**
> Réponse : à 500px, deux éléments sont afficher côte a côte. à 900px, deux éléments sont afficher de haut en bas.

**4\. Différence entre `container` et `container-fluid`**
> Réponse : `container` a des marges à gauche et à droite. `container-fluid` prend toutes la largeur de la page.

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**
> Réponse : celui qui est déclarer en dèrnier est appliquer sauf si le style est declarer `!important` dans le fichier.

**6\. Intérêt et coût d'un framework CSS**
> Réponse : un framework css permet de plus facilement declarer un style grace a ces nombreux classe deja pré-configurer.

---

## 7\. Bilan

- **Une notion maintenant claire** : balises sémantiques
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) : 30%
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8\. Liste de contrôle avant rendu

- [x] Pages validées sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-01/` du dépôt public  
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [x] Sources placées dans `seance-01/`, commits poussés  
- [x] Tag `seance-01` créé et poussé