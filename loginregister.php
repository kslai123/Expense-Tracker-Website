<?php
  session_start();
  //Database connection settings
  $servername = "localhost";
  $username = "root";
  $password = "";
  $dbname = "expense_tracker";

  //Create connection
  $conn = new mysqli($servername, $username, $password, $dbname);

  if($conn->connect_error){
      die("Connection failed". $conn->connect_error);
  }

  //Generate StudentID
  function generateStudentID($conn){
    $sql = "SELECT studentid FROM register ORDER BY studentid DESC LIMIT 1";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        $lastID = $row['studentid'];
    
        $num = intval(substr($lastID, 1)) + 1;

        return 'A' . str_pad($num, 2, '0', STR_PAD_LEFT);
    } else {       
        return 'A01';
    }
   }

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])){
        $username = $_POST['register-username'];
        $email = $_POST['register-email'];
        $password = $_POST['register-password'];
        $confirm_password = $_POST['register-confirmpassword'];

        //Validate passwords match
        if($password !== $confirm_password) {
            echo "Passwords do not match!";
            exit;
        }

    // Check if email already exists
    $check_email
     = "SELECT * FROM register WHERE email = ?";
    $check_stmt = $conn->prepare($check_email);
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Email already exists!'); window.history.back();</script>";
        exit;
    }
    $check_stmt->close();

    $studentid = generateStudentID($conn);

    // Insert into the database
    $sql = "INSERT INTO register (studentid, username, email, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $studentid, $username, $email, $password);

    if ($stmt->execute()) {
        echo "Registration successful!";
        $_SESSION['student_id'] = $studentid;
        // Redirect to login or dashboard page after successful registration
        header("Location: overview.php");
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $stmt->close();
    }

    //Login
    if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])){
        $login_email = $_POST['login-email'];
        $login_password = $_POST['login-password'];

        $sql = "SELECT * FROM register WHERE email = ? AND password = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $login_email, $login_password);
        $stmt->execute();
        $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user_data = $result->fetch_assoc();
        $student_id = $user_data['studentid']; // Get the student ID

        $_SESSION['student_id'] = $student_id; // Store student ID in session

        echo "Login successful!";// Successful login

        header("Location: overview.php");  // Redirect to dashboard page
        exit();
    } else {
        echo "<script>alert('Invalid email or password'); window.history.back();</script>";
    }
    $stmt->close();
   }

$conn->close();  
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login and Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: black;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            overflow: hidden;
            width: 400px;
            max-width: 100%;
            padding: 20px;
            padding-bottom: 10px;;
        }

        .tab-buttons {
            display: flex;
            margin-top: 20px;
            margin-bottom: 30px;
        }

        .tab-button {
            flex: 1;
            padding: 15px;
            border: none;
            background-color: black;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s;
            font-family: Arial;
            font-size: 15px;
            font-weight: bolder;
            border-radius: 5px;
        }

        .tab-button.active {
            background-color: #8c52ff;
            color: white;
        }

        .form-container {
            display: none;
        }

        .form-container.active {
            display: block;
        }

        h2 {
            text-align: center;
            color: #ffffff;
        }

        .btn {
            width: 100%;
            padding: 15px;
            background-color: #8c52ff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 15px;
            font-family: "Arial";
            font-weight: bolder;
        }

        .btn:hover {
            background-color: #7e45f0;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group input {
            width: 91%;
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
            background-color: transparent;
            color: white;
        }

        .input-group label {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            pointer-events: none;
            transition: 0.2s ease all;
        }

        .input-group input:focus ~ label,
        .input-group input:not(:placeholder-shown) ~ label {
            top: 0;
            font-size: 12px;
            color: #ffffff;
            background-color: black;
            padding: 0 5px;
        }

        .input-group input:focus {
            border-color: #ffffff;
            outline: none;
        }

        p{
            color: white;
            font-size: 12px;
            text-align: center;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="images/logo.png" alt="Logo">
        </div>
        <div class="tab-buttons">
            <button class="tab-button active" onclick="showForm('login')">Login</button>
            <button class="tab-button" onclick="showForm('register')">Sign Up</button>
        </div>
        
        <div id="login-form" class="form-container active">
            <h2>Login</h2>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="input-group">
                    <input type="email" id="login-email" name="login-email" required placeholder=" ">
                    <label for="login-email">Email*</label>
                </div>
                <div class="input-group">
                    <input type="password" id="login-password" name="login-password" required placeholder=" ">
                    <label for="login-password">Password*</label>
                </div>
                <button type="submit" name="login" class="btn">Login</button>
                <p>&copy; 2024 LKS ETracker. Fictitious project for INTI International University.</p>
            </form>
        </div>

        <div id="register-form" class="form-container">
            <h2>Register</h2>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="input-group">
                    <input type="text" id="register-username" name="register-username" required placeholder=" ">
                    <label for="register-name">Username*</label>
                </div>
                <div class="input-group">
                    <input type="email" id="register-email" name="register-email" required placeholder=" ">
                    <label for="register-email">Email*</label>
                </div>
                <div class="input-group">
                    <input type="password" id="register-password" name="register-password" required placeholder=" ">
                    <label for="register-password">Password*</label>
                </div>
                <div class="input-group">
                    <input type="password" id="register-confirmpassword" name="register-confirmpassword" required placeholder=" ">
                    <label for="register-confirmpassword">Confirm Password*</label>
                </div>
                <button type="submit" name="register" class="btn">Register</button>
                <p>&copy; 2024 LKS ETracker. Fictitious project for INTI International University.</p>
            </form>
        </div>
    </div>

    <script>
        function showForm(formId) {
            document.querySelectorAll('.form-container').forEach(form => {
                form.classList.remove('active');
            });
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active');
            });
            document.getElementById(formId + '-form').classList.add('active');
            event.target.classList.add('active');
        }
    </script>

    
    
</body>
</html>