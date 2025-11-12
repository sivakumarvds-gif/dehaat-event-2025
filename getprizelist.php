<?php
header('Content-Type: application/json');
require_once __DIR__ . '/serverconfig/checkuserloginsession.php';
require_once __DIR__ . '/serverconfig/db.php';
require_once __DIR__ . '/serverconfig/dbconnect.php';
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Fetch prizes that are still available
    $query = "SELECT id, prize_name, prize_image,Number_of_prizes ,status as isavailable,prize_type
              FROM prizes";
    if(isset($_GET['prize_id']) && !empty($_GET['prize_id'])){
        $query .= " WHERE id = " . intval($_GET['prize_id']);
    }
    $result = $db->query($query);

    if ($result && $result->num_rows > 0) {
        $prizes = [];
        while ($row = $result->fetch_assoc()) {
            
            $row['error']='';
            $row['items_available_prices']=0;
            $row['items_allocatted_price']=0;
            if($row['prize_type']==='megaprize'){
                $pid=$row['id'];
                $sql="SELECT no_available_price,no_allocatted_price FROM `items` where id= $pid";
                $itemstableresults=$conn->query($sql);
                if($itemstableresults && $itemstableresults->num_rows>0){
                    $itemrow=$itemstableresults->fetch_assoc();
                    $row['items_available_prices']=$itemrow['no_available_price'];
                    $row['items_allocatted_price']=$itemrow['no_allocatted_price'];
                    if($row['items_available_prices']!==$row['Number_of_prizes']){
                        $row['error']="Mismatch Between prizes and Items Data";
                    }
                    if(intval($row['items_allocatted_price'])>=intval($row['items_available_prices'])){
                        $row['error']="All the Prizes are allocatted";
                    }
                }
                
            }
            if($row['prize_type']==='megafour'){
                $pid=$row['id'];
                $sql="SELECT COUNT(*) AS total_spins FROM winners_newvertical where prize_id = '$pid'";
                
                $spinresult = $db->query($sql);
                if ($spinresult && $spinrow = $spinresult->fetch_assoc()) {
                    $row['items_allocatted_price'] = intval($spinrow['total_spins']);
                    if($row['items_allocatted_price'] >= intval($row['Number_of_prizes'])) {
                        $row['error'] = "All the Prizes are allocatted";
                    }   
                } else {
                    $row['items_allocatted_price'] =0;
                }
            }

            if($row['prize_type']==='normalprize'){
                $pid=$row['id'];
                
                $sql="SELECT COUNT(*) AS total_normal FROM winners where prize_id = '$pid'";
                $normalresult = $db->query($sql);
                if ($normalresult && $normalrow = $normalresult->fetch_assoc()) {
                    $row['items_allocatted_price'] = intval($normalrow['total_normal']);
                    if($row['items_allocatted_price'] >= intval($row['Number_of_prizes'])) {
                        $row['error'] = "All the Prizes are allocatted";
                    }
                } else {
                    $row['items_allocatted_price'] = 0;
                }
            }
            $prizes[] = $row;
        }

        // Return available prizes
        echo json_encode(['status' => 'success', 'prizes' => $prizes]);
    } else {
        // No prizes available
        echo json_encode(['status' => 'completed', 'message' => 'No prizes available']);
    }
    exit;
}else{
    // Invalid request method
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}
?>
