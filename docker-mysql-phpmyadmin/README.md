# docker-mysql-phpmyadmin

A MySQL database and phpMyAdmin web interface running in separate Docker containers, managed using Docker Compose.

This project demonstrates how to configure services using environment variables, connect containers through a Docker network, and persist database data using volumes.

## Learning Objectives

- Use Docker Compose to manage multiple containers.
- Configure services using a `.env` file.
- Understand environment variables in Docker Compose.
- Connect phpMyAdmin to MySQL.
- Use Docker networks for service communication.
- Persist database data with Docker volumes.

## Technologies

- **Docker Compose** — Multi-container orchestration.
- **MySQL** — Relational database.
- **phpMyAdmin** — Web-based database management interface.


## Getting Started

### 1. Clone the repository

```bash
git clone https://github.com/ibrahimbenaaddi/docker-learning.git
cd docker-learning
cd docker-mysql-phpmyadmin
```

### 2. Configure environment variables

Create a `.env` file in the project root:

```dotenv
MYSQL_ROOT_PASSWORD=your_password
PMA_PORT=3306
```


### 3. Start the services

To build or pull the required images and start the services:

```bash
docker compose up -d
```

Docker Compose reads the default `.env` file for variable interpolation when processing `docker-compose.yaml`.

### 4. Open phpMyAdmin

Visit:

```text
http://localhost:8080
```
In login form use `root` and `MYSQL_ROOT_PASSWORD` that u have in `.env`


**Important:** Changing MySQL initialization variables in `.env` does not automatically change passwords or recreate databases in an existing initialized data volume. bc when u create at first the container and persist database data with Docker volume, that moment only password you have in `.env` first one you typed in `.env` you will be correct even if you change `MYSQL_ROOT_PASSWORD` and run docker compose down then run docker compose up -d, your password is the old and first that you use in login first time bc password is stored in volume

*note: sorry for my english i try my best to explain* 

## Cleanup

To stop and remove the container:

```bash
docker compose down
```
