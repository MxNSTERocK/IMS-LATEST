<?php
$host = "localhost";
// $port = 3306;
$username = "root";
$password = "";
$database = "ims";

$db = new PDO("mysql:host=$host;dbname=$database", $username, $password);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

date_default_timezone_set("UTC");
session_start();

$db->exec("CREATE DATABASE IF NOT EXISTS `$database`");
$db->exec("use `$database`");

function tableExists($dbh, $id)
{
  $results = $dbh->query("SHOW TABLES LIKE '$id'");
  if (!$results) {
    return false;
  }
  if ($results->rowCount() > 0) {
    return true;
  }
  return false;
}

$exists = tableExists($db, "table_events");

if (!$exists) {
  $db->exec(statement: "CREATE TABLE IF NOT EXISTS table_events (
                        id INTEGER PRIMARY KEY AUTO_INCREMENT NOT NULL, 
                        name TEXT, 
                        start DATETIME NOT NULL, 
                        end DATETIME NOT NULL,
                        color VARCHAR(30),
                        location VARCHAR(30),
                        description VARCHAR(30)
                        )");

  $items = array(
      array('name' => 'Event 1',
          'start' => '2021-08-09T10:00:00',
          'end' => '2021-08-09T12:00:00',
          'color' => '',
          'location' => 'Room',
          'description' => 'description'
          )
  );

  $insert = "INSERT INTO table_events (name, start, end, color, location, description) 
             VALUES (:name, :start, :end, :color, :location, :description)";
  $stmt = $db->prepare($insert);

  $stmt->bindParam(':name', $name);
  $stmt->bindParam(':start', $start);
  $stmt->bindParam(':end', $end);
  $stmt->bindParam(':color', $color);
  $stmt->bindParam(':location', $location);
  $stmt->bindParam(':description', $description);

  foreach ($items as $it) {
    $name = $it['name'];
    $start = $it['start'];
    $end = $it['end'];
    $color = $it['color'];
    $location = $it['location'];
    $description = $it['description'];
    $stmt->execute();
  }
}