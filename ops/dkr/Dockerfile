# Dockerfile for PHP app using FrankenPHP
# Uses the pre-built DCLM base image with all extensions included.
# Build the base image first: see dkr/Dockerfile-frankenphp-base

ARG APP_SRC_DIR=code
ARG FRANKENPHP_IMAGE=img.dclmict.org/dclm/frankenphp:8.3

# ─── Composer stage (only runs if composer.json exists) ───
FROM composer:latest AS vendor
ARG APP_SRC_DIR
WORKDIR /app
# Copy composer files if present, install deps. If no composer.json, just
# create an empty vendor/ so the COPY below doesn't fail.
COPY ./${APP_SRC_DIR}/composer.jso[n] ./${APP_SRC_DIR}/composer.loc[k] ./
RUN if [ -f composer.json ]; then \
      composer install --no-dev --no-interaction --no-scripts --optimize-autoloader; \
    else \
      mkdir -p vendor; \
    fi

# ─── Runtime stage ───
FROM ${FRANKENPHP_IMAGE} AS prod
ARG APP_SRC_DIR

WORKDIR /app

# Custom Caddyfile with extensionless PHP routing
COPY ./ops/php/Caddyfile /etc/caddy/Caddyfile

# Copy application code into the public directory
COPY --chown=www-data:www-data ./${APP_SRC_DIR}/ /app/public/

# Overlay vendor/ from the composer stage (no-op if empty)
COPY --chown=www-data:www-data --from=vendor /app/vendor /app/public/vendor

EXPOSE 3000
ENV SERVER_NAME=":3000"

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
