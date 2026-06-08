

## Prérequis

- PHP installé (version 8.0 ou supérieure)
- Composer installé
- Un terminal (PowerShell, bash...)

---

## Structure du projet
test-unitaire-php-debutant/
├── src/
│   └── Math.php
├── tests/
│   └── MathTest.php
├── images/
├── vendor/
├── composer.json
└── README.md

---

## Étapes de réalisation

---

## 1. Initialisation du projet avec Composer

La commande `composer init` permet de créer le fichier `composer.json`
qui décrit le projet et ses dépendances.
On renseigne le nom du projet, la description et l'auteur.

```bash
composer init
```
![alt text](images/image.png)

### 2. Installation de PHPUnit

PHPUnit est installé en tant que dépendance de développement
avec l'option `--dev`.

```bash
composer require --dev phpunit/phpunit
```
![alt text](images/image2.png)

### 3. Création de la classe Math

Le fichier `src/Math.php` contient la classe `Math` avec une méthode
`add($a, $b)` qui retourne la somme de deux nombres.
Le namespace `App` permet à Composer de trouver automatiquement
le fichier grâce à la configuration PSR-4 dans `composer.json`.

![alt text](images/image3.png)

### 4. Création du fichier de test

Le fichier `tests/MathTest.php` contient la classe `MathTest` qui étend
`TestCase` de PHPUnit. La méthode `testAdd()` vérifie que `2 + 3 = 5`
grâce à `assertEquals()`.
![alt text](images/image4.png)

### 5. Lancement des tests — Succès ✅

Après avoir régénéré l'autoloader avec `composer dump-autoload`,
on lance les tests avec PHPUnit.
Le test passe en vert : la méthode `add()` retourne bien `5` pour `2 + 3`.
![alt text](images/image5.png)

### 6. Simulation d'une erreur — Échec ❌

Pour comprendre le comportement de PHPUnit en cas d'erreur,
on modifie volontairement la méthode `add()` pour qu'elle retourne
une mauvaise valeur, par exemple `$a / $b` au lieu de `$a + $b`.
![alt text](images/image6.png)
