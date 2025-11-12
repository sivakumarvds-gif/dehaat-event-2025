<?php
session_start();

// Database credentials
$servername = "localhost";
$username = "wadfmlmm_luckydraw2025";
$password = "0.X]1Id#6%[x";
$dbname = "wadfmlmm_luckydraw2025";

// Redirect to login page if not logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

// Create database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle logout request
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

$error_message = "";
$winner_info = null;

// Check if a mobile number is provided
if (isset($_POST['mobile_number'])) {
    $mobile_number = $conn->real_escape_string($_GET['mobile_number']);

    // Query to fetch winner details
    $sql = "SELECT participants.id AS participant_id, participants.name, participants.mobile_number, 
                   prizes.prize_name 
            FROM participants 
            JOIN winners ON participants.id = winners.participant_id 
            JOIN prizes ON winners.prize_id = prizes.id 
            WHERE participants.name = '$mobile_number'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $winner_info = $result->fetch_assoc();
    } else {
        $error_message = "No winner found with the entered mobile number.";
    }
} else {
    $error_message = "No mobile number provided.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Winner Details</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        body {
            background: #f4f4f4;
            padding-top: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .btn-logout {
            margin-top: 10px;
            background-color: #d9534f;
            color: white;
            border: none;
        }
        .btn-logout:hover {
            background-color: #c9302c;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Winner Details</h2>
    <a href="?logout=true" class="btn btn-logout pull-right">Logout</a>
    <hr>

    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php elseif ($winner_info): ?>
        <table class="table table-bordered">
            <tr>
                <th>Name</th>
                <td><?php echo htmlspecialchars($winner_info['name']); ?></td>
            </tr>
            <tr>
                <th>Mobile Number</th>
                <td><?php echo htmlspecialchars($winner_info['mobile_number']); ?></td>
            </tr>
            <tr>
                <th>Prize Name</th>
                <td><?php echo htmlspecialchars($winner_info['prize_name']); ?></td>
            </tr>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
