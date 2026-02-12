
# Docker WordPress (FPM Edition)

- Use the FPM version of WordPress
- Nginx as web server
- MariaDB as the database
- Traefik as reverse-proxy with self-signed certificate

Create network in it not exists:
```cosole
docker network create traefik
```

1. Bring up the Database and allow it to create database, tables and user
```cosole
docker compose up database -d 
```

2. Clone your repository to the directory public
```cosole
git clone git@github.com:user/repo.git public
```
3. Delete `wp-config.php` if it exists
```cosole
rm public/wp-config.pjp
```

4. Restore database
```cosole
gunzip < db_backup.sql.gz | docker exec -i {project}-database-1 mariadb -u root -p wordpress_db
```

5. Set URL for development
```cosole
docker compose run --rm wp-cli search-replace 'https://example.com' 'https://localhost' --all-tables
```
If you are using the Elementor plugin, change the URL in its settings (Elementor\Tools\Replace URL):\
https://localhost/wp-admin/admin.php?page=elementor-tools#tab-replace_url