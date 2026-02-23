# LAB 5 — Accès aux Données avec PDO (CRUD sécurisé)

## 📚 Cours
Ingénierie Logicielle Web avec PHP 7 : Architecture Multicouche et Accès aux Données Sécurisé

---

## 🎯 Objectifs pédagogiques

Le lab met en place un accès données robuste en PHP 7 avec PDO: une connexion centralisée, des DAO sécurisés par requêtes préparées, une gestion structurée des exceptions avec journalisation, et des transactions atomiques démontrées. 
---

## ⚙️ Prérequis techniques

- PHP 7.x (7.2+ recommandé) avec extension pdo_mysql activée
- MySQL 5.7+ / 8.0+
- Accès CLI (PowerShell sous Windows) et droits pour créer une base MySQL
- Connaissances basiques du lab 1 (autoload minimal) et du lab 2 (POO)

---


## ⚙️ Setup du projet
```
project/
  bootstrap.php                 # (issu des LABs précédents ou minimal)
  config/
    db.php                      # configuration DB (DSN, user, pass)
  logs/
    pdo_errors.log              # journal d’erreurs PDO (sera créé si absent)
  src/
    Database/
      DBConnection.php
    Log/
      Logger.php
    Entity/
      Filiere.php
      Etudiant.php
    Dao/
      FiliereDao.php
      EtudiantDao.php
  test_dao.php                  # script console de tests CRUD + transactions
  sql/
    001_create_db.sql

```

## ▶️ Exemple d'exécution

Tableau Etudiant :

![Execution](1.PNG)

Tableau Filiere :

![Execution](2.PNG)

Execution :

![Execution](3.PNG)



