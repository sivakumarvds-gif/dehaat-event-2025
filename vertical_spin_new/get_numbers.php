<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../serverconfig/checkuserloginsession.php';
require __DIR__ . '/../serverconfig/db.php';

 $query = "SELECT id, phone, name, email 
          FROM participants_newvertical 
          WHERE active = 1 
          AND id NOT IN (SELECT participant_id FROM winners_newvertical)";
$result = mysqli_query($db, $query);

$participants = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $participants[] = $row;
    }
}

echo json_encode($participants);
?>
