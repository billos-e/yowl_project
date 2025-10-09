<!-- Logo du projet -->
<p align="center">
  <img src="" alt=" Logo yowl" width="150"/>
</p>

<h1 align="center">💬 YOWL</h1>
<p align="center">
YOWL est une plateforme web qui permet aux utilisateurs de réagir, discuter et partager leurs avis sur tout type de contenu présent sur Internet : articles, vidéos, posts, ou pages web.
</p>

<!-- Badges -->
<p align="center">
<img src="https://logo.svgcdn.com/d/laravel-original-wordmark.png" alt="Laravel" width="20">
<img src="https://upload.wikimedia.org/wikipedia/commons/0/0f/Vue.js_Logo_2.svg" alt="Vue.js" width="20">
<img src="https://upload.wikimedia.org/wikipedia/commons/6/60/Tailwind_CSS_Logo.svg" alt="Tailwind CSS" width="20">
<img src="https://upload.wikimedia.org/wikipedia/commons/8/87/MySQL_textlogo.svg" alt="MySQL" width="20">

</p>

---

## 📌 Fonctionnalités

- **Gestion complète des utilisateurs** : inscription, connexion, profils personnalisés et authentification sécurisée  
- **Système universel de commentaires** sur n’importe quelle URL du web  
- **Fil d’actualité communautaire** avec filtres de recherche et tri   
- **Système de réactions sociales** (like, dislike etc.)  
- **Fonction de suivi entre utilisateurs** pour suivre les activités des profils qui vous intéressent  
- **Modération manuelle** des contenus pour garantir un espace respectueux et de qualité  
- **Tableau de bord analytique (KPI)** pour suivre les performances et l’engagement  
- **Tableau de bord administrateur** pour la gestion des utilisateurs  
- **API RESTful** pour l’intégration avec d’autres applications ou services  
- **Extension de navigateur** permettant de commenter directement n’importe quel site visité, sans quitter la page



## 🛠️ Technologies utilisées

- **Framework php** : Laravel
- **Framework js** : vue js
- **Backend & services** : mysql (Authentication, stockage des données)
- **Hébergement** :  Laravel Cloud 
- **Authentification** : Email/Mot de passe

---

## 📥 Installation

```bash

# 1. Cloner le projet
 git clone https://github.com/EpitechCodingAcademyPromo2025/C-DEV-160-COT-1-1-yowl-bill.ahognonvi.git


```
# 2. Aller dans le dossier du projet
```

cd yowl


```
##   Option 1 — Installation manuelle sans Docker
```

# --- Backend ---

cd yowl-backend

composer install

php artisan serve


# --- Frontend ---

cd ../yowl-frontend

npm install

npm run dev

```
##  Option 2 — Lancer en mode développement avec Docker

Le projet a été dockerisé pour simplifier le développement local.

Assurez-vous d’être dans le dossier racine du projet (là où se trouve le fichier docker-compose.yml), puis exécutez :

```

docker compose up --build

```

## Cela lancera automatiquement :


```

le serveur Laravel (backend)

l’application Vue.js (frontend)

la base de données MySQL

```
---
## Les services seront accessibles depuis :


```

Backend Laravel → http://localhost:9000

Frontend Vue.js → http://localhost:3000

```

## Prérequis

- Docker installé
-Laravel installé
-Node js installé
- Mysql installé



## Remarque :
Le fichier docker-compose.yml gère automatiquement tous les services nécessaires au développement.


---
## Developper by IMPROVERS

### 👤 Members:

#### HOUNDENOU Josue 
- **Email:** josue.houndenou@epitech.eu
- **Portfolio:** https://josuehoundenou.com/


#### DOHA Cadnel
- **Email:** cadnel.doha@epitech.eu
- **Portfolio:**

  
#### AHOGNONVI Bill
- **Email:** bill.ahognonvi@epitech.eu
- **Portfolio:** 

#### AHISSOU Elvis
- **Email:** elvis.ahissou@epitech.eu
- **Portfolio:** []()
  
## 🤝 Contribuer

Les contributions sont les bienvenues !
1. Forkez le projet
2. Créez une branche (`git checkout -b feature/ma-feature`)
3. Committez (`git commit -m "FEAT: Add a new functionnalities`)
4. Poussez (`git push origin feature/ma-feature`)
5. Ouvrez une Pull Request

---

## 📄 Licence

Ce projet est sous licence **MIT** – voir le fichier [LICENSE](LICENSE).

---

<p align="center">© 2025 YOWL – le web révolutionné</p>
