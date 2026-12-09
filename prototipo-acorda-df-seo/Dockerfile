FROM nginx:1.27-alpine

COPY nginx.conf /etc/nginx/conf.d/default.conf
COPY index.html sitemap.xml robots.txt news-sitemap.xml /usr/share/nginx/html/
COPY css /usr/share/nginx/html/css
COPY img /usr/share/nginx/html/img
COPY previas /usr/share/nginx/html/previas

EXPOSE 80
