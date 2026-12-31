# Docker Learning Projects

A collection of five hands-on projects designed to learn Docker step by step, from serving a static HTML page to containerizing a Laravel API connected to a database.

## Learning Objectives

- Understand Docker images and containers.
- Write and customize Dockerfiles.
- Build images and run containers.
- Work with port mapping and bind mounts.
- Use Docker Compose to manage multiple services.
- Configure networks, volumes, and environment variables.
- Connect PHP applications to MySQL.
- Use health checks to monitor container readiness.
- Containerize a Laravel API and run PHPUnit tests.

## Projects Roadmap

### 1. `docker-static-page`

**Description:** A static HTML page served by Nginx.

**What you'll learn:**
- Writing a `Dockerfile`.
- Building images with `docker build`.
- Running containers with `docker compose`.

**Technologies:** HTML, Nginx, Docker.

---

### 2. `docker-php-hello`

**Description:** A simple PHP page that displays basic information using the nginx and php-fpm images.

**What you'll learn:**
- Copying application files with `COPY`.
- Setting the working directory with `WORKDIR`.
- Serving PHP pages with Nginx and PHP-FPM.

**Technologies:** PHP, Nginx, Docker.

---

### 3. `docker-mysql-phpmyadmin`

**Description:** A MySQL database with phpMyAdmin for database management, configured using Docker Compose.

**What you'll learn:**
- Defining multiple services with Docker Compose.
- Connecting containers through a Docker network.
- Persisting database data with volumes.
- Configuring services using environment variables.
- Accessing MySQL through phpMyAdmin.

**Technologies:** MySQL, phpMyAdmin, Docker Compose.

---
