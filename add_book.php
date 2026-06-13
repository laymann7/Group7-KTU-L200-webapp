<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f0f2f5;
        }

        .navbar {
            background-color: #2c3e50;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h1 {
            font-size: 20px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            background-color: #e74c3c;
            padding: 8px 15px;
            border-radius: 5px;
        }

        .container {
            max-width: 500px;
            margin: 50px auto;
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #555;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #2c3e50;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #1a252f;
        }

        .success {
            color: green;
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #2c3e50;
            text-decoration: none;
        }
    </style>
</head>
<body>

<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

    $query = "INSERT INTO books (title, author, category, quantity) VALUES ('$title', '$author', '$category', '$quantity')";
    
    if (mysqli_query($conn, $query)) {
        $success = "Book added successfully!";
    }
}
?>

<div class="navbar">
    <h1>📚 Library System — Admin</h1>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>➕ Add New Book</h2>

    <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>

    <form method="POST">
        <div class="form-group">
            <label>Book Title</label>
            <input type="text" name="title" placeholder="Enter book title" required>
        </div>
        <div class="form-group">
            <label>Author</label>
            <input type="text" name="author" placeholder="Enter author name" required>
        </div>
        <div class="form-group">
            <label>Category</label>
            <input type="text" name="category" placeholder="e.g. Science, Math, History" required>
        </div>
        <div class="form-group">
            <label>Quantity</label>
            <input type="number" name="quantity" placeholder="Enter number of copies" required>
        </div>
        <button type="submit">Add Book</button>
    </form>

    <a class="back" href="admin_dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>