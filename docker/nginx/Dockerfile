FROM nginx:1.30.3-alpine AS base

EXPOSE 80

FROM base AS development

COPY docker/nginx/conf/development.conf /etc/nginx/conf.d/default.conf
