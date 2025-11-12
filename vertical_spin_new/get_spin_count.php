<?php
require_once __DIR__ . '/../serverconfig/checkuserloginsession.php';
require __DIR__ . '/../serverconfig/db.php';

header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] === 'GET' ){
    if(isset($_GET['prize_id']) && !empty($_GET['prize_id'])) {
        $prize_id = $_GET['prize_id'];
        try{
            // Get total spins used from winners_newvertical
            $query = "SELECT COUNT(*) AS total_spins FROM winners_newvertical where prize_id = '$prize_id'";
            $result = mysqli_query($db, $query);

            if ($result) {
                $row = mysqli_fetch_assoc($result);
                // Send total spins back
                echo json_encode([
                    "success" => true,
                    "count" => $row['total_spins']
                ]);
            } else {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => "Database query failed"
                ]);
            }
        }catch( Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Server error"
            ]);
        }
    }else {
       http_response_code(400);
       echo json_encode([
            "success" => false,
            "message" => "Missing prize_id parameter"
        ]);
    }
}else {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method"
    ]);
}
?>
