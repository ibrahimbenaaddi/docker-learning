
FROM nginx:1.31.11

WORKDIR /usr/share/nginx/html/app

COPY static_page.html .

WORKDIR /etc/nginx/conf.d

COPY default.conf .

EXPOSE 80/tcp
