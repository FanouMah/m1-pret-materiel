# Journal de la séance 3 : point d'entrée unique et routage

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002439 |
| **Nom et prénom** | MAHAFALIARIMBOLA Fanomezantsoa |
| **Date** | 23/12/2026 |
| **Durée réelle** | 4h40 |
| **Dépôt public** | [https://github.com/FanouMah/m1-pret-materiel](https://github.com/FanouMah/m1-pret-materiel) |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | maj journal |
| **Système et version de PHP** | `8.3.38` |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. `$erreur_technique` remis à `null` par `header.php` : corrigé, la variable est initialisée dans `src/db.php` et non plus dans `inc/header.php`.
2. Badge et noms d'état recopiés : toujours présent (`template/liste.php`, `template/detail.php`).
3. Transaction et validation réécrites dans chaque page : toujours présent, le traitement est encore dans `template/formulaire.php`.

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 20H46 - 20h57; 21h40 - 21h56  | 1 | <ul> <li>`/` ou `/equipements` : URI et chemin `/` ou `/equipements` </li> <li>`/equipements/3?q=cam` : URI affiche `/equipements/3?q=cam`; chemin affiche `/equipements/3`; Requête affiche `q=cam`</li> <li>`/n-importe-quoi.` : erreur `The requested resource /equipements/n-importe-quoi. was not found on this server.`</li> </ul> |  |  |
| 22H24 - 23H37 | 2 | ajout des tables de routes; fonction de routage; fonction actions; test dans index |  |  |
| ≈2h | 3 | fonctions helpers; fonctions actions; reorganisation des pages |  |  |
| 20min | 4 | testes des url du cdc avec curl |  |  |
| 10min | 5 | test de recuperation des resources depuis le navigateur |  |  |
| 30min | 6 | message pour retour de pret et pret |  |  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant `rtrim`, les Chemin sont different; après `rtrim`, les Chemin sont identique sans `/` a la fin de `/equipements/`. `public/` est passé en racine du serveur ca elle a été spécifié avec l'option `-t` lors du démarrage du serveur. 

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` decompose un tableau en plusieurs arguments séparés. distinguer 404 et 405 pour avoir des types d'erreur differents. convertir les paramètres en entiers à cet endroit car le regex n'accepte de les digit.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : index.php est le seul fichier php accessible depuis le navigateur. chaque ancienne page contient maintenant seulement les contenu du `<main>`. 

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : pour les fichiers de configuration et autres, on les met dans le dossier `/src`

---

## 3\. Tests du routeur (partie 4\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | HTTP/1.1 200 OK; code html de la page d'acceuil | oui |
| `GET /equipements/` | HTTP/1.1 200 OK; code html de la page des equipements | oui |
| `GET /equipements/3?q=x` | HTTP/1.1 200 OK; code html de la page des equipements avec liste vide | oui |
| `GET /equipements/999` | HTTP/1.1 404 Not Found; html de la page d'erreur 404 avec message "Équipement introuvable."| oui |
| `GET /equipements/abc` | HTTP/1.1 404 Not Found; html de la page d'erreur 404 avec message "Page introuvable." | oui |
| `POST /equipements` | HTTP/1.1 405 Method Not Allowed; html de la page d'erreur 405 avec message "Méthode non autorisée pour cette adresse." | oui |
| `GET /prets/3/retour` | HTTP/1.1 405 Method Not Allowed; html de la page d'erreur 405 avec message "Méthode non autorisée pour cette adresse." | oui |
| `POST /prets/3/retour` (prêt déjà rendu) | HTTP/1.1 302 Found; Location: /equipements/2?retour=erreur | oui |
| `GET /index.php` | HTTP/1.1 404 Not Found; html de la page d'erreur 404 avec message "Page introuvable." car /index.php ne figure pas dans routes.php  | oui |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :  
    - adresse testée : http://localhost:8000/pret.sqlite
    - resultat : le fichier `pret.sqlite` a été télécharger 
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : Not Found car les fichiers ne sont pas dans public
- **Explication du risque** : ne pas inclure des fichier sensible dans le dossier public pour qu'elles ne soit pas visible depuis le navigateur
- **Règle d'architecture retenue** : 
    - `public` : fichier visible par le navigateur
    - `src` : fichier de configuration etc.
    - `template` : gabarit des pages

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 10min, utilisation de [0-9]
- **Prompt envoyé** : « quelles sont les regex a utiliser dans les trous de reoutes.php et pourquoi »
- **Réponse retenue (résumé)** : Les deux trous se remplissent avec `\d+`. `\d` = un chiffre, `+` = au moins un (`\d*` accepterait un id vide), les parenthèses capturent l'id passé à l'action, `^` et `$` imposent le chemin entier.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : explication sur [stackoverflow](stackoverflow.com/questions/2841550/what-does-d-mean-in-a-regular-expression) qui dit que `\d` veut dire digit et + pour plus qu'un.
- **Apprentissage (une phrase, avec vos mots)** : utilisation des sytaxe regex pour inclure que les chiffre

### Échange n° 2

- **Partie / niveau** : partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 15 min, auccun résultat
- **Prompt envoyé** : « quels sont les trous de router.php et pourquoi »
- **Réponse retenue (résumé)** : Ligne 7 : `preg_match` (teste le motif, renvoie 1 si correspondance, remplit `$trouve`). Ligne 17 : `'intval'` (après `array_shift` qui retire la correspondance complète, convertit les captures en entiers ; `...` les passe en arguments à l'action). Ligne 22 : `405` (code pour méthode non autorisé). Ligne 24 : `404` (code d'erreur pour not found). Remarque : `erreur()` doit se terminer par `exit` (type `never`) et appeler `http_response_code()`, sinon le 404 s'affiche après le 405.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : doccumentation sur `preg_match`, `intval` et les code d'erreur 405 et 404
- **Apprentissage (une phrase, avec vos mots)** : utilité de `preg_match` et `intval`

### Échange n° 3

- **Partie / niveau** : Partie 6, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : message de retour gerer avec arguement `retour`. valeur `erreur` si il y a eu un erreur, sinon `ok`
- **Prompt envoyé** : « on va remplacer la gestion des message de retour de l'enregistrement des pret par des session php qui sera initier dans action_retour puis lu dans action_enregistrer. les messages d'erreur RuntimeException doivent aussi etre remonter »
- **Réponse retenue (résumé)** : `?retour=ok|erreur` remplacé par un message en session (`$_SESSION['message_retour']`, avec `type` et `texte`).
  - action_retour : `session_start()`, message de succès après le `commit` ; `catch (RuntimeException $e)` remonte `$e->getMessage()` (ex. « Le prêt 3 a déjà été rendu. ») ; `catch (Exception $e)` garde un message générique pour les erreurs techniques. Prêt inconnu : page 404 avec le message "Le prêt {id} n'existe pas."
  - action_detail : `session_start()`, lecture du message puis `unset` (affiché une seule fois), transmis au gabarit à la place de `$_GET['retour']`.
  - page detail : une seule alerte `alert-<type>` avec le texte échappé.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : verification du code et teste d'un retour
- **Apprentissage (une phrase, avec vos mots)** : utilisation de session pour transmetre sans passer par get ou post

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Erreur 404 : Page introuvable.; seance-03\src\helpers.php; ligne 4 | `?q=cam` doit etre retirer pour `/equipements/3?q=cam` | replacer `rtrim` par `parse_url` |  |
| Erreur 404 : Page introuvable. afficher apres Erreur 405; seance-03\src\router.php; ligne 22 | le code continue a lire apres `erreur(405, 'Méthode non autorisée pour cette adresse.');` | ajouter `exit` |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  B
- **Démarche suivie** :  
    - ajout de `session_start()` et des `$_SESSION['message_retour']` avec leur type et texte dans action_enregistrer et action_retour
    - recuperation de `$_SESSION['message_retour']` dans action_detail pour on le met en variable `$message` et on l'efface
    - puis `$message` et envoyer en tant que donnée dans la vue
    - le message est alors afficher dans la page si elle existe
- **Résultat** (captures dans `journal/seance-03/captures/`) :  
    - journal\seance-03\captures\pret-enregistree.png
    - journal\seance-03\captures\retour-enregistree.png
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**
> le point d'entrer unique est le fichier unique accessible pas le navigateur. Il résout le problème d'exposer toutes les fichiers php existant.

**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**
> car elle est indiquer comme racine avec le parapetre `-t` de php

**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**
> il contient le chemin apres `http://localhost:8000`. pour isoler le chemin, on utilise `PHP_URL_PATH` de la fonction `parse_url`

**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**
> `404`: erreur not found; `405` : erreur method not allowed 

**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**
> `ob_start()` et `ob_get_clean()` a pour role de mettre en memoire les contenu html pour pourvoir les afficher dans layout via `$contenu`.

**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

---

## 9\. Bilan

- **Une notion maintenant claire** :  notion d'entrer unique, regex
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) : 40% 
- **Trois limites de mon code actuel (pour la séance 4\)** : 1\. 2\. 3\.  
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application  
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-03/` du dépôt public  
- [x] Captures dans `journal/seance-03/captures/`  
- [x] Sources placées dans `seance-03/`, commits poussés  
- [x] Tag `seance-03` créé et poussé