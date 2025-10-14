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

// Income Class
class Income {
    private $studentId;
    private $category;
    private $description;
    private $amount;
    private $date;
    private $conn;

    public function __construct($studentId, $category, $description, $amount, $date, $conn) {
        $this->studentId = $studentId;
        $this->category = $category;
        $this->description = $description;
        $this->amount = $amount;
        $this->date = $date;
        $this->conn = $conn;
    }

    public function add() {
        $stmt = $this->conn->prepare("INSERT INTO transaction (studentid, transtype, category, description, amount, date) VALUES (?, 'income', ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $this->studentId, $this->category, $this->description, $this->amount, $this->date);
        return $stmt->execute();
    }
}

// Expenses Class
class Expenses {
    private $studentId;
    private $category;
    private $description;
    private $amount;
    private $date;
    private $conn;

    public function __construct($studentId, $category, $description, $amount, $date, $conn) {
        $this->studentId = $studentId;
        $this->category = $category;
        $this->description = $description;
        $this->amount = $amount;
        $this->date = $date;
        $this->conn = $conn;
    }

    public function add() {
        $stmt = $this->conn->prepare("INSERT INTO transaction (studentid, transtype, category, description, amount, date) VALUES (?, 'expenses', ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $this->studentId, $this->category, $this->description, $this->amount, $this->date);
        return $stmt->execute();
    }
}

// Handle POST request for adding a transaction
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $studentid = $student_id;
    $transtype = $_POST['transtype']; // 'income' or 'expenses'
    $category = $_POST['category'];
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];

    if ($transtype === 'income') {
        $income = new Income($studentid, $category, $description, $amount, $date, $conn);
        if ($income->add()) {
            header("Location: transaction.php");
            exit();
        } else {
            echo "Error adding income: " . $conn->error;
        }
    } elseif ($transtype === 'expenses') {
        $expenses = new Expenses($studentid, $category, $description, $amount, $date, $conn);
        if ($expenses->add()) {
            header("Location: transaction.php");
            exit();
        } else {
            echo "Error adding expenses: " . $conn->error;
        }
    }
}

// Handle POST request for deleting a transaction
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action']) && $_POST['action'] === 'delete') {
    // Get the transaction ID and student ID from the form submission
    $transactionId = $_POST['transactionid'];
    $studentId = $_POST['studentid'];

    // Prepare and execute the deletion query
    $stmt = $conn->prepare("DELETE FROM transaction WHERE transid = ? AND studentid = ?");
    $stmt->bind_param("ss", $transactionId, $studentId);
    if ($stmt->execute()) {
        echo "Transaction deleted successfully.";
    } else {
        echo "Error deleting transaction: " . $stmt->error;
    }
    $stmt->close();
}

// Check if the form was submitted for editing a transaction
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $transactionId = $_POST['transactionid'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];

    // Prepare and bind
    $stmt = $conn->prepare("UPDATE transaction SET category = ?, description = ?, amount = ?, date = ?
    WHERE transid = ? AND studentid = ?");
    $stmt->bind_param("ssssis", $category, $description, $amount, $date, 
    $transactionId, $student_id);

    // Execute the statement
    if ($stmt->execute()) {
        header("Location: transaction.php");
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
            margin-right: 25px;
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

        .transaction-containers {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            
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

        .switchbtn{
            display: inline-block;
            padding: 8px;
            background-color: #f0f0f0;
            margin-left: 80px;
            border-radius: 50px;
        }

        .switch-btn {
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 50px;
            background-color: #f0f0f0;
            color: #555;
            cursor: pointer;
            width: 150px;
            text-align: center;
            margin: 0 2px;        
        }

        .switch-btn.active {
            background-color: #fff;
            color: black;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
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

        .expenseimg{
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

        .filtercontainer {
            display: flex;               /* Enable Flexbox */
            justify-content: space-between; /* Distribute space between items */
            align-items: center;        /* Align items vertically in the center */
        }

        .filter-dropdown {
            margin-left: auto;          /* Push the dropdown to the right */
            margin-right: 20px;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background-color: #e8e8e8;
            color: #6e6e6b;
            font-size: 15px;
        }

        .expenses{
            background-color: white;
            padding: 10px 25px 25px 25px;
            margin: 20px 25px;
            border-radius: 10px;
            color: red;
        }
       
        .expenses h2{
            font-size: 20px;
            font-family: Arial;
            font-weight: 600;
            padding: 5px;
        }

        .income{
            background-color: white;
            padding: 20px;
            margin: 20px 25px;
            color: green;
        }

        .income h2{
            font-size: 20px;
            font-family: Arial;
            font-weight: 600;
            padding: 5px;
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

        td.amount{
            color: red;
            font-family: Verdana;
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

        td .editexpenses{
            font-size: 15px;
            font-weight: 500;
            padding: 8px 20px;
            border: none;
            border-radius: 5px;
            background-color: #fcbe15;
            color: white;
            margin-right: 5px;
        }

        td .deleteexpenses{
            font-size: 15px;
            font-weight: 500;
            padding: 8px 20px;
            border: none;
            border-radius: 5px;
            background-color: #f81578;
            color: white;
        }

        td .editexpenses:hover{
            background-color: #e5a802;
        }

        td .deleteexpenses:hover{
            background-color: #be0053;
        }

        tbody tr:hover {
            background-color: #f1f1f1;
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

        .categorysubmitbtn:hover{
            background-color: #7e45f0;
        }
        
        #categoryTitle {
            font-weight: bold;
            margin-bottom: 10px;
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
        <a href="overview.php"><img src="images/overview.png" alt="Overview">Overview</a>
        <a href="#" class="active"><img src="images/transaction.png" class="icon" alt="Transactions">Transactions</a>
        <a href="budget.php"><img src="images/budget.png" class="icon2" alt="Budgets">Budgets</a>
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
        <h1>Transactions</h1>
        <div class ="addrecord">
            <button class="btn" onclick="openTransactionModal()"><img src="images/plus.png" class="plusicon">Add New</button>
        </div>

        <!-- Expenses Container -->
        <div class="expenses" id="expensesContainer">
            <div class="filtercontainer">
                <h2>Expenses</h2>
                <form method="POST" action="">
                    <select class="filter-dropdown" name="category" id="categoryFilter" onchange="this.form.submit()">
                        <option value="">Filter by</option>
                        <option value="meals">Meals</option>
                        <option value="entertainment">Entertainment</option>
                        <option value="tuition fee">Tuition Fee</option>
                        <option value="transportation">Transportation</option>
                        <option value="accomodation">Accomodation</option>
                        <option value="other">Other</option>
                    </select>
                </form>
            </div>

                <?php
                    // Initialize a variable to hold the selected category
                    $eselectedCategory = isset($_POST['category']) ? $_POST['category'] : '';

                    // Prepare the SQL statement based on the selected category
                    if ($eselectedCategory) {
                        $stmt = $conn->prepare("SELECT * FROM transaction WHERE transtype = 'expenses' AND studentid = ? AND category = ?");
                        $stmt->bind_param("ss", $student_id, $eselectedCategory); // Bind the student ID and selected category
                    } else {
                        $stmt = $conn->prepare("SELECT * FROM transaction WHERE transtype = 'expenses' AND studentid = ?");
                        $stmt->bind_param("s", $student_id); // Bind the student ID
                    } 

                    // Execute the statement
                    $stmt->execute();
                    $expenses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

                    if (empty($expenses)) {
                        echo "<p>No expenses recorded.</p>";
                    } else {
                        echo "<table>
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Description</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>";

                        foreach ($expenses as $etransaction) {
                            echo "<tr class='transaction-item'>
                                    <td class='transcategory'>{$etransaction['category']}</td>
                                    <td class='description'>{$etransaction['description']}</td>
                                    <td class='amount'>-RM{$etransaction['amount']}</td>
                                    <td>{$etransaction['date']}</td>
                                    <td>
                                        <button class='editexpenses' onclick=\"openEditModal('{$etransaction['transid']}', '{$etransaction['category']}', '{$etransaction['description']}', '{$etransaction['amount']}', '{$etransaction['date']}')\">Edit</button>
                                        <form action='transaction.php' method='POST' style='display:inline;'>
                                            <input type='hidden' name='action' value='delete'>
                                            <input type='hidden' name='transactionid' value='{$etransaction['transid']}'>
                                            <input type='hidden' name='studentid' value='{$student_id}'>
                                            <button type='submit' class='deleteexpenses' onclick=\"return confirm('Are you sure you want to delete this expense?');\">Delete</button>
                                        </form>
                                    </td>
                                </tr>";
                        }
                        echo "</tbody></table>";
                    }
            ?>
        </div>

        <div class="income" id="incomeContainer">
                <div class="filtercontainer">
                    <h2>Income</h2>
                    <form method="POST" action="">
                        <select class="filter-dropdown" name="incomecategory" id="categoryFilter" onchange="this.form.submit()">
                            <option value="">Filter by</option>
                            <option value="pocket money">Pocket Money</option>
                            <option value="internships">Internships</option>
                            <option value="scholarships">Scholarships</option>
                            <option value="part time">Part Time</option>
                            <option value="other">Other</option>
                        </select>
                    </form>
                </div>
            <?php
                // Initialize a variable to hold the selected category
                $iselectedCategory = isset($_POST['incomecategory']) ? $_POST['incomecategory'] : '';

                // Prepare the SQL statement based on the selected category
                if ($iselectedCategory) {
                    $stmt = $conn->prepare("SELECT * FROM transaction WHERE transtype = 'income' AND studentid = ? AND category = ?");
                    $stmt->bind_param("ss", $student_id, $iselectedCategory); // Bind the student ID and selected category
                } else {
                    $stmt = $conn->prepare("SELECT * FROM transaction WHERE transtype = 'income' AND studentid = ?");
                    $stmt->bind_param("s", $student_id); // Bind the student ID
                } 
            
                // Execute the statement
                $stmt->execute();
                 $income = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

            if (empty($income)) {
                echo "<p>No income recorded.</p>";
            } else {
                echo "<table>
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>";

        foreach ($income as $itransaction) {
            echo "<tr class='transaction-item'>
                    <td class='transcategory'>{$itransaction['category']}</td>
                    <td class='description'>{$itransaction['description']}</td>
                    <td class='incomeamount'>RM{$itransaction['amount']}</td>
                    <td>{$itransaction['date']}</td>
                    <td>
                        <button class='editexpenses' onclick=\"openEditModal('{$itransaction['transid']}', '{$itransaction['category']}', '{$itransaction['description']}', '{$itransaction['amount']}', '{$itransaction['date']}')\">Edit</button>
                        <form action='transaction.php' method='POST' style='display:inline;'>
                        <input type='hidden' name='action' value='delete'>
                            <input type='hidden' name='transactionid' value='{$itransaction['transid']}'>
                            <input type='hidden' name='studentid' value='{$student_id}'>
                            <button type='submit' class='deleteexpenses' onclick=\"return confirm('Are you sure you want to delete this expense?');\">Delete</button>
                        </form>
                    </td>
                
                </tr>";
        }
        echo "</tbody></table>";
               
    }
            // Close the connection
    $conn->close();
?>

            </div>
        </div>
    </div>

    <div id="transactionModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeTransactionModal()">
                <img src='images/close.png' class="closebtn">
            </span>
            <h2>Transaction Category</h2>

            <!-- Switch Buttons -->
             <div class="switchbtn">
                <button id="expensesbtn" class="switch-btn active" onclick="switchCategory('expenses')">Expenses</button>
                <button id="incomebtn" class="switch-btn" onclick="switchCategory('income')">Income</button>
            </div>

            <!--Expense Categories -->
            <div id="expenseCategories" class="category-grid">
                <div class="category-item" onclick="selectCategory('Meals')">
                    <img src="images/meal.png" class="expenseimg">
                    <span>Meals</span>
                </div>
                <div class="category-item" onclick="selectCategory('Entertainment')">
                    <img src="images/entertainment.png" class="expenseimg">
                    <span>Entertainment</span>
                </div>
                <div class="category-item" onclick="selectCategory('Tuition Fee')">
                    <img src="images/tuition.png" class="expenseimg">
                    <span>Tuition Fee</span>
                </div>
                <div class="category-item" onclick="selectCategory('Transportation')">
                    <img src="images/transportation.png" class="expenseimg">
                    <span>Transportation</span>
                </div>
                <div class="category-item" onclick="selectCategory('Accomodation')">
                    <img src="images/accomodation.png" class="expenseimg">
                    <span>Accommodation</span>
                </div>
                <div class="category-item" onclick="selectCategory('Other')">
                    <img src="images/other.png" class="expenseimg">
                    <span>Other</span>
                </div>
            </div>

             <!-- Income Categories -->
             <div id="incomeCategories" class="category-grid" style="display: none;">
                <div class="category-item" onclick="selectCategory('Pocket Money')">
                    <img src="images/pocketmoney.png" class="expenseimg">
                    <span>Pocket Money</span>
                </div>
                <div class="category-item" onclick="selectCategory('Internships')">
                    <img src="images/internship.png" class="expenseimg">
                    <span>Internships</span>
                </div>
                <div class="category-item" onclick="selectCategory('Scholarships')">
                    <img src="images/scholarship.png" class="expenseimg">  
                    <span>Scholarships</span>
                </div>
                <div class="category-item" onclick="selectCategory('Part Time')">
                    <img src="images/partime.png" class="expenseimg">
                    <span>Part Time</span>
                </div>
                <div class="category-item" onclick="selectCategory('Other')">
                    <img src="images/other.png" class="expenseimg">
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
            <h2>Add Category</h2>
            <form id="categorymodelForm" method="POST" action="transaction.php">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="transtype" id="transactionType">
            <div class="form-group">
                    <label for="description">Description</label>
                    <input type="text" name="description" id="description" required>
                </div>
                <div class="form-group">
                    <label for="amount">Amount</label>
                    <input type="number" name="amount" id="amount" step="0.01" required placeholder="RM">
                </div>
                <div class="form-group">
                    <label for="date">Date</label>
                    <input type="date" name="date" id="date" required>
                </div>
                <input type="hidden" name="category" id="categoryInput">
                <button type="submit" name="submitcategory" class="categorysubmitbtn">Add an Amount</button>
            </form>

        </div>
    </div>

    <!--Edit Form-->
    <div id="editModal" style="display:none;" class="editmodal">
        <div class="editmodal-content">
            <span class="close" onclick="closeModal()">
                <img src='images/close.png' class="closebtn">
            </span>
            <h2>Edit Transaction</h2>
            <form id="editForm" action="transaction.php" method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="transactionid" id="editTransactionId">
                <div class="form-group">
                    <label for="editCategory">Category:</label>
                    <input type="text" name="category" id="editCategory" required>
                </div>
                <div class="form-group">
                    <label for="editDescription">Description:</label>
                    <input type="text" name="description" id="editDescription" required>
                </div>
                <div class="form-group">
                    <label for="editAmount">Amount:</label>
                    <input type="text" name="amount" id="editAmount" required>
                </div>
                <div class="form-group">
                    <label for="editDate">Date:</label>
                    <input type="date" name="date" id="editDate" required>
                </div>
                
                <button type="submit" class="editbtn">Update Transaction</button>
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
        let currentTransactionType = 'expenses';
        let selectedCategory = '';

        function openTransactionModal() {
            document.getElementById('transactionModal').style.display = 'flex';
        }

        function closeTransactionModal() {
            document.getElementById('transactionModal').style.display = 'none';
        }

        function switchCategory(type) {
            currentTransactionType = type;

            if (type === 'expenses') {
                document.getElementById('expensesbtn').classList.add('active');
                document.getElementById('incomebtn').classList.remove('active');
                document.getElementById('expenseCategories').style.display = 'grid';
                document.getElementById('incomeCategories').style.display = 'none';
            } else {
                document.getElementById('incomebtn').classList.add('active');
                document.getElementById('expensesbtn').classList.remove('active');
                document.getElementById('expenseCategories').style.display = 'none';
                document.getElementById('incomeCategories').style.display = 'grid';
            }
        }

        function selectCategory(category) {
            selectedCategory = category;
            closeTransactionModal();
            document.getElementById('categoryModal').style.display = 'flex';
        }

        function closecategoryModal(){
            document.getElementById('categoryModal').style.display = 'none';
        }
        
        function resetForm(){
            document.getElementById('description').value = '';
            document.getElementById('amount').value = '';
            document.getElementById('date').value = '';
        }

        document.getElementById('categorymodelForm').addEventListener('submit', function(event) {
            // Prevent the default form submission behavior temporarily
            event.preventDefault();

            // Set the hidden inputs with the selected values
            document.getElementById('transactionType').value = currentTransactionType;
            document.getElementById('categoryInput').value = selectedCategory;

            // Optionally: You can log values for debugging
            console.log("Transaction Type: ", currentTransactionType);
            console.log("Selected Category: ", selectedCategory);

            // Submit the form programmatically
            this.submit(); 
            resetForm();
            closecategoryModal();
        });

        //Edit 
        function openEditModal(transid, category, description, amount, date) {
            document.getElementById("editTransactionId").value = transid;
            document.getElementById("editCategory").value = category;
            document.getElementById("editDescription").value = description;
            document.getElementById("editAmount").value = amount;
            document.getElementById("editDate").value = date;
            
            document.getElementById("editModal").style.display = "flex";
        }

        function closeModal() {
            document.getElementById("editModal").style.display = "none";
        }

    </script>
</body>
</html>