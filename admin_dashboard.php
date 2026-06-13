<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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

        .welcome {
            padding: 30px;
            font-size: 18px;
            color: #2c3e50;
        }

        .cards {
            display: flex;
            gap: 20px;
            padding: 0 30px;
            flex-wrap: wrap;
        }

        .card {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            width: 200px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .card h2 {
            font-size: 40px;
            color: #2c3e50;
        }

        .card p {
            color: #777;
            margin-top: 10px;
        }

        .links {
            padding: 30px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .links a {
            background-color: #2c3e50;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        .links a:hover {
            background-color: #1a252f;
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

$total_books = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM books"));
$total_users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$total_borrowed = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM borrowing WHERE status='borrowed'"));
?>

<div class="navbar">
    <h1>📚 Library System — Admin</h1>
    <a href="logout.php">Logout</a>
</div>

<div class="welcome">
    Welcome, <?php echo $_SESSION['user_name']; ?>! 👋
</div>

<div class="cards">
    <div class="card">
        <h2><?php echo $total_books; ?></h2>
        <p>Total Books</p>
    </div>
    <div class="card">
        <h2><?php echo $total_users; ?></h2>
        <p>Total Users</p>
    </div>
    <div class="card">
        <h2><?php echo $total_borrowed; ?></h2>
        <p>Borrowed Books</p>
    </div>
</div>

<div class="links">
    <a href="add_book.php">➕ Add Book</a>
    <a href="manage_books.php">📖 Manage Books</a>
    <a href="manage_users.php">👥 Manage Users</a>
    <a href="borrow_records.php">📋 Borrow Records</a>
</div>

</body>
</html>