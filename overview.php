<?php
    session_start();

    // Check if the user is logged in by checking if the session variable exists
    if (!isset($_SESSION['student_id'])) {
        // If not logged in, redirect to login page
        header("Location: loginregister.php");
        exit();
    }
    
    // Retrieve the student ID from the session
    $student_id = $_SESSION['student_id'];
    // Database connection settings
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "expense_tracker";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Handle POST request for adding a transaction
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
        $studentid = $student_id;
        $description = $_POST['description']; // 'income' or 'expenses'
        $amount = $_POST['amount'];
        $duedate = $_POST['duedate'];
        $category = $_POST['category'];

        // Get current date
        $currentDate = date('Y-m-d');

        // Determine the status based on due date
        if ($duedate > $currentDate) {
            $status = 'Pending'; // Due date is in the future
        } elseif ($duedate == $currentDate) {
            $status = 'Due Soon'; // Due date is today
        } else {
            $status = 'Overdue'; // Due date has passed
        }

        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO reminder (studentid, remdescp, remcat, remamount, remduedate, status) 
        VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $studentid, $description, $category, $amount, $duedate, $status);

        // Execute the statement
        if ($stmt->execute()) {
            // Redirect to refresh the page
            header("Location: overview.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close the statement
        $stmt->close();
    }

    // Handle POST request for deleting a transaction
  if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action']) && $_POST['action'] === 'delete') {
    // Get the transaction ID and student ID from the form submission
    $reminderId = $_POST['reminderid'];
    $studentId = $_POST['studentid'];

    // Prepare and execute the deletion query
    $stmt = $conn->prepare("DELETE FROM reminder WHERE remid = ? AND studentid = ?");
    $stmt->bind_param("ss", $reminderId, $studentId); // Adjust types as necessary
    if ($stmt->execute()) {
        // Successfully deleted
        echo "Expense deleted successfully.";
    } else {
        // Error in deletion
        echo "Error deleting expense: " . $stmt->error;
    }
    $stmt->close();
}

    //Edit Form
    //Check if the form was submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
        $remid = $_POST['reminderid'];
        $remdesrp = $_POST['reminderdescription'];
        $remamount = $_POST['reminderamount'];
        $remdue = $_POST['reminderduedate'];

        // Prepare and bind
        $stmt = $conn->prepare("UPDATE reminder SET remdescp = ?, remamount = ?, remduedate = ? WHERE remid = ? AND studentid = ?");
        $stmt->bind_param("sssis", $remdesrp, $remamount, $remdue, $remid, $student_id);

        // Execute the statement
        if ($stmt->execute()) {
            header("Location: overview.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Side Navigation Bar with Top Bar</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
        }

        .sidenav {
            height: 100vh;
            width: 320px;
            position: fixed;
            z-index: 1;
            top: 0;
            left: 0;
            background-color: #111;
            padding-top: 20px;
        }

        .logo {
            text-align: center;
            padding: 20px 10px 25px;
        }

        .logo img {
            max-width: 82%;
            height: auto;
        }

        .sidenav a {
            padding: 15px 20px;
            margin: 25px 40px;
            text-decoration: none;
            font-size: 18px;
            color: white;
            display: block;
            transition: 0.3s;
            border-radius: 5px;
            display: flex;
            align-items: center;
            font-family: Arial;
            font-weight: bold;
        }

        .sidenav a:hover {
            color: #f1f1f1;
            background-color: #333;
        }

        .sidenav a.active {
            background-color: #8c52ff;
            color: white;
        }

        .sidenav a i {
            margin-right: 10px;
        }

        .sidenav a img {
            margin-left: 10px;
            margin-right: 20px;
        }

        .sidenav a .icon {
            width: 23px;
        }

        .sidenav a .icon2 {
            width: 23px;
        }

        .main-content {
            margin-left: 320px;
            padding: 20px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            margin-bottom: 20px;
        }

        .search-box {
            flex-grow: 1;
            margin-right: 20px;
        }

        .search-box input {
            width: 50%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .reminder-btn {
            background-color: #8c52ff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .username {
            margin-left: 20px;
            font-weight: bold;
        }

        .summary-container {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            margin-left: 20px;
            margin-right: 50px;
        }
        
        .summary-box {
            display: flex;
            align-items: center;
            background-color: #000000;
            border-radius: 15px;
            padding: 20px;
            width: 25%;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px; 
        }

        .summary-box img{
            margin-right: 10px;
            width: 60px;
            height: 60px;
        }

        .summary-details{
            display: flex;
            flex-direction: column;
        }
        .summary-box h2 {
            margin-top: 0;
            font-size: 18px;
            color: #ffffff;
        }

        .summary-box p {
            font-size: 24px;
            font-weight: bold;
            color: #ffffff;
            margin-bottom: 0;
            margin-top: -5px;
        }

        .remindercontainer{
            background-color: white;
            padding: 10px 25px 25px 25px;
            margin: 20px 25px 20px 20px;
            border-radius: 10px;
        }

        .remindercontainer h1{
            font-size: 20px;
            margin-top: 20px;
            margin-bottom: 25px;;
        }

        .addreminder .btn{
            display: flex;
            align-items: center; 
            padding: 10px 30px;
            border-radius: 5px;
            background-color: #8c52ff ;
            color: white;
            font-size: 15px;
            font-family: Arial;
            font-weight: bold;
            border: none;
            margin-top: 10px;
            margin-bottom: 30px;
        }
     
        .addreminder .btn .plusicon{
            width: 15px;
            height: 16px;
            margin-right: 15px;
        }

        .addreminder .btn:hover{
            background-color: #7e45f0;
        }

        
        .modal{
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            justify-content: center;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000; 
        }

        .modal-content{
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            width: 500px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
      
        .closebtn{
            float: right;
            cursor: pointer;
        }

        .category-grid{
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            justify-content: center;
            margin-top: 20px;
        }

        .category-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
            font-family: Arial;
            color: #6e6e6b;
        }

        .category-item span {
            margin-top: 10px; /* Space between image and text */
            text-align: center; /* Center align text */
        }

        .category-item:hover {
            background-color: #f0f0f0;
        }

        .reminderimg{
            max-width: 100%; 
            height: 40px; 
            object-fit: contain; 
            margin-top: 10px;
        }

        /*add category amount details style*/
        .categorymodal{
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            justify-content: center;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .categorymodal-content{
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            width: 450px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input {
            width: 97%;
            padding: 10px 0 10px 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
        }

        .categorysubmitbtn{
            background-color: #8c52ff;
            color: white;
            padding: 15px;
            width: 100%;
            font-size: 15px;
            font-family: Arial;
            font-weight: bold;
            border-radius: 5px;;
            border: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            
        }

        th, td {
            text-align: left;
            padding: 15px 20px;
            border-bottom: 1px solid #e8e8e8;
            color: #555553;
        }

        td{
            font-family: 'Roboto', sans-serif;  
        }

        td.amount span.amount-box{
            font-size: 13px;
            font-family: Verdana;
            border-radius: 10px;
            background-color: #dcfce7;
            padding: 5px 10px; /* Add padding to make the background wrap nicely around the text */
            display: inline-block; 
        }

        td.balance span.balance-box{
            font-size: 13px;
            font-family: Verdana;
            border-radius: 10px;
            background-color: #ffe2e5;
            padding: 5px 10px; /* Add padding to make the background wrap nicely around the text */
            display: inline-block; 
        }

        td.incomeamount{
            color: green;
            font-family: Verdana;
        }

        th {
            background-color: white;
            color: #282826;
            font-family: : Georgia, serif;
            font-size: 18px;
            font-weight: bold;
        }

        td .editbudgets{
            font-size: 15px;
            font-weight: 500;
            padding: 8px 20px;
            border: none;
            border-radius: 5px;
            background-color: #fcbe15;
            color: white;
            margin-right: 5px;
        }

        td .deletebudgets{
            font-size: 15px;
            font-weight: 500;
            padding: 8px 20px;
            border: none;
            border-radius: 5px;
            background-color: #f81578;
            color: white;
        }

        td .editbudgets:hover{
            background-color: #e5a802;
        }

        td .deletebudgets:hover{
            background-color: #be0053;
        }

        tbody tr:hover {
            background-color: #f1f1f1;
        }

        .status-pending {
            font-size: 13px;
            font-family: Verdana;
            border-radius: 10px;
            background-color: #dcfce7;
            color: green;
            padding: 5px 10px; /* Add padding to make the background wrap nicely around the text */
            display: inline-block; 
        }
        
        .status-due-soon {
            font-size: 13px;
            font-family: Verdana;
            border-radius: 10px;
            background-color: #fff4de;
            color: orange;
            padding: 5px 10px; /* Add padding to make the background wrap nicely around the text */
            display: inline-block; 
        }
        
        .status-overdue {
            font-size: 13px;
            font-family: Verdana;
            border-radius: 10px;
            background-color: #ffe2e5;
            color: red;
            padding: 5px 10px; /* Add padding to make the background wrap nicely around the text */
            display: inline-block; 
        }

         /*edit css*/
         .editmodal{
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            justify-content: center;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .editmodal-content{
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            width: 450px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .editbtn{
            width: 100%;
            padding: 12px;
            font-size: 15px;
            font-weight: bold;
            color: white;
            background-color: #15c37b;
            border: none;
            border-radius: 5px;
        }

        .editbtn:hover{
            background-color: #17b071;
        }
        
        .pie-chart-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            margin-left: 360px;
            margin-right: 45px;
            border-radius: 10px;
            background-color: white;
        }

        .chart-wrapper {
            margin: 20px;
            text-align: center;
        }
        
        .pie-chart {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            position: relative;
            margin: 0 auto;
            overflow: hidden;
        }

        .slice-wrapper {
            position: absolute;
            width: 100%;
            height: 100%;
            transform-origin: 50% 50%;
        }

        .slice {
            width: 100%;
            height: 100%;
            position: absolute;
            transform-origin: 50% 100%;
        }
        
        .slice:after {
            content: '';
            position: absolute;
            border: 100px solid;
            border-radius: 50%;
            clip: rect(0px, 100px, 200px, 0px);
            width: 100%;
            height: 100%;
            transform: rotate(180deg);
        }
        .legend {
            margin-top: 20px;
            text-align: left;
        }
        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }
        .color-box {
            width: 20px;
            height: 20px;
            margin-right: 5px;
        }

        .footercontainer {
            display: flex;            /* Enable Flexbox */
            flex-direction: column;   /* Stack children vertically */
            min-height: 38vh;       /* Ensure it takes up at least full height */
        }

        footer {
            background-color: #111;
            color: white;
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            padding: 10px 0;
            margin-top: auto; /* Push footer to the bottom */
            width: 100%;      /* Full width */
        }
    </style>
    
</head>
<body>
    <nav class="sidenav">
        <div class="logo">
            <img src="images/logo.png" alt="Logo">
        </div>
        <a href="#" class="active"><img src="images/overview.png" alt="Overview">Overview</a>
        <a href="transaction.php"><img src="images/transaction.png" class="icon" alt="Transactions">Transactions</a>
        <a href="budget.php"><img src="images/budget.png" class="icon2" alt="Budgets">Budgets</a>
        <a href="loginregister.php"><img src="images/logout1.png" class="icon2">Sign Out</a>
    </nav>

    <div class="main-content">
        <div class="top-bar">
        <h1>Dashboard</h1>
            <div class="search-box">
              
            </div>
            <?php
                // Retrieve expenses directly
                $stmt = $conn->prepare("SELECT username FROM register WHERE studentid = ?");
                $stmt->bind_param("s", $student_id); // Bind the student ID
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc(); // Fetch the associative array
                $username = $user['username'];
            ?>
            <span class="username"><?php echo $username?></span>
        </div>
   
    <?php
        $currentMonth = date('m');
        $currentYear = date('Y');

        $incometranstype = 'income';
        $incomeStmt = $conn->prepare("SELECT SUM(amount) AS total_income FROM transaction WHERE MONTH(date) = ? 
        AND YEAR(date) = ? AND transtype = ? AND studentid = ?");
        $incomeStmt->bind_param("ssss", $currentMonth, $currentYear, $incometranstype, $student_id);
        $incomeStmt->execute();
        $incomeResult = $incomeStmt->get_result();
        $incomeRow = $incomeResult->fetch_assoc();
        $totalIncome = $incomeRow['total_income'] ? $incomeRow['total_income'] : 0; // Default to 0 if NULL

        $trantype_expense = 'expenses'; // Define the transaction type for expenses
        $expenseStmt = $conn->prepare("SELECT SUM(amount) AS total_expenses FROM transaction WHERE MONTH(date) = ? 
        AND YEAR(date) = ? AND transtype = ? AND studentid = ?");
        $expenseStmt->bind_param("ssss", $currentMonth, $currentYear, $trantype_expense, $student_id);
        $expenseStmt->execute();
        $expenseResult = $expenseStmt->get_result();
        $expenseRow = $expenseResult->fetch_assoc();
        $totalExpenses = $expenseRow['total_expenses'] ? $expenseRow['total_expenses'] : 0; // Default to 0 if NULL


        // Close the statements
        $incomeStmt->close();
        $expenseStmt->close();
    ?>

        <div class="summary-container">
            <div class="summary-box">
            <img src="images/income.png">
                <div class="summary-details">
                    <h2>This Month's Income</h2>
                    <p>RM<?php echo number_format($totalIncome, 2); ?></p>
                </div>
            </div>
            <div class="summary-box">
                <img src="images/expenses.png">
                <div class="summary-details">
                    <h2>This Month's Expenses</h2>
                    <p>RM<?php echo number_format($totalExpenses, 2); ?></p>
                </div>
            </div>

        </div>

 <!--budget display container-->
 <div class="remindercontainer" id="reminderContainer">
    <h1>Payment Reminder</h1>
    <div class="addreminder">
        <button class="btn" onclick="openReminderModal()"><img src="images/plus.png" class="plusicon">New</button>
    </div>

    <?php
        // Update the status in the database
        $currentDate = date('Y-m-d');

        // Update reminder statuses based on due date
        $updateStatusStmt = $conn->prepare("UPDATE reminder SET status = CASE
            WHEN remduedate > ? THEN 'Pending'
            WHEN remduedate = ? THEN 'Due Soon'
            ELSE 'Overdue'
        END WHERE studentid = ?");
        
        if ($updateStatusStmt === false) {
            die("Prepare failed: " . $conn->error);
        }

        // Bind parameters
        $updateStatusStmt->bind_param("ssi", $currentDate, $currentDate, $student_id);
        
        // Execute the statement
        if (!$updateStatusStmt->execute()) {
            echo "Execution failed: " . $updateStatusStmt->error;
        }

        // Close the update statement
        $updateStatusStmt->close();

        // Retrieve payment reminder directly
        $stmt = $conn->prepare("SELECT * FROM reminder WHERE studentid = ?");
        $stmt->bind_param("s", $student_id); // Bind the student ID
        $stmt->execute();
        $reminder = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        if (empty($reminder)) {
            echo "<p>No reminders recorded.</p>";
        } else {
            echo "<table>
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Details</th>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>";

            foreach ($reminder as $reminders) {

                    // Determine the class for the status
                $statusClass = '';
                if ($reminders['status'] === 'Pending') {
                    $statusClass = 'status-pending';
                } elseif ($reminders['status'] === 'Due Soon') {
                    $statusClass = 'status-due-soon';
                } elseif ($reminders['status'] === 'Overdue') {
                    $statusClass = 'status-overdue';
                }

                echo "<tr class='transaction-item'>
                        <td class='budgetdescription'>{$reminders['remcat']}</td>
                        <td class=''><span class='amount-box'>{$reminders['remdescp']}</span></td>
                        <td class='amount'>RM{$reminders['remamount']}</td>
                        <td class='enddate'>{$reminders['remduedate']}</td>
                        <td class='enddate'><span class='$statusClass'>{$reminders['status']}</span></td>
                        <td>
                            <button class='editbudgets' onclick=\"openEditModal('{$reminders['remid']}', 
                            '{$reminders['remdescp']}', '{$reminders['remamount']}', 
                            '{$reminders['remduedate']}')\">Edit</button>
                            <form action='overview.php' method='POST' style='display:inline;'>
                                <input type='hidden' name='action' value='delete'>
                                <input type='hidden' name='reminderid' value='{$reminders['remid']}'>
                                <input type='hidden' name='studentid' value='{$student_id}'>
                                <button type='submit' class='deletebudgets' onclick=\"return confirm
                                ('Do you want to mark this as paid?');\">Paid</button>
                            </form>
                        </td>
                    </tr>";
            }
            echo "</tbody></table>";
        }
    ?>
</div>

    </div>

    <!--Reminder Container-->
    <div id="reminderModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeReminderModal()">
                <img src='images/close.png' class="closebtn">
            </span>
            <h2>Payment Category</h2>      

            <!--Reminder Categories -->
            <div id="reminderCategories" class="category-grid">
            <div class="category-item" onclick="selectCategory('Tuition Fee')">
                    <img src="images/tuition.png" class="reminderimg">
                    <span>Tuition Fee</span>
                </div>
                <div class="category-item" onclick="selectCategory('Entertainment')">
                    <img src="images/entertainment.png" class="reminderimg">
                    <span>Entertainment</span>
                </div>
                <div class="category-item" onclick="selectCategory('Other')">
                    <img src="images/other.png" class="reminderimg">
                    <span>Other</span>
                </div>
            </div>
        </div>
    </div>

    <!--category submission form-->
    <div id="categoryModal" class="categorymodal">
        <div class="categorymodal-content">
            <span class="close-btn" onclick="closecategoryModal()">
                <img src='images/close.png' class="closebtn">
            </span>
            <h2>Add Payment Reminder</h2>
            <form id="categorymodelForm" method="POST" action="overview.php">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                    <label for="description">Description</label>
                    <input type="text" name="description" id="description" required>
                </div>
                <div class="form-group">
                    <label for="amount">Amount</label>
                    <input type="number" name="amount" id="amount" step="0.01" required placeholder="RM">
                </div>
                <div class="form-group">
                    <label for="date">Due Date</label>
                    <input type="date" name="duedate" id="date" required>
                </div>
                <input type="hidden" name="category" id="categoryInput">
                <button type="submit" name="submitcategory" class="categorysubmitbtn">Set Reminder</button>
            </form>

        </div>
    </div>

     <!--Edit Form-->
     <div id="editModal" style="display:none;" class="editmodal">
        <div class="editmodal-content">
            <span class="close" onclick="closeModal()">
                <img src='images/close.png' class="closebtn">
            </span>
            <h2>Edit Payment Reminder</h2>
            <form id="editForm" action="overview.php" method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="reminderid" id="editReminderID">
                <div class="form-group">
                    <label for="editReminderDescription">Description:</label>
                    <input type="text" name="reminderdescription" id="editRemindername" required>
                </div>
                <div class="form-group">
                    <label for="editReminderAmount">Amount:</label>
                    <input type="text" name="reminderamount" id="editReminderamount" required>
                </div>
                <div class="form-group">
                    <label for="editDueDate">Due Date:</label>
                    <input type="date" name="reminderduedate" id="editDuedate" required>
                </div>
                
                <button type="submit" class="editbtn">Update Reminder</button>
            </form>
        </div>
</div>

    <?php
    // Arrays to hold totals 
    $incomeTotals = [];
    $expenseTotals = [];

    // Fetch income totals
    $incomeStmt = $conn->prepare("SELECT category, SUM(amount) AS total_income 
    FROM transaction WHERE transtype = 'income' AND studentid = ? GROUP BY category");
    $incomeStmt->bind_param("s", $student_id);
    $incomeStmt->execute();
    $incomeResult = $incomeStmt->get_result();
    while ($row = $incomeResult->fetch_assoc()) {
        $incomeTotals[$row['category']] = $row['total_income'];
    }
    $incomeStmt->close();

    // Fetch expense totals
    $expenseStmt = $conn->prepare("SELECT category, SUM(amount) AS total_expense 
    FROM transaction WHERE transtype = 'expenses' AND studentid = ? GROUP BY category");
    $expenseStmt->bind_param("s", $student_id);
    $expenseStmt->execute();
    $expenseResult = $expenseStmt->get_result();
    while ($row = $expenseResult->fetch_assoc()) {
        $expenseTotals[$row['category']] = $row['total_expense'];
    }
    $expenseStmt->close();

    // Calculate total income and expenses
    $totalIncome = array_sum($incomeTotals);
    $totalExpenses = array_sum($expenseTotals);

    $colorMap = [
        'Meals' => '#ffc052', 
        'Entertainment' => '#f81578', 
        'Tuition Fee' => '#5c7cfa',
        'Transportation' => '#02b5c7',
        'Accomodation' => '#91511b',
        'Other' => '#969090',
        'Pocket Money' => '#15c700',
        'Internships' => '#f8ea15',
        'Scholarships' => '#f81515', 
        'Part Time' => '#057815', 
    ];
    
    function generateSlice($percentage, $color, $rotation) {
        $degree = 360 * $percentage / 100;
        $rotation_deg = $rotation * 360 / 100;
        return "
        <div class='slice-wrapper' style='transform: rotate({$rotation_deg}deg);'>
            <div class='slice' style='background: conic-gradient({$color} 0deg {$degree}deg, transparent {$degree}deg 360deg);'></div>
        </div>";
    }


    // Function to get color for a category (keep your existing function)
    function getCategoryColor($category) {
        global $colorMap;
        return isset($colorMap[$category]) ? $colorMap[$category] : '#' . substr(md5($category), 0, 6);
    }
    ?>

        <div class="pie">
        <div class="pie-chart-container">
        <div class="chart-wrapper">
            <h2>Income by Category</h2>
            <div class="pie-chart">
                <?php
                $rotation = 0;
                foreach ($incomeTotals as $category => $amount) {
                    $percentage = ($totalIncome > 0) ? ($amount / $totalIncome) * 100 : 0;
                    $color = getCategoryColor($category);
                    echo generateSlice($percentage, $color, $rotation);
                    $rotation += $percentage;
                }
                ?>
            </div>
            <div class="legend">
                <?php
                foreach ($incomeTotals as $category => $amount) {
                    $percentage = ($totalIncome > 0) ? ($amount / $totalIncome) * 100 : 0;
                    $color = getCategoryColor($category);
                    echo "<div class='legend-item'>";
                    echo "<div class='color-box' style='background-color: $color;'></div>";
                    echo "<span>" . htmlspecialchars($category) . ": RM" . number_format($amount, 2) . " (" . round($percentage, 2) . "%)</span>";
                    echo "</div>";
                }
                ?>
            </div>
        </div>
        
        <div class="chart-wrapper">
            <h2>Expenses by Category</h2>
            <div class="pie-chart">
                <?php
                $rotation = 0;
                foreach ($expenseTotals as $category => $amount) {
                    $percentage = ($totalExpenses > 0) ? ($amount / $totalExpenses) * 100 : 0;
                    $color = getCategoryColor($category);
                    echo generateSlice($percentage, $color, $rotation);
                    $rotation += $percentage;
                }
                ?>
            </div>
            <div class="legend">
                <?php
                foreach ($expenseTotals as $category => $amount) {
                    $percentage = ($totalExpenses > 0) ? ($amount / $totalExpenses) * 100 : 0;
                    $color = getCategoryColor($category);
                    echo "<div class='legend-item'>";
                    echo "<div class='color-box' style='background-color: $color;'></div>";
                    echo "<span>" . htmlspecialchars($category) . ": RM" . number_format($amount, 2) . " (" . round($percentage, 2) . "%)</span>";
                    echo "</div>";
                }
                ?>
            </div>
        </div>
    </div>
    </div>

        <!--footer-->
        <div class="footercontainer">
            <footer>
                <p>&copy; 2024 LKS ETracker. Fictitious project for INTI International University.</p>
            </footer>
        </div>

<script>
        function openReminderModal(){
            document.getElementById('reminderModal').style.display = 'flex';
        }

        function closeReminderModal(){
            document.getElementById('reminderModal').style.display = 'none';
        }

        function selectCategory(category) {
            selectedCategory = category;
            closeReminderModal();
            document.getElementById('categoryModal').style.display = 'flex';
        }

        function closecategoryModal(){
            document.getElementById('categoryModal').style.display = 'none';
        }

        document.getElementById('categorymodelForm').addEventListener('submit', function(event) {
            // Prevent the default form submission behavior temporarily
            event.preventDefault();

          
            document.getElementById('categoryInput').value = selectedCategory;

            console.log("Selected Category: ", selectedCategory);

            // Submit the form programmatically
            this.submit(); 
            closecategoryModal();
        });

        //Edit 
        function openEditModal(remid, remdescription, remamount, remduedate) {
            document.getElementById("editReminderID").value = remid;
            document.getElementById("editRemindername").value = remdescription;
            document.getElementById("editReminderamount").value = remamount;
            document.getElementById("editDuedate").value = remduedate;
            
            document.getElementById("editModal").style.display = "flex";
        }

        function closeModal() {
            document.getElementById("editModal").style.display = "none";
        }

</script>
</body>
</html>