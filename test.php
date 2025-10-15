<?php
$DB_HOST = 'localhost';
$DB_NAME = 'intro_to_db';
$DB_USER = 'root';
$DB_PASS = 'root';
$dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;port=8889";

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS);
    echo "Connected successfully!";

    $sql = "SELECT * FROM games ORDER by title ASC";
    $stmt = $pdo->query($sql);
    print_r($stmt);

    echo("<br>");
    
    while ($row = $stmt->fetch())
    {
        echo $row['title'] . "<br>";
    }

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
