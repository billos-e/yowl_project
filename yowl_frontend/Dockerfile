# Étape 1 : image Node
FROM node:20 as build-stage

# # Étape 2 : répertoire de travail
# WORKDIR /app

# # Étape 3 : copier et installer les dépendances
# COPY package*.json .
# RUN npm install

# # Étape 4 : copier le reste du projet
# COPY . .

# # Étape 5 : lancer le serveur de développement Vue sur le port 3000
# CMD ["npm", "run", "dev", "--", "--port", "3000", "--host"]
# #---------------

# FROM node:16 as build-stage
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY ./ .
RUN npm run build

FROM nginx as production-stage
EXPOSE 3000
RUN mkdir /app
COPY nginx.conf /etc/nginx/conf.d/default.conf
COPY --from=build-stage /app/dist /app
