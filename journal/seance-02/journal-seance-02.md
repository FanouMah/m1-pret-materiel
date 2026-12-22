# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002439 |
| **Nom et prénom** | MAHAFALIARIMBOLA Fanomezantsoa |
| **Date** | 22/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | [https://github.com/FanouMah/m1-pret-materiel](https://github.com/FanouMah/m1-pret-materiel) |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | `8.3.38` |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 10h32 - 11h13 | 1 | completion des trous dans les fichiers; remplissage du journal |  |  |
| 11h30 - 11h55 | 2 | ajout de la liste dynamique php dans la page liste; mis a jour du journal |  |  |
|  | 3 |  |  |  |
|  | 4 |  |  |  |
|  | 5 |  |  |  |
|  | 6 |  |  |  |
|  | 7 |  |  |  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : pour `php init.php` le résultat doit est la même car les DROP TABLE effacent les tables avant de les recréer. `PDO::ERRMODE_EXCEPTION` est un mode d'erreur qui lance une exception quand il y a une erreur. Le fichier `.sqlite` n'est pas versionné car il contient la base de donnée.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : entre `<?= ... ?>` et `<?php echo ... ?>` il n'y a auccune difference. ils sert tout les deux a afficher directement la valeur. `(int)` sert a convertir la valeur au type entier.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3\. Tests du formulaire (partie 3\)

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide |  |  |
| E-mail invalide |  |  |
| Retour antérieur à la sortie |  |  |
| Prêt valide : prêt enregistré, état de l'équipement modifié |  |  |
| Actualisation (F5) après enregistrement |  |  |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement |  |  |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :  
- **Recherche normale** (valeur saisie et résultat) :  
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :  
- **Correction appliquée** (copiez la ligne de code) :  
- **Résultat après correction** :

### Expérience B : faille XSS

- **Ligne de code sans échappement** :  
- **Valeur enregistrée** :  
- **Comportement observé dans la page** :  
- **Explication** :  
- **Correction appliquée et résultat** :

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 5min,  complétion des trous dans schema.sql
- **Prompt envoyé** : « analyse schema.sql si toutes est correctes »
- **Réponse retenue** (résumé) : le schéma est correct et cohérent, sans modification du fichier.
- **Réponse rejetée ou modifiée**, avec la raison : aucune pour l'instant
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : par l'IA, exécution de `schema.sql` avec PHP et SQLite en mémoire.
- **Apprentissage** (une phrase, avec vos mots) : aucune pour l'instant

### Échange n° 2

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 15min, recherche dans la documentation de php trop long.
- **Prompt envoyé** : « analyse @seance-02/init.php , suggere les éléments a remplir pour les tours "___" et explique pourquoi »
- **Réponse retenue** (résumé) : explication sans modifier le fichier.
  - Ligne 9 : `exec`, qui exécute du SQL sans résultat à lire et accepte plusieurs requêtes séparées par `;` (tout `schema.sql`). `query` n'en exécute qu'une seule, et `prepare` est fait pour une requête avec des paramètres.
  - Ligne 11 : `fetchColumn`, qui renvoie directement la valeur de la première colonne de la première ligne (le `COUNT(*)`), au lieu d'un tableau comme `fetch`.
- **Réponse rejetée ou modifiée**, avec la raison : aucune pour l'instant
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : à faire : execution de `php init.php` puis le message « Base créée : 4 équipements » s'affiche correctement.Le fichier `data/pret.sqlite` apparaît dans seance-02\data.
- **Apprentissage** (une phrase, avec vos mots) : `exec` est utiliser pour plusieurs requetes. `fetchColumn` renvoi juste la première colonne de la première ligne.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  
- **Résultat** (captures dans `journal/seance-02/captures/`) :  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**

**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**

**3\. Rôle de `htmlspecialchars`, et faille évitée**

**4\. Pourquoi rediriger après un POST réussi ?**

**5\. Différence entre `include` et `require`**

**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

---

## 9\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) : 1\. 2\. 3\.  
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-02/` du dépôt public  
- [ ] Captures dans `journal/seance-02/captures/`  
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [ ] Tag `seance-02` créé et poussé