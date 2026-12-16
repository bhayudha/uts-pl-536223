# Stage 1: Build aplikasi Vue.js
FROM node:20.19.0-alpine AS build-stage

WORKDIR /app

ARG VITE_API_BASE_URL=http://127.0.0.1:8000/api
ENV VITE_API_BASE_URL=$VITE_API_BASE_URL

COPY package*.json ./
RUN npm ci

COPY . .
RUN npm run build

# Stage 2: Sajikan hasil build dengan Nginx non-root (unprivileged)
FROM nginxinc/nginx-unprivileged:1.31.7-alpine3.24 AS production-stage

USER root
RUN apk upgrade --no-cache

COPY --chown=nginx:nginx nginx.conf /etc/nginx/conf.d/default.conf
COPY --from=build-stage --chown=nginx:nginx /app/dist /usr/share/nginx/html

USER nginx

EXPOSE 8080

CMD ["nginx", "-g", "daemon off;"]
