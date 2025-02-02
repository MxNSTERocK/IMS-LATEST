<?php
require_once '_db.php';

$start = $_GET["start"];
$end = $_GET["end"];

$stmt = $db->prepare('SELECT * FROM table_events WHERE NOT ((end <= :start) OR (start >= :end))');

$stmt->bindParam(':start', $start);
$stmt->bindParam(':end', $end);

$stmt->execute();
$result = $stmt->fetchAll();

class Event {}
$events = array();

foreach($result as $row) {
  $e = new Event();
  $e->id = $row['id'];
  $e->text = $row['name'];
  $e->start = $row['start'];
  $e->end = $row['end'];
  $e->backColor = $row['color'];      // Correctly assign color
  $e->location = $row['location'];    // Assign location
  $e->description = $row['description']; // Assign description
  $events[] = $e;
}

header('Content-Type: application/json');
echo json_encode($events);