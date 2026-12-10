# My IP Address

A minimal PHP web app that displays your public IP address.

**Live:** [ip.venturini.codes](https://ip.venturini.codes)

---

## Local setup

### Requirements

- Docker & Docker Compose
- A Traefik instance running outside this project, attached to a Docker network and configured with a `web` entrypoint (port 80)

### 1. Copy the example env file

```bash
cp .env.example .env
```

### 2. Configure your environment

Edit `.env`:

```dotenv
DOMAIN=ip.local    # Local domain configured in your hosts file or local DNS
TRAEFIK_NETWORK=reverse-proxy       # Name of the external Docker network Traefik is attached to
PROJECT_SLUG=my-ip-address    # Used as the identifier for Traefik routers and services
```

### 3. Add a hosts entry (if not using `.localhost`)

Domains ending in `.localhost` resolve automatically on most systems. For anything else (e.g. `ip.local`), add an entry to your hosts file:

```bash
sudo sh -c 'echo "127.0.0.1 ip.local" >> /etc/hosts'
```

Replace `ip.local` with whatever you set as `DOMAIN` in your `.env`.

### 4. Symlink the local compose file

```bash
ln -s docker-compose.local.yml docker-compose.yml
```

### 5. Start the container

```bash
docker compose up -d --build
```

The app will be available at `http://ip.local`.

### Stopping

```bash
docker compose down
```

---

## Production setup

### Requirements

- Docker & Docker Compose
- A Traefik instance running outside this project, attached to a Docker network and configured with:
  - A `websecure` entrypoint (port 443)
  - A cert resolver named `letsencrypt` for automatic TLS

### 1. Copy the example env file

```bash
cp .env.example .env
```

### 2. Configure your environment

Edit `.env`:

```dotenv
DOMAIN=myapp.example.com      # Public domain the app should be served under
TRAEFIK_NETWORK=traefik       # Name of the external Docker network Traefik is attached to
PROJECT_SLUG=my-ip-address    # Used as the identifier for Traefik routers and services
```

### 3. Symlink the production compose file

```bash
ln -s docker-compose.prod.yml docker-compose.yml
```

### 4. Start the container

```bash
docker compose up -d --build
```

The app will be available at `https://<DOMAIN>` once Traefik picks up the configuration and issues a TLS certificate.

### Stopping

```bash
docker compose down
```

---

## How IP detection works

The IP is resolved from the following headers in order:

1. `X-Forwarded-For` — set by proxies and load balancers
2. `X-Real-IP` — set by Nginx
3. `REMOTE_ADDR` — direct connection fallback

When running behind Traefik, the real client IP will be passed via `X-Forwarded-For`.
