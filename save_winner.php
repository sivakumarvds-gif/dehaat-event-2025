<?php
session_start();
require_once __DIR__ . '/serverconfig/checkuserloginsession.php';
require __DIR__ . '/serverconfig/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}
// echo 'sukumar';
// $data =$_POST;
$prize_id = $_POST['prize_id']['id'];
$participant_id = $_POST['participant_id'];
// echo $prize_id;exit;
$db->query("UPDATE prizes SET status = 'allocated' WHERE id = $prize_id");
if (isset($participant_id) && is_array($participant_id) && count($participant_id) > 0) {

    // Convert participant IDs into comma-separated string
    $queryPart_ids = implode(',', $participant_id);

    // ✅ Disable participants in participants table
    $db->query("UPDATE participants SET status = 'disabled' WHERE id IN ($queryPart_ids)");

    // ✅ Set active = 0 in participants_newvertical table
    // $db->query("UPDATE participants_newvertical SET active = 0 WHERE id IN ($queryPart_ids)");

    // ✅ Insert into winners table
    foreach ($participant_id as $key => $value) {
        $db->query("INSERT INTO winners (prize_id, participant_id) VALUES ($prize_id, $value)");
    }
}

// Update participant and prize statuses



echo json_encode(['status' => 'success','participant_id'=>$participant_id]);
?>
