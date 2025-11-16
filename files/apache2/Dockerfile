FROM ubuntu:latest

RUN apt update && apt install -y apache2 && apt clean

RUN a2enmod rewrite

CMD ["apachectl", "-D", "FOREGROUND"]
