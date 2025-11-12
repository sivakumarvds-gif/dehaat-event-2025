<?php
session_start();
// init('display_errors', 1);
ini_set('display_startup_errors', 1);
ini_set('display_errors', 1);
error_reporting(0);
// Set error log file path in the same folder as this script
ini_set("log_errors", 1);
ini_set("error_log", __DIR__ . "/error_log.log");
// 1. Check for the 'secretcode' parameter
if (!isset($_GET['secretcode'])) {
    // UI for Missing Access Key
    $title = "🚫 Access Denied: Missing Key";
    $message = "This page requires a specific access code in the URL to proceed. Please check the link or contact support.";
    $error_class = "missing-key-error";
    
    // Output the error UI and exit
    include 'error_template.php'; // Assume a file with the HTML/CSS template exists
    exit;
}

// The required correct hash value
$correct_hash = '$2y$10$Ys0aebkRR0wJWvnitFAV1edU9.g3A0iasmYFjth2KgnnZjKNUT86W1';

// 2. Check if the provided 'secretcode' value is correct
if ($_GET['secretcode'] !== $correct_hash) {
    // UI for Incorrect Access Key
    $title = "⚠️ Invalid Access Code";
    $message = "The provided access code is incorrect. Please verify the code and try again. Note that access codes are case-sensitive.";
    $error_class = "invalid-code-error";

    // Output the error UI and exit
    include 'error_template.php'; // Assume a file with the HTML/CSS template exists
    exit;
}
require __DIR__ . '/../serverconfig/db.php';
require __DIR__ . '/../serverconfig/dbconnect.php'; 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js"></script>
    <script src='https://kit.fontawesome.com/a076d05399.js'></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">



<script>
$(document).ready(function() {
    $('#exampletwo').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
    });
});
</script>
<style>
.fa_custom {
color: green;
}
.fa_customcir {
color: red;
}
.fa-4x {
    font-size: 2em!Important;
}
</style>
</head>
<body>
    <div class="container">
        <center><h3>BAJRA EVENT</h3>
       <a href="reset.php?secretcode=<?= $correct_hash?>" class="btn btn-primary">Reset All</a>
        </center>
        <br>
      
        <div class="row">
            <h4>Spin Wheel Winners</h4>
     <table id="exampletwo" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th>Sno</th>
                <th>Name</th>
<!--                <th>Region</th>
-->                <th>PRIZE</th>
                <th>Datetime</th>
              
            </tr>
        </thead>
        <tbody>
            <?php 
            	$sqla="SELECT * FROM `allocated_prize`  
                 left join dealer_list on allocated_prize.USER_id=dealer_list.ID
                 left join items on allocated_prize.PRIZE=items.id
                ORDER BY `allocated_prize`.`id` DESC";
            	$i=1;
            	if($result=mysqli_query($conn,$sqla)){
                    while($row=mysqli_fetch_assoc($result)){  ?>

                        <tr>
                        <td><?php echo $i;?></td>
                        <td><?php echo $row['user_name'];?></td>
                        <td><?php echo $row['Prize_Name_title'];?></td>
                        <td><?php echo $row['DATE'];?></td>
                        </tr>
                    
                    <?php $i++;
                        
                    }
                }?>
        </tbody>
        </table>
        
       
       

<script>
$(document).ready(function() {
    $('#exampleone').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
    });
});
</script>

<style>
body {
    background: white !important;
}
</style>
</head>
<body>

<div class="container">
    <center><h3>Reports</h3></center>

    <h4>Vertical Spin Winners</h4>
    <table id="exampleone" class="table table-striped b-t b-light">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Mobile Number</th>
                <th>Display Name</th>
                <th>Prize Name</th>
                <th>Draw Date</th>
            </tr>
        </thead>
        <tbody>
            <?php


// SQL query to join the three tables


            // Fetch Safari Trolley Winners (winners_newvertical_one)
            // $sql1 = "
            //     SELECT w.id, p.mobile_number, p.name AS participant_name, p.tobe_display, 
            //            'Safari Trolley' AS prize_name, w.spin_number, w.draw_date
            //     FROM winners_newvertical_one w
            //     JOIN participants p ON w.participant_id = p.id
            // ";

            // Fetch Washing Machine Winners (winners_newvertical)
            $sql2 = "
                SELECT 
    w.id, 
    p.phone, 
    p.name AS participant_name, 
    p.name, 
    pr.prize_name AS prize_name, 
    w.spin_number, 
    w.draw_date
FROM winners_newvertical w
JOIN participants_newvertical p ON w.participant_id = p.id
LEFT JOIN prizes pr ON w.prize_id = pr.id ORDER BY w.id DESC
            ";

            // Combine both queries using UNION
            // $sql = "$sql2 ORDER BY draw_date DESC";

            $result = $db->query($sql2);

            if ($result->num_rows > 0) {
                $counter = 1;
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $counter++ . "</td>
                            <td>" . htmlspecialchars($row['phone']) . "</td>
                            <td>" . htmlspecialchars($row['name']) . "</td>
                            <td>" . htmlspecialchars($row['prize_name']) . "</td>
                            <td>" . htmlspecialchars($row['draw_date']) . "</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No winners found</td></tr>";
            }

            $conn->close();
            ?>
        </tbody>
    </table>
</div>

</body>
</html>



    <script>
    $(document).ready(function() {
        $('#example').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
        });
    });
    </script>

    <style>
    body {
        background: white !important;
    }
    </style>
</head>
<body>

<div class="container">
  
<h4>Vertical List Winners</h4>
    <table id="example" class="table table-striped b-t b-light">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Mobile Number</th>
                <th>Prize Name</th>
                <th>Display Name</th>
            </tr>
        </thead>
        <tbody>
            <?php
              $sqlonef = "
    SELECT winners.prize_id,winners.id, winners.participant_id, participants.name, participants.mobile_number,participants.tobe_display, prizes.prize_name FROM winners JOIN participants ON winners.participant_id = participants.id JOIN prizes ON winners.prize_id = prizes.id ORDER BY winners.id DESC";
 
$resultsf = $db->query($sqlonef);
            if ($resultsf->num_rows > 0) {
                // Fetch and display the data
                $counter = 1;
                while($rowf = $resultsf->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $counter++ . "</td>
                            <td>" . htmlspecialchars($rowf['mobile_number']) . "</td>
                            <td>" . htmlspecialchars($rowf['prize_name']) . "</td>
                             <td>" . htmlspecialchars($rowf['tobe_display']) . "</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No records found</td></tr>";
            }
            $db->close();
            ?>
        </tbody>
    </table>
</div>

</body>
</html>