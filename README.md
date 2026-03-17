# FarmPoint

FarmPoint is now configured for Docker-based builds and Docker Hub deployment.

## 1) Local Docker Run (App + MySQL)

1. Create a Docker env file:

```bash
cp .env.docker.example .env.docker
```

2. Start the stack:

```bash
docker compose up --build -d
```

3. Open the app:

```text
http://localhost
```

Optional: start bot together with app + DB

```bash
docker compose --profile bot up -d
```

Container names are fixed for reliability:

- `farmpoint` (Laravel app)
- `farmpoint-db` (MySQL)
- `farmpoint-bot` (Telegram bot, optional profile)

The container entrypoint supports:

- `RUN_MIGRATIONS=true` to run `php artisan migrate`
- `RUN_SEEDERS=true` to run `php artisan db:seed`
- `RUN_MIGRATE_SEED=true` to run `php artisan migrate --seed`

## 2) Build and Push to Docker Hub

1. Log in to Docker Hub:

```bash
docker login
```

2. Build your production image (replace `YOUR_DOCKERHUB_USERNAME`):

```bash
docker build -t YOUR_DOCKERHUB_USERNAME/farmpoint:latest .
```

3. Push the image:

```bash
docker push YOUR_DOCKERHUB_USERNAME/farmpoint:latest
```

Optional version tagging:

```bash
docker tag YOUR_DOCKERHUB_USERNAME/farmpoint:latest YOUR_DOCKERHUB_USERNAME/farmpoint:v1.0.0
docker push YOUR_DOCKERHUB_USERNAME/farmpoint:v1.0.0
```

## 3) Pull and Run on AWS (EC2)

1. SSH into your EC2 instance and install Docker if needed.

2. Pull your image:

```bash
docker pull YOUR_DOCKERHUB_USERNAME/farmpoint:latest
```

3. Create an environment file on the server (example: `.env.prod`) with production values.

4. Run migrations and seeders first (one-time, before app startup):

```bash
docker run --rm --env-file .env.prod YOUR_DOCKERHUB_USERNAME/farmpoint:latest php artisan migrate --seed --force
```

5. Run the app container:

```bash
docker run -d \
	--name farmpoint \
	-p 80:80 \
	--env-file .env.prod \
	YOUR_DOCKERHUB_USERNAME/farmpoint:latest
```

If you use RDS/MySQL, set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env.prod`.

## 4) Included Docker Files

- `Dockerfile`: multi-stage build (Composer deps + Vite build + Apache/PHP runtime).
- `docker/entrypoint.sh`: first-run setup and optional migrations.
- `docker/php/php.ini`: runtime PHP tuning.
- `docker-compose.yml`: local app + MySQL stack.
- `.env.docker.example`: dockerized env template.
- `.dockerignore`: optimized build context.