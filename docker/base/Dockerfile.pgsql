# Use the official Postgres image as a base
FROM postgres

# Add our custom init script
COPY ./init-db.sh /docker-entrypoint-initdb.d/
