<?php
// require_once __DIR__ . '/../serverconfig/checkuserloginsession.php';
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
require __DIR__ . '/backupDatabasedump.php';
require_once __DIR__ . '/../serverconfig/db.php';
require_once __DIR__ . '/../serverconfig/dbconnect.php';

// SQL query to join the three tables
$sql = "UPDATE `prizes` SET `status` = 'available'";
$result = $db->query($sql);

$sqla = "UPDATE `participants` SET `status` = 'eligible'";
$resulta = $db->query($sqla);

$sqlgg = "UPDATE `participants_newvertical` SET `active` = '1'";
$resultgg = $db->query($sqlgg);

$sql="UPDATE `price_allocation_state` SET `PRICE_ALLOCATED` = '0'";
$resultd=$conn->query($sql);

$sql="UPDATE `items` SET no_allocatted_price=0";
$resultd=$conn->query($sql);

$sql="UPDATE `dealer_list` SET `status` = '1' where `status` = '0'";
$resultd=$conn->query($sql);

$sql="TRUNCATE `allocated_prize`";
$resultd=$conn->query($sql);

$sqlone="TRUNCATE `winners_newvertical`";
$results=mysqli_query($db,$sqlone);

$sqlthree="TRUNCATE `winners`";
$resultg=mysqli_query($db,$sqlthree);
?>
<script>
    window.location.href="reports.php?secretcode=<?=$_GET['secretcode']?>"; 
</script>