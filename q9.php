<?php
// Initialize messages
$successMsg = "";
$errorMsg = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $age = filter_var(trim($_POST['age']), FILTER_SANITIZE_NUMBER_INT);

    // Validate inputs
    if (empty($name) || empty($email) || empty($age)) {
        $errorMsg = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = "Invalid email format!";
    } else {
        // CSV header
        $fileExists = file_exists("data.csv");
        if (!$fileExists) {
            file_put_contents("data.csv", "Name,Email,Age\n", FILE_APPEND | LOCK_EX);
        }

        // Prepare CSV line
        $data = [$name, $email, $age];
        $csvLine = implode(",", $data) . "\n";

        // Append to file
        file_put_contents("data.csv", $csvLine, FILE_APPEND | LOCK_EX);

        $successMsg = "Your data has been submitted successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Form Data</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fdf6e3; /* pastel cream */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #ffefc5; /* pastel yellow */
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 300px;
        }
        h2 {
            text-align: center;
            color: #6a5acd; /* pastel purple */
        }
        input[type="text"], input[type="email"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        input[type="submit"] {
            background-color: #add8e6; /* pastel blue */
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            color: #333;
            font-weight: bold;
        }
        input[type="submit"]:hover {
            background-color: #87ceeb;
        }
        .message {
            text-align: center;
            margin-top: 15px;
            font-weight: bold;
        }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Submit Your Details</h2>
        <?php
            if($errorMsg) echo "<p class='message error'>$errorMsg</p>";
            if($successMsg) echo "<p class='message success'>$successMsg</p>";
        ?>
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Enter your name" required>
            <input type="email" name="email" placeholder="Enter your email" required>
            <input type="number" name="age" placeholder="Enter your age" required>
            <input type="submit" value="Submit">
        </form>
    </div>
</body>
</html>
