# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002439 |
| **Nom et prénom** | MAHAFALIARIMBOLA Fanomezantsoa |
| **Date** | 22/12/2026 |
| **Durée réelle** | ≈5h |
| **Dépôt public** | [https://github.com/FanouMah/m1-pret-materiel](https://github.com/FanouMah/m1-pret-materiel) |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | 09d0128 |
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
| 19h - 20h50 | 3 | rendre le formulaire fonctionnelle; ammelioration avec IA; mis a jour du journal |  |  |
| 21H50 - 22H25 | 4 | page detail dynamique; maj journal |  |  |
| 22h45 - 23h18 | 5 | utilisation des fichier include |  |  |
| ≈30min | 6 | ajout de la recherche par designation; ajoute re requete préparé; test des failles d'injection et XSS | liste vide quand $q est vide |requete sans $q si vide |
| ≈30min | 7 | ajout du formulaire de retour; creation de retour.php avec les traitement; ammelioration du traitement avec IA |  |  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : pour `php init.php` le résultat doit est la même car les DROP TABLE effacent les tables avant de les recréer. `PDO::ERRMODE_EXCEPTION` est un mode d'erreur qui lance une exception quand il y a une erreur. Le fichier `.sqlite` n'est pas versionné car il contient la base de donnée.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : entre `<?= ... ?>` et `<?php echo ... ?>` il n'y a auccune difference. ils sert tout les deux a afficher directement la valeur. `(int)` sert a convertir la valeur au type entier.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Apres une actualisation la page liste s'actualise sans aucune action. sans redirection, la page formulare renvoi la requete.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 31 pour header et 21 pour footer. `require` provoque une erreur et arrête tout si le fichier est introuvable tandis que `include` juste un avertissement. Les variables defini dans l'un est partager dans l'autre donc risque d'etre ecrasser si on le re defini.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : non, il faut aussi utiliser les echapement pour proteger contre les attaque XSS. Ils ne sont pas interchangeables car il sont completement different. l'echapement est au niveau du code html, prepare est au niveau du code sql.
---

## 3\. Tests du formulaire (partie 3\)

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide | avec les attributs html, les message d'erreur sont afficher par les input; sans les attributs html, les message d'erreurs que j'ai mis s'affiche en liste | oui |
| E-mail invalide | avec le type email, c'est le message html qui s'affiche; en type texte, c'est le message d'erreur que j'ai mis qui s'affiche `"L'e-mail doit être valide."` | oui |
| Retour antérieur à la sortie | message d'erreur `"La date de retour ne peut pas être antérieure à la date de sortie".` | oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | redirection vers la page liste et l'état de l'equipement change en `Prêté` | oui |
| Actualisation (F5) après enregistrement | la page liste s'actualise | oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | erreur `"L'équipement sélectionné n'est pas disponible."` | oui |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : 
```php
$sql = "SELECT * FROM equipements WHERE designation = '".$q."' ORDER BY reference";
$equipements = $pdo->query($sql)->fetchALL();
```
- **Recherche normale** (valeur saisie et résultat) :  
  - valeur : Caméra ;
  - résutat : seulement l'equipement Caméra qui s'affiche
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :  
  - requete :
    ```sql
    SELECT * FROM equipements WHERE designation = '' OR  '1' = '1' ORDER BY reference 
    ```
  - résultat : toutes les équipements
- **Correction appliquée** (copiez la ligne de code) :
  utilisation de `prepare`
    ```php
    $sql = "SELECT * FROM equipements WHERE designation = ? ORDER BY reference";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$q]);
    $equipements = $stmt->fetchAll();
    ```

- **Résultat après correction** : auccune resultat avec la recherche `' OR '1'='1`

### Expérience B : faille XSS

- **Ligne de code sans échappement** :  
    ```php
    <td><?= $pret['emprunteur'] ?></td>
    ```
- **Valeur enregistrée** :  `<script>alert('XSS')</script>`
- **Comportement observé dans la page** :  une alert avec le message "XSS" s'affiche a l'ouverture de la page.
- **Explication** : `$pret['emprunteur']` est par lue par HTML comme un code et le script JS est éxécuté.
- **Correction appliquée et résultat** : utilisation de la fonction e() qui utilise htmlspecialchars qui va convertire les caractères spéciaux en entités HTML.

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

### Échange n° 3

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 35 min, le formulaire fonctionne avec les les message d'erreur, l'insertion et les redirection.
- **Prompt envoyé** : « Analyse le code de @seance-02/formulaire.php , dit si il y a des element manquante par rapport aux exigece du cahier de charge ci dessous, explore des piste d'ammelioration pour le code. » (suivi du tableau des 9 exigences : GET/POST, liste des équipements disponibles, présélection `?equipement=3`, validation serveur, erreurs et valeurs conservées, transaction, requêtes préparées, échappement, redirection)
- **Réponse retenue** (résumé) : toutes les exigences étaient remplies sauf la 5 (valeurs saisies non conservées).
  - valeurs saisies reprises dans les champs, et échappées avec la fonction e();
  - traitement PHP placé avant le HTML, avec une seule connexion ;
  - disponibilité revérifiée dans la transaction (`rowCount()`) ;
  - message déplacé au-dessus du formulaire ;
  - contrôle du format des dates.
  Autres retouches : `NULL` pour des remarques vides, titre de la page, `form-label`, `aria-current` retiré du HTML, message si aucun équipement n'est disponible.
- **Réponse rejetée ou modifiée**, avec la raison :
  - **Message d'erreur technique** : L'IA suggère de l'afficher dans error_log() et montrer un message générique dans la page. J'ai décidé d'afficher dans la console JS (`console.error`), pour rester visible avec F12.
  - **Titre de la page** : "Nouveau prêt | Prêt de matériel" au lieu de "Nouveau prêt", pour correspondre aux autres pages.
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : par l'IA, `php -l` (aucune erreur de syntaxe), puis tests avec `php -S` et `curl` sur une **copie** du dossier.
  - Un POST valide redirige vers `liste.php` (302) et passe VP-001 à « Prêté ».
  - Un POST invalide affiche les 4 erreurs, mais les champs reviennent vides.
  - `?equipement=3` présélectionne le Raspberry Pi.
- **Apprentissage** (une phrase, avec vos mots) : optimisation et ammelioration de code selon certaint structure et fonctions.

### Échange n° 4

- **Partie / niveau** : partie 7, niveau 3
- **Essai seul avant le prompt** (durée, résultat) : 15min, retour fonctionnel
- **Prompt envoyé** : « qu'est sont les ammelioration possible pour la fonctionnalité de retour et qu'elles sont les limites du code actuel »
- **Réponse retenue** (résumé) :
  - Limites : `id_equipement` reçu du formulaire (falsifiable), prêt rendable plusieurs fois (pas de `date_retour_effective IS NULL`), pas de contrôle `rowCount()`, `"Disponible"` entre guillemets doubles (identifiant SQL), `CURRENT_DATE` en UTC, erreur technique ignorée et redirection sans message, `?>` final, pas de CSRF, pas d'état ni de remarque au retour.
  - Pistes : retrouver l'équipement depuis `prets`, conditions `IS NULL` et `etat = 'Prêté'` + `rowCount()`, `FILTER_VALIDATE_INT`, date locale `date('Y-m-d')`, message flash (`?retour=ok`), confirmation JS, badge « En retard », choix de l'état au retour, jeton CSRF plus tard.
  - Appliqué (priorités 1 et 2) dans `retour.php` : seul `id_pret` est posté (validé par `FILTER_VALIDATE_INT`), l'équipement est lu dans `prets`, refus d'un prêt déjà rendu, `UPDATE` protégés par `date_retour_effective IS NULL` et `etat = 'Prêté'` avec contrôle de `rowCount()`, `'Disponible'` entre apostrophes, date locale avec `date_default_timezone_set('Indian/Antananarivo')` + `date('Y-m-d')`, plus de `?>` final, redirection vers `detail.php?id=…&retour=ok|erreur`.
  - Dans `detail.php` : champ caché `id_equipement` supprimé, alerte Bootstrap de succès ou d'erreur selon `?retour=`.
- **Réponse rejetée ou modifiée**, avec la raison :
  - Journalisation avec `error_log()` non appliquée car l'erreur est déjà conservée dans `$erreur_technique`.
  - confirmation JS, badge « En retard », état et remarque au retour, jeton CSRF : non appliquées, pas pertinentes pour l'instant.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : par l'IA, relecture de `retour.php`, `detail.php` et `schema.sql`. Après correction, `php -l` (aucune erreur) et tests avec `php -S` et `curl` sur une **copie** du dossier : retour du prêt 3 → `retour=ok`, date du jour enregistrée et équipement « Disponible » ; même POST renvoyé → `retour=erreur` sans modification ; `id_pret=99` ou `abc` et GET → redirection vers `liste.php`.
- **Apprentissage** (une phrase, avec vos mots) : ajouter des controle plus strict pour les traitement et requetes et ajout des message de retour pour l'utilisateur.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Warning : Undefined variable $erreur_technique in {chemin}\m1-pret-materiel\seance-02\inc\footer.php on line 4 | $erreur_technique non definit dans la page liste pourtant footer.php l'appelle | ajoute de `<?php $erreur_technique = null; ?>` dans header.php et le retirer dans les autres pages | toujours declarer les variabler utiliser dans footer.php directement dans header.php |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A  
- **Démarche suivie** : 
  - ajout du formulaire post qui renvoi `id_pret` et `id_equipement` vers retour php
  - dans retour.php :
    - condition qui redirige vers liste.php si different de poste 
    - controle si les arguments post ne sont pas null, sinon redirection vers liste.php
    - requete da'ajout de la date de retour par la date actuelle et changement de l'etat de l'equipement en une transaction dans `try`
    - rollback si il y a une exception
    - redirection vers detail.php dans finally
- **Résultat** (captures dans `journal/seance-02/captures/`) : 
  - [avant](./captures/Capture%20d'écran%202026-12-23%20135619.png)
  - [apres](./captures/Capture%20d'écran%202026-12-23%20135633.png)
- **Limites constatées** : manque de controle

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**
- GET : les agrement sont éxplosé dans l'url, utiliser plutôt pour les requetes de lectures.
- POST : plus sécurisé car les argement ne sont pas éxposé. utiliser pour les requetes d'ecritures.

**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**
- pour se proteger contre les injection sql 

**3\. Rôle de `htmlspecialchars`, et faille évitée**
- convertie les caractères speciaux en entités HTML. XSS

**4\. Pourquoi rediriger après un POST réussi ?**
- pour que la requête ne soit pas re-envoyé quand on actualise la page

**5\. Différence entre `include` et `require`**
- `include` : non obligatoire
- `require` : obligatoire

**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**
 - les fichier ne doivent pas etre regrouper dans un meme repertoire mais doit etre structuré 
 - les affichage et traitement doivent etre séparer en differente fichier 

---

## 9\. Bilan

- **Une notion maintenant claire** : requête préparé, faille XSS
- **Une notion encore floue** :  PDO (toutes les syntaxe ne sont pas encore bien maitrisé)
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : - 
- **Part du travail assistée par l'IA** (estimation en %) :  25%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) : 
  - 1\. `$erreur_technique` est remis à `null` par `header.php`, l'erreur n'est jamais affichée
  - 2\. Le badge d'état et les noms d'état sont recopiés dans plusieurs fichiers
  - 3\. Le même code de transaction et de validation est réécrit dans chaque page
- **Question à poser en début de séance 3** : -

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☒ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-02/` du dépôt public  
- [x] Captures dans `journal/seance-02/captures/`  
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [ ] Tag `seance-02` créé et poussé