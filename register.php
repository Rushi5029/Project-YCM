<?php
include "db.php";
$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email    = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // 🔹 Store both versions
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $plain_password  = $password;

    // ✅ Check if username OR email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        // Duplicate username/email
        $message = "<div class='alert alert-danger text-center'>❌ Username or Email already exists!</div>";
    } else {
        // Insert new user → save both encrypted + plain password
        $sql = "INSERT INTO users (username, email, password, plain_password) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $username, $email, $hashed_password, $plain_password);

        if ($stmt->execute()) {
            $success = true;
            $message = "<div class='alert alert-success text-center'>✅ Registration successful! Redirecting to Login...</div>";
        } else {
            $message = "<div class='alert alert-danger text-center'>❌ Error: " . $conn->error . "</div>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5" style="max-width:400px;">
    <form action="" method="POST">
        <h2 class="text-center">Register</h2>

        <!-- ✅ Show success/error message -->
        <?php 
        if (!empty($message)) {
            echo $message;

            if ($success) {
                // Redirect after 3 sec
                echo "<script>
                        setTimeout(function(){
                            window.location.href='login.html';
                        }, 3000);
                      </script>";
            }
        }
        ?>
</body>
</html>
