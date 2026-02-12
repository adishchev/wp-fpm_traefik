<?php

$db_host     = getenv_docker('WORDPRESS_DB_HOST');
$db_name     = getenv_docker('WORDPRESS_DB_NAME');
$db_user     = getenv_docker('WORDPRESS_DB_USER');
$db_password = getenv_docker('WORDPRESS_DB_PASSWORD');

try {
    $conn = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully";
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
