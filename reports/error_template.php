<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Error</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .error-container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 30px;
            max-width: 400px;
            text-align: center;
        }
        h1 {
            font-size: 1.5em;
            margin-top: 0;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .missing-key-error h1 {
            color: #cc0000; /* Red for complete denial */
        }
        .invalid-code-error h1 {
            color: #ff9900; /* Orange for incorrect attempt */
        }
        p {
            color: #333;
            line-height: 1.5;
            margin-bottom: 20px;
        }
        .btn {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="error-container <?php echo $error_class; ?>">
    <h1><?php echo $title; ?></h1> 
    
    <p><?php echo $message; ?></p>
    
    <button class="btn" onclick="history.back()">Go Back</button>
</div>

</body>
</html>