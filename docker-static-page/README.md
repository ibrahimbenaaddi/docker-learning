# docker-static-page

A simple static HTML page served using Nginx inside a Docker container.

This project is designed to introduce the basics of Docker, including writing a `Dockerfile`, building an image, running a container, and mapping ports.

## Learning Objectives
- Understand how a `Dockerfile` works.
- Build a Docker image using `docker build`.
- Serve a static HTML page using Nginx.


## Technologies

- **Docker** — Containerization.
- **Nginx** — Web server.
- **HTML** — Static web page.

## Getting Started

### 1. Clone the repository

```bash
git clone https://github.com/ibrahimbenaaddi/docker-learning.git
cd docker-learning
cd docker-static-page
```

### 2. Build the Docker image

```bash
docker build -t docker-static-page:1.1 .
```

### 3. Run the container

```bash
docker compose up -d
```

### 4. Open the web page

Visit the following URL in your browser:

```text
http://localhost:8080
```

## Cleanup

To stop and remove the container:

```bash
docker compose down
```

