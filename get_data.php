<?php
session_start();
require_once __DIR__ . '/serverconfig/checkuserloginsession.php';
require __DIR__ . '/serverconfig/db.php';

if (!isset($_SESSION['user_id']) ) {
    echo json_encode(['status' => 'error', 'title' => 'Unauthorized','message'=>"Please login."]);
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prizeId = $_POST['prize_id'] ?? 0;
    if ($prizeId > 0) {
        
        $result = $db->query("SELECT * FROM prizes WHERE id = $prizeId");

if ($result) {
    //$prizes = $result->fetch_all(MYSQLI_ASSOC);
    $prize = [];
            while ($row = $result->fetch_assoc()) {
                $prize[] = $row;
            }
            // echo json_encode($prize);exit;
} else {
    // Handle the error
    echo json_encode(['status' => 'error', 'message' => 'Selected Prize not allowed to spin.','title'=>'Selected prize not available.']);
    // echo json_encode(['status' => 'error', 'message' => '']);
}

        $query = "SELECT id, name, mobile_number, tobe_display 
                  FROM participants 
                  WHERE status = 'eligible' 
                    AND JSON_CONTAINS(prize_eligibility, '[{$prizeId}]') ORDER BY RAND()";
        $result = $db->query($query);
// print_r($result);exit;
        if ($result && $result->num_rows > 0) {
            $participants = [];
            while ($row = $result->fetch_assoc()) {
                $participants[] = $row;
            }
            
            if(count($participants)>=intval($prize[0]['Number_of_prizes'])){
                // print_r($participants);exit;
                try {
    $data = [
        'status' => 'success',
        'participants' => $participants,
        'noofWinners' => $prize[0]['Number_of_prizes'] ?? 0,
        'gifURL' => $prize[0]['gif_image'] ?? null,
    ];
    $data = utf8ize($data);
    // echo json_encode($utf8response);
    $json = json_encode($data);
    
    if ($json === false) {
        echo 'JSON Encode Error: ' . json_last_error_msg();
    } else {
        ob_clean();
        echo $json;
    }
} catch(Exception $e) {
    echo 'Exception: ' . $e->getMessage();
}
                // echo 'suku';
            }else{
                echo json_encode(['status' => 'error', 'message' => 'Number of required winners not available in participant list for this prize.','title'=>'Not Enough Participants.']);

            }
            // echo json_encode(['status' => 'success', 'participants' => $participants,'noofWinners'=>$prize[0]['Number_of_prizes']]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No eligible participants found for this prize','title'=>'No Eligible Participants']);
        }
    } else {
         echo json_encode(['status' => 'error', 'title' => 'Invalid prize ID','message'=>'Invalidate Prize Id']);
    }
    exit;
}

function utf8ize($mixed) {
    if (is_array($mixed)) {
        foreach ($mixed as $key => $value) {
            $mixed[$key] = utf8ize($value);
        }
    } elseif (is_string($mixed)) {
        $mixed = mb_convert_encoding($mixed, 'UTF-8', 'UTF-8');
    }
    return $mixed;
}

?>
