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

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "expense_tracker";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process the form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submitcategory'])) {
    // Retrieve the form data
    $budget_name = $_POST['description'];
    $amount = $_POST['amount'];
    $start_date = $_POST['startdate'];
    $end_date = $_POST['enddate'];

    // Prepare and bind the SQL statement
    $stmt = $conn->prepare("INSERT INTO budget(studentid, budgname, budgamount, startdate, enddate) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $student_id, $budget_name, $amount, $start_date, $end_date);

    // Execute the statement
    if ($stmt->execute()) {
        echo "New budget created successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
}

  // Handle POST request for deleting a transaction
  if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action']) && $_POST['action'] === 'delete') {
    // Get the transaction ID and student ID from the form submission
    $budgetId = $_POST['budgetid'];
    $studentId = $_POST['studentid'];

    // Prepare and execute the deletion query
    $stmt = $conn->prepare("DELETE FROM budget WHERE budgid = ? AND studentid = ?");
    $stmt->bind_param("ss", $budgetId, $studentId); // Adjust types as necessary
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
        $budgetid = $_POST['budgetid'];
        $budgetname = $_POST['budgetname'];
        $budgetamount = $_POST['budgetamount'];
        $startdate = $_POST['startdate'];
        $enddate = $_POST['enddate'];

        // Prepare and bind
        $stmt = $conn->prepare("UPDATE budget SET budgname = ?, budgamount = ?, startdate = ?, enddate = ? WHERE budgid = ? AND studentid = ?");
        $stmt->bind_param("ssssis", $budgetname, $budgetamount, $startdate, $enddate, $budgetid, $student_id);

        // Execute the statement
        if ($stmt->execute()) {
            header("Location: budget.php");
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

        .main-content h1{
            font-size: 30px;
            margin-left: 23px;
        }

        .addrecord .btn{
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
            margin-left: 25px;
        }
     
        .addrecord .btn .plusicon{
            width: 15px;
            height: 16px;
            margin-right: 15px;
        }

        .addrecord .btn:hover{
            background-color: #7e45f0;
        }

        .budgetcontainer{
            background-color: white;
            padding: 10px 25px 25px 25px;
            margin: 20px 25px 20px 365px;
            border-radius: 10px;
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

        .closebtn{
            float: right;
            cursor: pointer;
        }

        /*add budget amount details style*/
        .budgetmodal{
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            justify-content: center;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .budgetmodal-content{
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            width: 450px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .form-group {
            margin-bottom: 25px;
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

        .budgetsubmitbtn{
            background-color:#8c52ff;
            color: white;
            font-size: 15px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            width: 100%;
            padding: 12px;
        }

        .budgetsubmitbtn:hover{
            background-color: #7e45f0;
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

        .footercontainer {
            display: flex;            /* Enable Flexbox */
            flex-direction: column;   /* Stack children vertically */
            min-height: 42vh;       /* Ensure it takes up at least full height */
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
        <a href="overview.php"><img src="images/overview.png" alt="Overview">Overview</a>
        <a href="transaction.php"><img src="images/transaction.png" class="icon" alt="Transactions">Transactions</a>
        <a href="#" class="active"><img src="images/budget.png" class="icon2" alt="Budgets">Budgets</a>
        <a href="loginregister.php"><img src="images/logout1.png" class="icon2">Sign Out</a>
    </nav>

    <div class="main-content">
        <div class="top-bar">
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
        <h1>Budgets</h1>
        <div class ="addrecord">
            <button class="btn" onclick="openBudgetModal()"><img src="images/plus.png" class="plusicon">Set Budget</button>
        </div>
    </div>


    
    <!--budget display container-->
    <div class="budgetcontainer" id="budgetContainer">
                <?php
                // Retrieve expenses directly
                $stmt = $conn->prepare("SELECT * FROM budget WHERE studentid = ?");
                $stmt->bind_param("s", $student_id); // Bind the student ID
                $stmt->execute();
                $budget = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

                if (empty($budget)) {
                    echo "<p>No expenses recorded.</p>";
                } else {
                    echo "<table>
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Balance</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>";

                    foreach ($budget as $budgets) {
                        $stmt_expenses = $conn->prepare("SELECT SUM(amount) AS total_expenses 
                        FROM transaction WHERE studentid = ? AND date >= ? AND date <= ? AND transtype = ?");

                        $transtype = 'expenses';
                        $stmt_expenses->bind_param("ssss", $student_id, 
                        $budgets['startdate'], $budgets['enddate'], $transtype);
                        $stmt_expenses->execute();
                        $expenses_result = $stmt_expenses->get_result()->fetch_assoc();
                        $total_expenses = $expenses_result['total_expenses'] ?? 0;

                        //Calculate balance
                        if($transtype == 'expenses'){
                        $balance = $budgets['budgamount'] - $total_expenses;
                        if($balance < 0){
                            $balance = 0;
                        }
                    }
                

                        echo "<tr class='transaction-item'>
                                <td class='budgetdescription'>{$budgets['budgname']}</td>
                                <td class='amount'><span class='amount-box'>RM{$budgets['budgamount']}</span></td>
                                <td class='balance'><span class='balance-box'>RM{$balance}</span></td>
                                <td class='startdate'>{$budgets['startdate']}</td>
                                <td class='enddate'>{$budgets['enddate']}</td>
                                <td>
                                    <button class='editbudgets' onclick=\"openEditModal('{$budgets['budgid']}', '{$budgets['budgname']}', '{$budgets['budgamount']}', '{$budgets['startdate']}', '{$budgets['enddate']}')\">Edit</button>
                                    <form action='budget.php' method='POST' style='display:inline;'>
                                    <input type='hidden' name='action' value='delete'>
                                        <input type='hidden' name='budgetid' value='{$budgets['budgid']}'>
                                        <input type='hidden' name='studentid' value='{$student_id}'>
                                        <button type='submit' class='deletebudgets' onclick=\"return confirm('Are you sure you want to delete this expense?');\">Delete</button>
                                    </form>
                                </td>
                            
                            </tr>";
    
                    }
                    echo "</tbody></table>";
                }
            ?>
    </div>

    <!--budget submission form-->
    <div id="budgetModal" class="budgetmodal">
        <div class="budgetmodal-content">
            <span class="close-btn" onclick="closeBudgetModal()">
                <img src='images/close.png' class="closebtn">
            </span>
            <h2>Add Category</h2>
            <form id="budgetmodelForm" method="POST" action="budget.php">
            <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label for="description">Budget Name</label>
                    <input type="text" name="description" id="description" required>
                </div>
                <div class="form-group">
                    <label for="amount">Amount</label>
                    <input type="number" name="amount" id="amount" step="0.01" required placeholder="RM">
                </div>
                <div class="form-group">
                    <label for="startdate">Start Date</label>
                    <input type="date" name="startdate" id="startdate" required>
                </div>
                <div class="form-group">
                    <label for="enddate">End Date</label>
                    <input type="date" name="enddate" id="enddate" required>
                </div>
                <button type="submit" name="submitcategory" class="budgetsubmitbtn">Create a New Budget</button>
            </form>

        </div> 
    </div>

     <!--Edit Form-->
     <div id="editModal" style="display:none;" class="editmodal">
        <div class="editmodal-content">
            <span class="close" onclick="closeModal()">
                <img src='images/close.png' class="closebtn">
            </span>
            <h2>Edit Expense</h2>
            <form id="editForm" action="budget.php" method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="budgetid" id="editBudgetID">
                <div class="form-group">
                    <label for="editBudgetname">Budget Name:</label>
                    <input type="text" name="budgetname" id="editBudgetname" required>
                </div>
                <div class="form-group">
                    <label for="editBudgetamount">Amount:</label>
                    <input type="text" name="budgetamount" id="editBudgetamount" required>
                </div>
                <div class="form-group">
                    <label for="editStartdate">Start Date:</label>
                    <input type="date" name="startdate" id="editStartdate" required>
                </div>
                <div class="form-group">
                    <label for="editEnddate">End Date:</label>
                    <input type="date" name="enddate" id="editEnddate" required>
                </div>
                
                <button type="submit" class="editbtn">Update Expense</button>
            </form>
        </div>
    </div>

    <!--footer-->
    <div class="footercontainer">
        <footer>
            <p>&copy; 2024 LKS ETracker. Fictitious project for INTI International University.</p>
        </footer>
    </div>

<script>
        function openBudgetModal() {
            document.getElementById('budgetModal').style.display = 'flex';
        }

        function closeBudgetModal(){
            document.getElementById('budgetModal').style.display = 'none';
        }

        document.getElementById('budgetmodelForm').addEventListener('submitcategory', function(event) {
            // Prevent the default form submission behavior temporarily
            event.preventDefault();    

            // Submit the form programmatically
            this.submit(); 
            resetForm();
            closecategoryModal();
        });

        //Edit 
        function openEditModal(budgetid, budgetname, budgetamount, startdate, enddate) {
            document.getElementById("editBudgetID").value = budgetid;
            document.getElementById("editBudgetname").value = budgetname;
            document.getElementById("editBudgetamount").value = budgetamount;
            document.getElementById("editStartdate").value = startdate;
            document.getElementById("editEnddate").value = enddate;
            
            document.getElementById("editModal").style.display = "flex";
        }

        function closeModal() {
            document.getElementById("editModal").style.display = "none";
        }


</script>
</body>
</html>