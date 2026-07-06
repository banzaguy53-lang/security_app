
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'Config/database.php';

$db = Database::connect();

echo "Connexion réussie";