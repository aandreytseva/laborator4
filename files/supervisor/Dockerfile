FROM ubuntu:latest

RUN apt update && apt install -y supervisor && apt clean

CMD ["/usr/bin/supervisord", "-n"]
