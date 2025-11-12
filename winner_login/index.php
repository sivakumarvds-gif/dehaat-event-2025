<?php
session_start();
require __DIR__ . '/../serverconfig/dbconnect.php';
require __DIR__ . '/../serverconfig/db.php';

ini_set('display_errors', 1);
ini_set('error_log', __DIR__ . '/php_errors.log');

$error_message = "";
if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']); // clear old error
}

$winner_info = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mobile_number = trim($_POST['mobile_number']);

    if (empty($mobile_number)) {
        $error_message = "Please enter your mobile number.";
    } else {
        // -----------------------------------------------
        // 1️⃣ Check in participants table
        // -----------------------------------------------
        $sql = "SELECT p.id AS participant_id, p.name, p.tobe_display, p.mobile_number, pr.prize_name
                FROM participants p
                JOIN winners w ON p.id = w.participant_id
                JOIN prizes pr ON w.prize_id = pr.id
                WHERE p.mobile_number = ?";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("s", $mobile_number);
        $stmt->execute();
        $stmt->bind_result($participant_id, $name, $tobe_display, $mobile, $prize_name);

        if ($stmt->fetch()) {
            $winner_info = [
                'participant_id' => $participant_id,
                'name'           => $name,
                'tobe_display'   => $tobe_display,
                'mobile_number'  => $mobile,
                'prize_name'     => $prize_name
            ];
        } else {
            // -----------------------------------------------
            // 2️⃣ Check in participants_newvertical
            // -----------------------------------------------
            $sql2 = "SELECT p2.id AS participant_id, p2.name, p2.phone, pr2.prize_name
                     FROM participants_newvertical p2
                     JOIN winners_newvertical w2 ON p2.id = w2.participant_id
                     JOIN prizes pr2 ON w2.prize_id = pr2.id
                     WHERE p2.phone = ?";
            $stmt2 = $db->prepare($sql2);
            $stmt2->bind_param("s", $mobile_number);
            $stmt2->execute();
            $stmt2->bind_result($participant_id, $name, $phone, $prize_name);

            if ($stmt2->fetch()) {
                $winner_info = [
                    'participant_id' => $participant_id,
                    'name'           => $name,
                    'tobe_display'   => $name,
                    'mobile_number'  => $phone,
                    'prize_name'     => $prize_name
                ];
            } else {
                // -----------------------------------------------
                // 3️⃣ Check in dealer_list + allocated_prize
                // -----------------------------------------------
                $sql3 = "SELECT ID, DCODE, DNAME FROM dealer_list WHERE DCODE = ?";
                $stmt3 = $conn->prepare($sql3);
                $stmt3->bind_param("s", $mobile_number);
                $stmt3->execute();
                $stmt3->bind_result($dealer_id, $dealer_code, $dealer_name);

                if ($stmt3->fetch()) {
                    $userid = $dealer_id;
                    $stmt3->close(); // close dealer query

                    // Step 1: Get prize ID from allocated_prize
                    $sql4 = "SELECT PRIZE FROM allocated_prize WHERE USER_id = ?";
                    $stmt4 = $conn->prepare($sql4);
                    $stmt4->bind_param("i", $userid);
                    $stmt4->execute();
                    $stmt4->bind_result($prizeid);

                    if ($stmt4->fetch()) {
                        $prizeIdFound = $prizeid;
                        $stmt4->close();

                        // ✅ Step 2: Check if prizes table exists
                        $check_table = $conn->query("SHOW TABLES LIKE 'prizes'");
                        if ($check_table->num_rows == 0) {
                            // If not found, auto-create minimal prizes table
                            $conn->query("
                                CREATE TABLE IF NOT EXISTS prizes (
                                    id INT AUTO_INCREMENT PRIMARY KEY,
                                    prize_name VARCHAR(255) NOT NULL
                                )
                            ");
                            // Insert some default values (optional)
                            $conn->query("
                                INSERT INTO prizes (prize_name)
                                VALUES ('Murrah Buffalo'), ('Voltas AC'), ('Splendor'), ('Smartphone'), ('Gift Voucher')
                            ");
                        }

                        // Step 3: Fetch prize name dynamically
                        $sql5 = "SELECT prize_name FROM prizes WHERE id = ?";
                        $stmt5 = $conn->prepare($sql5);
                        $stmt5->bind_param("i", $prizeIdFound);
                        $stmt5->execute();
                        $stmt5->bind_result($prize_name);

                        if ($stmt5->fetch()) {
                            $winner_info = [
                                'name'          => $dealer_code,
                                'tobe_display'  => $dealer_name,
                                'mobile_number' => $mobile_number,
                                'prize_name'    => $prize_name
                            ];
                        } else {
                            $error_message = "Prize not found for this dealer.";
                        }

                        $stmt5->close();
                    } else {
                        $error_message = "Unfortunately, this number isn't associated with a winning entry.";
                    }
                } else {
                    $error_message = "No matching participant or dealer found.";
                }
            }
        }
    }

    // -----------------------------------------------
    // Redirect if any error message was set
    // -----------------------------------------------
    if (!empty($error_message)) {
        $_SESSION['error_message'] = $error_message;
        header("Location: index.php");
        exit;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page - Check Winner</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <style>
        body {
            background: url(../product_images_new/01-Bajra-Event-Web-Banner-W-1600-x-H-900-px-01.jpg); no-repeat center center;
            background-size: cover;
            height:100vh;
        }

        @media only screen and (max-width: 600px) {
            body {
                background: url(../product_images_new/02-Bajra-Event-Mobile-Banner-W-1080-x-H-1920-px.jpg) no-repeat center center;
                background-size: cover;
            }
        }

        .container {
            background-color: transparent;
            padding: 30px;
            border-radius: 8px;
            box-shadow: none;
            width: 340px;
            margin: auto;
        }

        .form-control {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
            font-size: 14px;
            background-color: #f9f9f9;
            height: 45px;
        }

        .btn-primary {
            background-color: #ca2128;
            border-color: #ca2128;
            font-size: 16px;
            padding: 12px;
            border-radius: 6px;
            width: 100%;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }

        .error {
            color: #d9534f;
            font-size: 14px;
            margin-top: 10px;
        }

        .result {
            margin-top: 30px;
        }
        h2.text-center {
    color: #fff;
    font-size: 20px;
    margin-bottom: 20px;
}
h3 {
    margin-bottom: 20px;
    text-align: center;
    color: #fff;
}
th.p_name {
    color: #fff;
}
td.price_name {
    color: #fff;
    font-weight: bold;
}
h3 {
    margin-bottom: 20px;
    text-align: center;
    color: #fff;
    font-size: 20px;
}
.table-striped>tbody>tr:nth-of-type(odd) {
    background-color: #ca2128;
    color: #fff;
    border-color: #ca2128 !important;
}
    </style>
</head>
<body>

<div class="container">
    <!--<img src="../appassets/images/paddyeventlogo.jpg" alt="Logo" class="login-logo" width="100">-->
    <?php if(empty($winner_info)): ?>
    <h2 class="text-center">Login - Check Your Prize</h2>
    <form method="post" action="">
        <div class="form-group">
            <input type="text" class="form-control" id="mobile_number" name="mobile_number" placeholder="Enter Mobile Number" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Check Winner</button>
    </form>
    <?php endif; ?>
    <!-- Display error message if any -->
    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger mt-3 error">
            <?php echo htmlspecialchars($error_message); ?>
        </div>
    <?php endif; ?>

    <!-- Display winner information if available -->
    <?php if (isset($winner_info) && !empty($winner_info)): ?>
        <div class="result">
            <h3>Winner Information</h3> 
            <table class="table table-striped">
                <tr>
                    <th>Mobile Number</th>
                    <td><?php echo htmlspecialchars($mobile_number); ?></td>
                </tr>
                <tr>
                    <th class="p_name">Prize Name</th>
                    <td class="price_name"><?php echo htmlspecialchars($winner_info['prize_name']); ?></td>
                </tr>
                <tr>
                    <th>Name</th>
                    <td><?php echo htmlspecialchars($winner_info['tobe_display']); ?></td>
                </tr>
            </table>
            <!-- Back button -->
        <div class="mt-3">
            <button type="button" class="btn btn-secondary" onclick="window.history.back();">
                ← Back
            </button>
        </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
