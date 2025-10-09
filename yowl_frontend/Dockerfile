# Étape 1 : image Node
FROM node:20

# Étape 2 : répertoire de travail
WORKDIR /app

# Étape 3 : copier et installer les dépendances
COPY package*.json .
RUN npm install

# Étape 4 : copier le reste du projet
COPY . .

# Étape 5 : lancer le serveur de développement Vue sur le port 3000
CMD ["npm", "run", "dev", "--", "--port", "3000", "--host"]
