# Dockerfile - Base de données MySQL

FROM mysql:8.0-debian

ENV MYSQL_ROOT_PASSWORD=root_password \
    MYSQL_DATABASE=api_db \
    MYSQL_USER=api_user \
    MYSQL_PASSWORD=api_password

EXPOSE 3306

CMD ["mysqld"]
