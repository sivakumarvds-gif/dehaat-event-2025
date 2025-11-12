<?php

// Database connection details for two different databases
require_once __DIR__ . '/serverconfig/dbconnect.php';
require_once __DIR__ . '/serverconfig/db.php';
error_reporting(1);
ini_set('display_errors', 1);
ini_set('error_log', __DIR__ . '/error_logupdateone.log');

// Check if POST ID is set
if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    if(checkprizeidAllocated($db,$id)){
            http_response_code(400); // set HTTP status
            echo "Already allocated";
            $conn->close();
            $db->close();
            exit;
        }
    // First update - items table
    $sql = "UPDATE items SET no_allocatted_price = '0' WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        // Second update - prizes table
        $sql2 = "UPDATE prizes SET status = 'allocated' WHERE id = $id";
        if ($db->query($sql2) === TRUE) {
            echo "success";
        } else {
            echo "error: " . $db->error;
        }
    } else {
        echo "error: " . $conn->error;
    }
} else {
    echo "invalid";
}

function checkprizeidAllocated($conn,$prize_id){
    $sql="SELECT * FROM prizes WHERE id='$prize_id'";
    if($result=mysqli_query($conn,$sql)){
        $row=mysqli_fetch_assoc($result);
        if($row['status']=='allocated'){
            return true;
        }else{
            return false;
        }
    }
    return false;
}

// Close connections
$conn->close();
$db->close();
?>
