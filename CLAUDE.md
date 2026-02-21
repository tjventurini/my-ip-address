# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

A minimal single-file PHP app that displays the visitor's public IPv4 and IPv6 address. It runs in a Docker container behind a Traefik reverse proxy.

## Running locally

Requires Docker, Docker Compose, and an external Traefik instance attached to a Docker network with a `web` entrypoint on port 80.

```bash
cp .env.example .env        # then edit .env as needed
ln -s docker-compose.local.yml docker-compose.yml
docker compose up -d --build
```

The app is served at `http://<DOMAIN>` (default: `http://ip.localhost`).

Domains ending in `.localhost` resolve automatically. For any other domain (e.g. `ip.local`), add a hosts entry first:

```bash
sudo sh -c 'echo "127.0.0.1 <DOMAIN>" >> /etc/hosts'
```

```bash
docker compose down         # stop
docker compose logs -f app  # view logs
```

## Environment variables (`.env`)

| Variable | Description |
|---|---|
| `DOMAIN` | Hostname the app is served under |
| `TRAEFIK_NETWORK` | External Docker network Traefik is attached to |
| `PROJECT_SLUG` | Identifier used for Traefik router/service labels |

## Architecture

The entire application is a single file, [index.php](index.php), which:

1. Resolves the client IP from `X-Forwarded-For` → `X-Real-IP` → `REMOTE_ADDR` (in that order). For `X-Forwarded-For`, only the first address in the comma-separated list is used.
2. Classifies the IP as IPv4, IPv6, or IPv4-mapped IPv6 (`::ffff:x.x.x.x` is unwrapped to plain IPv4).
3. Renders an HTML page showing both IPv4 and IPv6 cards (dimmed if not detected).

The [Dockerfile](Dockerfile) uses `php:8-apache` and copies only `index.php` into the web root. There are no dependencies, build steps, or package managers.

Two compose files handle routing differences:
- [docker-compose.local.yml](docker-compose.local.yml) — HTTP only (`web` entrypoint, port 80)
- [docker-compose.prod.yml](docker-compose.prod.yml) — HTTPS with automatic TLS via a `letsencrypt` cert resolver (`websecure` entrypoint, port 443)

`docker-compose.yml` is a symlink to whichever compose file is active (gitignored).
