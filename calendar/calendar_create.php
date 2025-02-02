<?php
require_once '_db.php';

$json = file_get_contents('php://input');
$params = json_decode($json);

// insert data to database
$insert = "INSERT INTO table_events (name, start, end, color, location, description) 
           VALUES (:name, :start, :end, :color, :location, :description)";

$stmt = $db->prepare($insert);

$stmt->bindParam(':name', $params->text);
$stmt->bindParam(':start', $params->start);
$stmt->bindParam(':end', $params->end);
$stmt->bindParam(':color', $params->color);
$stmt->bindParam(':location', $params->location);
$stmt->bindParam(':description', $params->description);

$stmt->execute();

class Result {}

$response = new Result();
$response->result = 'OK';
$response->id = $db->lastInsertId();
$response->name = $params->text;
$response->start = $params->start;
$response->end = $params->end;
$response->color = $params->color;
$response->location = $params->location;
$response->description = $params->description;

header('Content-Type: application/json');
echo json_encode($response);