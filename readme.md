# 📚 Bibliothèque — Gestion de Livres (PHP & PDO)

Un projet web simple de gestion de livres développé en PHP avec PDO et MySQL, réalisé dans le cadre de la préparation à l'examen EFM — Module 107 (Sites Web Dynamiques) — OFPPT.

---

## 🗂️ Structure du projet

```
bibliotheque/
│
├── config.php          # Connexion à la base de données (PDO)
├── lister.php          # Afficher tous les livres
├── ajouter.html        # Formulaire d'ajout d'un livre
├── ajouter.php         # Traitement de l'ajout
├── modifier.php        # Rechercher un livre à modifier
├── saveModifier.php    # Enregistrer la modification
└── supprimer.php       # Supprimer un livre
```

---

## 🗄️ Base de données

**Nom de la BD :** `bibliotheque`

**Table :** `livres`

| Colonne      | Type          | Description              |
|--------------|---------------|--------------------------|
| `id_livre`   | INT (PK)      | Identifiant du livre     |
| `titre`      | VARCHAR(100)  | Titre du livre           |
| `auteur`     | VARCHAR(50)   | Auteur du livre          |
| `prix`       | FLOAT         | Prix du livre            |
| `categorie`  | VARCHAR(50)   | Catégorie du livre       |

### Script SQL :

```sql
CREATE DATABASE bibliotheque;

USE bibliotheque;

CREATE TABLE livres (
    id_livre INT PRIMARY KEY,
    titre VARCHAR(100),
    auteur VARCHAR(50),
    prix FLOAT,
    categorie VARCHAR(50)
);
```

---

## ⚙️ Installation

### Prérequis
- WAMP / XAMPP installé
- PHP 7+
- MySQL

### Étapes

**1.** Cloner le projet dans le dossier `www` de WAMP :
```bash
git clone https://github.com/ton-username/bibliotheque.git
```

**2.** Créer la base de données dans **phpMyAdmin** en exécutant le script SQL ci-dessus.

**3.** Vérifier le fichier `config.php` :
```php
<?php
$srv  = "localhost";
$db   = "bibliotheque";
$user = "root";
$pw   = "";
$cnx  = new PDO("mysql:host=$srv;dbname=$db", $user, $pw);
?>
```

**4.** Ouvrir le navigateur et accéder à :
```
http://localhost/bibliotheque/lister.php
```

---

## 🚀 Fonctionnalités

| Fonctionnalité | Fichier | Description |
|---|---|---|
| ✅ Lister | `lister.php` | Affiche tous les livres dans un tableau HTML |
| ✅ Ajouter | `ajouter.html` + `ajouter.php` | Ajoute un nouveau livre avec validation |
| ✅ Modifier | `modifier.php` + `saveModifier.php` | Recherche et modifie un livre existant |
| ✅ Supprimer | `supprimer.php` | Supprime un livre par son ID |

---

## 🔒 Sécurité

- Utilisation de **PDO prepare() + bindValue()** pour prévenir les injections SQL
- Validation des champs vides avec `empty()`
- Vérification des valeurs numériques avec `is_numeric()`
- Vérification de l'unicité de l'ID avant insertion

---

## 📸 Aperçu

### Liste des livres
```
┌──────────┬───────────────┬──────────┬───────┬────────────┐
│ ID       │ Titre         │ Auteur   │ Prix  │ Catégorie  │
├──────────┼───────────────┼──────────┼───────┼────────────┤
│ 1        │ Le Petit Prince│ St-Exup.│ 12.99 │ Roman      │
│ 2        │ 1984          │ Orwell   │ 9.99  │ Politique  │
└──────────┴───────────────┴──────────┴───────┴────────────┘
```

---

## 🛠️ Technologies utilisées

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)

---

## 👨‍💻 Auteur

Projet réalisé dans le cadre de la formation **DEV - TS** à l'**OFPPT**
Préparation à l'examen **EFM Regional N°107 — Sites Web Dynamiques**

---

## 📄 Licence

Ce projet est open source — libre d'utilisation à des fins éducatives.