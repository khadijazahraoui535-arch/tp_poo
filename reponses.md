# Réponses TP 4 - Programmation Orientée Objet en PHP

## Partie 0 - La première classe
- **0.3 :** Non, `$v1` et `$v2` ne partagent pas la même valeur de `$marque`. Chaque objet est une instance indépendante de la classe `Voiture` et dispose de son propre espace mémoire pour ses attributs.

---

## Partie 1 - Visibilité et encapsulation : la classe `Personne`
- **1.1 :** Les appels `echo $p->getName();` et `echo $p->nom;` fonctionnent car ces membres sont `public`. En revanche, les lignes `echo $p->cin;`, `echo $p->dateNaissance;` et `echo $p->getAge();` déclenchent chacune une erreur fatale (`Fatal error: Uncaught Error: Cannot access private property/method Personne::...`) car ces membres sont déclarés `private`.
- **1.2 :** Laisser `cin` en `public` permettrait à n'importe quel code extérieur de lire ou modifier librement cette donnée sensible sans contrôle ni validation, ce qui brise le principe d'encapsulation.
- **1.3 :** Non, `getAge()` n'est pas inutile : bien qu'inaccessible depuis l'extérieur, elle peut être appelée par d'autres méthodes internes de la classe `Personne` (par exemple dans `__toString()` à la Partie 4).
- **1.4 :** Non, le comportement depuis l'extérieur de la classe ne change pas : un attribut `protected` reste inaccessible depuis l'extérieur (provoque une `Fatal error`), mais devient accessible aux classes filles qui héritent de `Personne`.

---

## Partie 2 - Constructeurs et destructeur
- **2.1.a :** `new Voiture("Noire")` fonctionne et utilise la valeur par défaut `0` pour `$vitesse`. En revanche, `new Voiture(120)` génère une `TypeError` (en mode strict) ou convertit `120` en chaîne `"120"` pour `$couleur` au lieu de l'affecter à `$vitesse`, car les arguments sont passés par position (il faut utiliser les arguments nommés `new Voiture(vitesse: 120)`).
- **2.1.b :** La promotion de propriétés (PHP 8) permet de déclarer, typer et initialiser les attributs directement dans la signature du constructeur, ce qui évite la répétition du code et améliore la lisibilité.
- **2.2.a :** PHP génère une `Fatal error: Cannot redeclare Personne::__construct()` car PHP ne supporte pas la surcharge de méthodes (*overloading*) : une classe ne peut posséder qu'un seul constructeur.
- **2.2.b :** On utilise un seul constructeur avec des valeurs par défaut pour tous les paramètres (ex. `public function __construct(string $nom = "", string $prenom = "", ...)`).
- **2.2.c :** Une méthode statique de fabrique (*named constructor*) est une méthode `public static` qui crée et retourne une instance de la classe (`new self(...)` ou `new static(...)`) à partir d'un format spécifique, comme `Personne::depuisTableau(array $data)`.
- **2.3.a :** L'ordre d'affichage est :
  1. `Voiture Blanche créée.`
  2. `Voiture Blanche détruite.` (déclenché immédiatement par `unset($maVoiture)`)
  3. `Fin du script.`
- **2.3.b :** Sans `unset($maVoiture)`, l'objet est détruit automatiquement à la fin de l'exécution du script : `"Fin du script."` s'affiche donc **avant** `"Voiture Blanche détruite."`.
- **2.3.c :** À la fin du script, sans `unset()`, les objets sont généralement détruits dans l'ordre inverse de leur création (LIFO : `$b` puis `$a`).

---

## Partie 3 - Surcharge de propriétés : `__get`, `__set`, `__isset`, `__unset`
- **3.2 :** Sans `__set()`, écrire `$p->nom = "X"` sur un attribut `private` provoque une `Fatal error: Cannot access private property`. Avec `__set()`, PHP intercepte l'affectation et exécute automatiquement la logique définie dans `__set()`.
- **3.3 :** Oui, un `__set()` générique sans contrôle permet de modifier n'importe quelle propriété privée sans restriction, ce qui contourne l'encapsulation. Pour éviter cela, il faut filtrer les propriétés autorisées et valider les valeurs avant affectation.

---

## Partie 4 - Représentation textuelle : `__toString`
- **4.1 :** `getAge()` fonctionne dans `__toString()` car un membre `private` est accessible depuis n'importe quelle méthode appartenant à la **même classe** (`Personne`).
- **4.2 :** Si `__toString()` retourne un entier au lieu d'une chaîne (`string`), PHP lève une `TypeError` (si le type de retour `: string` est déclaré) ou convertit implicitement l'entier en chaîne si le typage strict n'est pas activé.
- **4.3 :** L'intérêt de `__toString()` est d'être appelé automatiquement dès que l'objet est utilisé dans un contexte de chaîne de caractères. Deux situations pratiques :
  1. Affichage direct avec `echo $p;` ou interpolation dans une chaîne (`"Étudiant : $p"`).
  2. Concaténation avec d'autres chaînes (`"Profil -> " . $p`) ou affichage dans des logs / messages d'erreur.

---

## Partie 5 - Sérialisation : `__serialize` et `__unserialize`
- **5.1 :** Non, `$motDePasse` ne figure pas dans la chaîne sérialisée car `__serialize()` ne retourne que `'nom'` et `'age'`.
- **5.2 :** En commentant `__serialize()`, PHP sérialise **tous** les attributs de l'objet, y compris `$motDePasse` en clair (`"secret123"`). Cela représente un risque majeur de fuite de données sensibles si la chaîne sérialisée est stockée dans un fichier, un cache ou une session accessible.
- **5.3 :** Après `unserialize()`, `$motDePasse` vaut `""` (chaîne vide). Dans une vraie application, il faut soit recharger le mot de passe haché depuis la base de données, soit obliger l'utilisateur à se réauthentifier pour les actions sensibles.
- **5.4 :** Il ne faut jamais appeler `unserialize()` sur des données provenant de l'utilisateur car un attaquant peut forger une chaîne sérialisée malveillante pour instancier des objets arbitraires et déclencher des méthodes magiques (`__destruct()`, `__wakeup()`), menant à l'exécution de code arbitraire (**PHP Object Injection**). L'alternative sécurisée est d'utiliser le format JSON via `json_encode()` et `json_decode()`.

---

## Partie 6 - Héritage : la classe `Etudiant`
- **6.1.b :** Non, on ne peut pas appeler `$c->miauler()` car `$c` est une instance de `Chien`, et `miauler()` est définie uniquement dans la classe sœur `Chat` (aucun lien d'héritage entre `Chien` et `Chat`).
- **6.2.a :** Si on supprime `parent::__construct($nom)`, l'attribut `$nom` hérité de `Personne` n'est pas initialisé (il reste `null` ou non initialisé, provoquant une `Error: Typed property Personne::$nom must not be accessed before initialization` lors de l'appel à `presentation()`).
- **6.2.b :** `$nom` est `protected` afin que la classe fille `Etudiant` puisse y accéder directement tout en le gardant inaccessible depuis l'extérieur.
- **6.3.a :**
  1. Redéfinir `afficher()` dans `Fille` : `Fatal error: Cannot override final method Base::afficher()`.
  2. Étendre `Outil` (`class SousOutil extends Outil`) : `Fatal error: Class SousOutil cannot extend final class Outil`.
  3. Modifier `$p->reference = "REF-002"` : `Fatal error: Cannot modify readonly property ...::$reference`.
- **6.3.b :**
  - Exemple pour `readonly` : l'identifiant unique d'un utilisateur (`id`), un numéro ISBN ou une date de création fixée à l'instanciation.
  - Exemple pour `final` : une classe de sécurité/authentification ou de calcul cryptographique dont le comportement ne doit pas être altéré par héritage.
- **6.4.a :** L'appel à `$this->getAge()` depuis `Etudiant` échoue (`Call to private method Personne::getAge()`) car `getAge()` est `private` dans `Personne`. Il faut changer sa visibilité en `protected` (ou `public`).
- **6.4.b :** Même si `Etudiant` hérite de `Personne`, un attribut `private` est strictement réservé à la classe qui le déclare (`Personne`) et reste invisible pour ses classes filles.
- **6.4.c :** Réutiliser `parent::__toString()` évite la duplication de code (principe DRY) et garantit que si le format d'affichage de `Personne` évolue, `Etudiant` en bénéficie automatiquement.

---

## Partie 7 - Mise en pratique : le compte bancaire
- **7.1 :** Erreur de syntaxe dans `un_an()` : il manque un opérateur entre `$this->montant` et `1` dans `($this->montant 1 * $this->interet / 100)`.
- **7.2 :** La formule mathématique correcte après un an avec un intérêt annuel de $t\%$ est :
  $$montant = montant \times \left(1 + \frac{t}{100}\right)$$
- **7.3 :** Non, l'ordre `($interet, $montantInitial)` est inversé par rapport à l'énoncé (« un montant initial et un intérêt »). Cela crée un risque élevé d'inversion des valeurs lors de l'instanciation, faussant totalement les calculs financiers.

---

## Questions de synthèse
1. **Différence entre une classe et un objet :** Une **classe** est un modèle (plan de conception) qui définit la structure (attributs) et le comportement (méthodes). Un **objet** est une instance concrète créée en mémoire à partir de cette classe via le mot-clé `new`.
2. **Trois avantages de la POO par rapport au procédural :**
   - Meilleure organisation et modularité du code (regroupement des données et des traitements).
   - Réutilisabilité et extensibilité grâce à l'héritage et au polymorphisme.
   - Protection et intégrité des données grâce à l'encapsulation.
3. **Pourquoi déclarer les attributs en `private` ou `protected` :** Pour garantir l'encapsulation, empêcher les modifications incohérentes depuis l'extérieur et contrôler l'accès via des accesseurs/mutateurs validés.
4. **Différence entre `private` et `protected` avec l'héritage :** Un membre `private` n'est accessible **que** dans la classe où il est déclaré, tandis qu'un membre `protected` est accessible dans la classe mère **et** dans toutes ses classes filles.
5. **Visibilité des méthodes magiques :** Oui, toutes les méthodes magiques en PHP doivent être déclarées `public` (sinon PHP émet un avertissement et ignore la méthode), à l'exception de `__construct()`, `__destruct()` et `__clone()` qui peuvent être `private` ou `protected` (par exemple pour le patron de conception *Singleton*).