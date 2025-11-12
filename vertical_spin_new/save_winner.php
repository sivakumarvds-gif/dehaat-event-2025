<?php
require_once __DIR__ . '/../serverconfig/checkuserloginsession.php';
require_once __DIR__ . '/../serverconfig/db.php';

header('Content-Type: application/json');
ini_set('display_errors', 1);
// Get JSON body
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['participant_id'], $data['phone'], $data['name'], $data['spin_number'],$data['prize_id'])) {
    echo json_encode(["success" => false, "message" => "Invalid data"]);
    exit;
}

$participant_id = intval($data['participant_id']);
$phone = mysqli_real_escape_string($db, $data['phone']);
$name = mysqli_real_escape_string($db, $data['name']);
$spin_number = intval($data['spin_number']);
$prize_id=mysqli_real_escape_string($db, $data['prize_id']);

$query = "INSERT INTO winners_newvertical (participant_id, phone, name, spin_number,prize_id) 
          VALUES ($participant_id, '$phone', '$name', $spin_number,$prize_id)";
          
          $updateQuery = "UPDATE participants_newvertical 
                    SET active = 0 
                    WHERE id = $participant_id";
    $updateResult = mysqli_query($db, $updateQuery);
    
    
    // $updateQueryone = "UPDATE participants 
    //                 SET status = 'disabled' 
    //                 WHERE id = $participant_id";
    // $updateResultone = mysqli_query($db, $updateQueryone);

if (mysqli_query($db, $query)) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => mysqli_error($db)]);
}
?>
