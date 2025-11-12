<?php
session_start();
require __DIR__ . '/../../serverconfig/checkuserloginsession.php';  
require __DIR__ . '/../../serverconfig/dbconnect.php';
ini_set('error_log', __DIR__ . '/php_errors.log');
function get_prize_list($conn){
	$data['prices']=[];
	$data['part_list']=[];
	$sql="SELECT * FROM items WHERE Status=1";
	$result=mysqli_query($conn,$sql);
	if ($result) {
		while($row=mysqli_fetch_assoc($result)){
			array_push($data['prices'], $row);
		}
	}else{
	    $data['error1']=mysqli_error($conn);
	}

	$sql="SELECT * FROM dealer_list WHERE Status=1 LIMIT 100";
	if($result=mysqli_query($conn,$sql)){
		while($row=mysqli_fetch_assoc($result)){
			array_push($data['part_list'],$row);
		}
	}else{
	    $data['error2']=mysqli_error($conn);
	}

	echo json_encode($data);
}



if ($_SERVER['REQUEST_METHOD']=='GET') {
 if (isset($_GET)) {
 	$functionname=$_GET['function'];
 	if ($functionname=='get_prizes') {
 		get_prize_list($conn);
 	}


 }
}

function get_winner_list($conn){
	$prize_id=$_POST['price_id'];
	$sql="SELECT * FROM items WHERE id='$prize_id'";
	if ($result=mysqli_query($conn,$sql)) {
		$row=mysqli_fetch_assoc($result);
		if ($row['no_available_price']>$row['no_allocatted_price']) {
			echo json_encode(allocate_prize($conn,$prize_id,$row['no_available_price'],$row['img']));
		}else{
			$data['status']=0;
			$data['message']="This prize not available";
		}
	}else{
	    $data['status']=0;
	    $data['message']=mysqli_error($conn);
	    echo json_encode($data);		

	}
}

function state_wise_winner($conn) {
    $prize_id = (int)$_POST['price_id'];
    $data['winners'] = [];
    // check if prize available
    $sql = "SELECT * FROM items WHERE id='$prize_id'";
    if ($result = mysqli_query($conn, $sql)) {
        $row = mysqli_fetch_assoc($result);
        if ($row['no_available_price'] <= $row['no_allocatted_price']) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode([
                'status'  => 0,
                'error'   => true,
                'message' => 'This prize not available'
            ]);
            return;
        }
    }

    // fetch all states for this prize
    $sqlcheckstate = "SELECT * FROM price_allocation_state WHERE PRICE_ID='$prize_id'";
    if ($resultstate = mysqli_query($conn, $sqlcheckstate)) {
        while ($rowsstate = mysqli_fetch_assoc($resultstate)) {
            $state      = $rowsstate['STATE_NAME'];
            $allocated  = (int)$rowsstate['PRICE_ALLOCATED'];   // how many already given
            $allocation = (int)$rowsstate['PRICE_ALLOCATION']; // max allowed

            // ✅ skip state if already fully allocated
            if ($allocated >= $allocation) {
                continue;
            }

            // ✅ force one-by-one allocation
            $to_allocate = 1;
            // call your allocation function
            $selectedWinner = allocate_prize($conn, $prize_id, $to_allocate, $state);

            if (is_array($selectedWinner) && !empty($selectedWinner) && $selectedWinner != 'array empty') {
                array_push($data['winners'], $selectedWinner);
                $newAllocated = $allocated + 1;
                $sqlallocation = "UPDATE price_allocation_state 
                                  SET PRICE_ALLOCATED = '$newAllocated' 
                                  WHERE PRICE_ID = $prize_id 
                                  AND STATE_NAME = '$state'";
                mysqli_query($conn, $sqlallocation);
                // stop after one winner
                break;
            }
        }
    }
    // flatten winners array
    $winner_list = [];
    foreach ($data['winners'] as $winnerGroup) {
        foreach ($winnerGroup as $winner) {
            $winner_list[] = $winner;
        }
    }
	if(empty($winner_list)) {
		http_response_code(400);
		header('Content-Type: application/json');
		echo json_encode([
			'status'  => 0,
			'error'   => true,
			'message' => 'No eligible participants found for the selected prize.'
		]);
		return;
	}

    echo json_encode($winner_list);
}

if ($_SERVER['REQUEST_METHOD']=='POST') {
	if (isset($_POST)) {
		$functionname=$_POST['function'];		# code...
		if ($functionname=='get_winner_list') {
// 			get_winner_list($conn);
            state_wise_winner($conn);
		}
	}
	# code...
}




	
function allocate_prize($conn,$prize_id,$available,$f_data){
	$part_list=[];
		if($f_data=='ANY'){
	    $sql="SELECT * FROM dealer_list WHERE Status=1";
	}else{
	    $sql="SELECT * FROM dealer_list WHERE Status=1 AND DSTATE='$f_data'";    
	}
	if ($result=mysqli_query($conn,$sql)) {
		while($row=mysqli_fetch_assoc($result)){
			array_push($part_list, $row);
		}
	}else{
	    return 'array empty';
	}


    // $sqlitem="SELECT * FROM items WHERE id='$prize_id'";
	// if ($resultitem=mysqli_query($conn,$sqlitem)) {
	// 	while($rowitem=mysqli_fetch_assoc($resultitem)){
	// 		$imgs=$rowitem['img'];
	// 	}
	// }
	    
    if(is_array($part_list) && count($part_list)!=0){
        shuffle($part_list);
	    $winner_list=array_slice($part_list,0,$available);    
    }else{
        return 'array empty';
    }
	

	for($i=0; $i<count($winner_list);$i++){
		$id=$winner_list[$i]['ID'];
		$name=$winner_list[$i]['DNAME'];
		$sql2="INSERT INTO allocated_prize (PRIZE,USER_id,STATUS,user_name) VALUES ('$prize_id','$id','1','$name')";
		if ($result=mysqli_query($conn,$sql2)) {

			$sql_update="UPDATE dealer_list SET Status='0' WHERE ID=$id";
			$result1=mysqli_query($conn,$sql_update);
		}
	}

	$count=count($winner_list);
	$sql="UPDATE items SET no_allocatted_price=no_allocatted_price+$count WHERE id=$prize_id";
	if($result=mysqli_query($conn,$sql)){
		return $winner_list;
	}else{
		return false;
	}
	return $winner_list;
}
?>