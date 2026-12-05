FROM nginx:1.30.3-alpine AS base

EXPOSE 80

FROM base AS development

COPY infra/docker/nginx/conf/development.conf /etc/nginx/conf.d/default.conf
