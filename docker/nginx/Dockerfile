FROM --platform=linux/amd64 nginx:alpine AS production
ENV PHP_FPM_ADDRESS=localhost:9000
COPY --chown=nginx:nginx . /var/www/
COPY docker/nginx/templates/default.conf.template /etc/nginx/templates/

CMD ["nginx", "-g", "daemon off;"]