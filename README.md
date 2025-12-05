# Atelier Virtualisation & Conteneurs Docker – Rapport de Synthèse

Ce rapport présente l'architecture mise en place, les commandes clés utilisées pour construire et déployer la stack, ainsi que les bonnes pratiques appliquées. Une section finale revient sur les difficultés rencontrées et les pistes d’amélioration possibles.

---

## 🏗️ Architecture de la Stack

La stack se compose de plusieurs services conteneurisés interagissant entre eux :

### **1. API **

* Développé pour exposer des endpoints accessibles aux autres composants.
* S'exécute dans un conteneur dédié.
* Communique principalement avec la base de données.

### **2. Base de données**

* Stocke les données persistantes.
* Volume Docker utilisé pour assurer la persistance au-delà de la durée de vie du conteneur.
* Séparée logiquement du backend pour une meilleure isolation.

### **3. Frontend**

* Interface web qui interagit avec le backend.
* Servi via un serveur web intégré ou Nginx selon l'implémentation.
* Déployé dans un conteneur allégé (souvent basé sur une image nginx:alpine).

### **Interactions principales**

* **Frontend → Backend** via HTTP.
* **Backend → Base de données** via un port interne du réseau Docker.
* **Proxy → Frontend/Backend** pour exposer l’application vers l’extérieur.

Le réseau défini dans `docker-compose.yml` permet l’isolation tout en assurant la communication interne entre services.

---

## ⚙️ Commandes Clés Utilisées

### **Construction des images**

```
nano docker-compose.yml
```

Copier dans le fichier yaml:

```
docker compose bversion: '3.8'

services:
  bdd:
    image: joris34/bdd:1.0.0
    container_name: api-bdd
    environment:
      MYSQL_ROOT_PASSWORD: root_password
      MYSQL_USER: api_user
      MYSQL_PASSWORD: api_password
      MYSQL_DATABASE: api_db
    ports:
      - "3306:3306"
    healthcheck:
      test: ["CMD", "mysqladmin", "ping", "-h", "localhost"]
      interval: 10s
      timeout: 5s
      retries: 5
    networks:
      - app-network
    restart: unless-stopped

  api:
    image: joris34/api:1.0.0
    container_name: api-backend
    environment:
      DB_HOST: bdd
      DB_PORT: 3306
      DB_USER: api_user
      DB_PASSWORD: api_password
      DB_NAME: api_db
    ports:
      - "5000:5000"
    depends_on:
      bdd:
        condition: service_healthy
    networks:
      - app-network
    healthcheck:
      test: ["CMD", "curl", "-f", "http://localhost:5000/health"]
      interval: 30s
      timeout: 10s
      retries: 3
      start_period: 5s
    restart: unless-stopped

  front:
    image: joris34/front:1.0.0
    container_name: api-frontend
    environment:
      API_HOST: api
      API_PORT: 5000
      API_PROTOCOL: http
    ports:
      - "80:80"
    depends_on:
      - api
    networks:
      - app-network
    healthcheck:
      test: ["CMD", "curl", "-f", "http://localhost/"]
      interval: 30s
      timeout: 10s
      retries: 3
      start_period: 5s
    restart: unless-stopped

networks:
  app-network:
    driver: bridgeuild
```

### **Démarrage et déploiement de la stack**

```
docker compose up -d
```

### **Arrêt des services**

```
docker compose down
```

### **Vérification des logs**

```
docker logs nom_du_conteneur
```

---

## 🧰 Bonnes Pratiques Suivies

### **1. Dockerfile multi‑étapes**

* Permet de séparer la phase de build et la phase d’exécution.
* Réduction significative du poids final de l’image.

### **2. Utilisation d’images légères (Alpine)**

* Améliore la rapidité de déploiement et réduit la surface d’attaque.

### **3. Fichier `.dockerignore`**

* Exclusion des fichiers inutiles (node_modules, logs, dossiers IDE…).
* Construction plus rapide et plus propre.

### **4. Réseau Docker dédié**

* Limite les accès extérieurs.
* Gestion fine des interactions entre services.

### **5. Volumes nommés pour la base de données**

* Assure la persistance.
* Simplifie la maintenance.

---

## 🚧 Difficultés Rencontrées

### **1. Gestion des dépendances entre services**

* Nécessité d’utiliser `depends_on:` dans le `docker-compose.yml`.
* Problèmes lorsque la base n'était pas totalement initialisée avant le lancement du backend.

### **2. Permissions et droits d’accès**

* Certaines commandes nécessitaient des droits supplémentaires (chown, chmod).
* Ajustements nécessaires dans Dockerfile et volumes.

### **3. Versions incompatibles d’images**

* Mises à jour d’images entraînant des erreurs au build.
* Résolution via le verrouillage des versions.

### **4. Poids trop élevé des images au début**

* Résolu grâce aux Dockerfile multi‑étapes.

---

## 📄 Conclusion

Ce projet a permis de comprendre et de pratiquer la virtualisation via Docker, la séparation des services, et les bonnes pratiques de conteneurisation. La stack est fonctionnelle, stable et relativement légère. Plusieurs pistes d’évolution permettraient de la rendre encore plus robuste, professionnelle et scalable.
