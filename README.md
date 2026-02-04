
# Docker WordPress (FPM Edition)

- Use the FPM version of WordPress
- Nginx as web server
- MariaDB as the dataabase- Traefik as reverse-proxy with self-signed certificate

Create network in it not exists:
```cosole
docker network create traefik
```

1. Bring up the Database and allow it to create database, tables and user
```cosole
docker compose -f docker-traefik-compose.yml -p {example} up database -d 
```

2. Clone your repository to the directory public
```cosole
git clone git@github.com:user/repo.git public
```

3. Restore database
```cosole
gunzip < db_backup.sql.gz | docker exec -i {example}-database-1 mariadb -u root -psecurity wordpress_db
```

4. Set URL for development
At first check:
```cosole
docker compose run --rm wp-cli search-replace 'https://example.com' 'https://localhost' --all-tables --dry-run
```
and then replace:
```cosole
docker compose run --rm wp-cli search-replace 'https://example.com' 'https://localhost' --all-tables
```
If you are using the Elementor plugin, change the URL in its settings (Elementor\Tools\Replace URL):
https://localhost/wp-admin/admin.php?page=elementor-tools#tab-replace_url