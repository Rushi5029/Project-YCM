<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";
$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            // ✅ Check only if user exists
            if (password_verify($password, $row["password"])) {
                $success = true;
                $message = "<div class='popup-msg'>
                                <div class='circle'><span class='checkmark'>&#10003;</span></div>
                                <h4>Welcome, " . htmlspecialchars($row["username"]) . "!</h4>
                                <p>Redirecting...</p>
                            </div>";
            } else {
                $message = "<div class='alert alert-danger text-center'>❌ Incorrect Password!</div>";
            }
        } else {
            $message = "<div class='alert alert-danger text-center'>❌ Incorrect Username!</div>";
        }
    } else {
        $message = "<div class='alert alert-danger text-center'>❌ SQL Error: " . $conn->error . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
      body { font-family: Arial, sans-serif; }
      .popup-msg {
          width: 400px;
          background: #fff;
          border-radius: 10px;
          text-align: center;
          padding: 30px;
          box-shadow: 0px 5px 15px rgba(0,0,0,0.3);
          position: absolute;
          top: 50%; left: 50%;
          transform: translate(-50%, -50%);
          animation: fadeIn 0.5s ease-in-out;
      }
      .circle {
          height: 80px;
          width: 80px;
          border-radius: 50%;
          background: #28a745;
          margin: 0 auto;
          display: flex;
          align-items: center;
          justify-content: center;
      }
      .checkmark {
          color: white;
          font-size: 40px;
      }
      @keyframes fadeIn {
          from {opacity: 0;}
          to {opacity: 1;}
      }
  </style>
</head>
<body>

<div class="container mt-5" style="max-width:400px;">
    <form action="" method="POST">
      <h2 class="text-center">Login</h2>

      <!-- ✅ Show success/error message -->
      <?php 
        if (!empty($message)) {
            echo $message;
            if ($success) {
                echo "<script>
                     setTimeout(function(){
                        window.location.href='internship.html';
                     }, 4000);
                </script>";
            } 
        } 
      ?>
    </form>
</div>

</body>
</html>
