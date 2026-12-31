
FROM nginx:1.31.11 AS web

WORKDIR /usr/share/nginx/html/src

COPY /src .

WORKDIR /etc/nginx/conf.d

ENV IP_PHPFPM=""

COPY default.conf .

EXPOSE 80/tcp

CMD ["sh", "-c", "sed -i 's/^[[:space:]]*fastcgi_pass.*/       fastcgi_pass '\"$IP_PHPFPM\"':9000;/' default.conf && exec nginx -g 'daemon off;'"]


FROM php:8.6.1-fpm AS php

WORKDIR /html/src

COPY /src .

