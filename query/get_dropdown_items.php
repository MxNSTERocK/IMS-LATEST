<?php
include '../database.php';

$query = "SELECT fts_device FROM table_inventory WHERE user_role = 'fts custodian' AND status = 'Active'";
$result = mysqli_query($conn, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<button class='dropdown-item' data-value='" . htmlspecialchars($row['fts_device'], ENT_QUOTES) . "'>" . htmlspecialchars($row['fts_device'], ENT_QUOTES) . "</button>";
    }
} else {
    echo "<p>No devices found</p>";
}
?>
