<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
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
            background-color: #27ae60;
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
            color: #27ae60;
        }

        .card p {
            color: #777;
            margin-top: 10px;
        }

        .section {
            padding: 30px;
        }

        .section h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        th {
            background-color: #27ae60;
            color: white;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .status-borrowed {
            background-color: #e74c3c;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
        }

        .status-returned {
            background-color: #27ae60;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
        }

        .no-records {
            text-align: center;
            padding: 30px;
            color: #777;
        }
    </style>
</head>
<body>

<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'student') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$total_borrowed = mysqli_num_rows(mysqli_query($conn, 
    "SELECT * FROM borrowing WHERE user_id=$user_id AND status='borrowed'"));
$total_returned = mysqli_num_rows(mysqli_query($conn, 
    "SELECT * FROM borrowing WHERE user_id=$user_id AND status='returned'"));
$total_books = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM books"));

$my_books = mysqli_query($conn, "
    SELECT books.title, books.author, books.category,
           borrowing.borrow_date, borrowing.return_date, borrowing.status
    FROM borrowing
    JOIN books ON borrowing.book_id = books.id
    WHERE borrowing.user_id = $user_id
    ORDER BY borrowing.id DESC
");
?>

<div class="navbar">
    <h1>📚 Library System — Student</h1>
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
        <h2><?php echo $total_borrowed; ?></h2>
        <p>Books Borrowed</p>
    </div>
    <div class="card">
        <h2><?php echo $total_returned; ?></h2>
        <p>Books Returned</p>
    </div>
</div>

<div class="section">
    <h2>📋 My Borrowed Books</h2>

    <table>
        <tr>
            <th>Book Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>Borrow Date</th>
            <th>Return Date</th>
            <th>Status</th>
        </tr>

        <?php if (mysqli_num_rows($my_books) == 0) { ?>
        <tr>
            <td colspan="6" class="no-records">
                You have not borrowed any books yet
            </td>
        </tr>
        <?php } else { ?>
        <?php while ($row = mysqli_fetch_assoc($my_books)) { ?>
        <tr>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['author']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['borrow_date']; ?></td>
            <td><?php echo $row['return_date'] ? $row['return_date'] : 'Not returned'; ?></td>
            <td>
                <span class="status-<?php echo $row['status']; ?>">
                    <?php echo strtoupper($row['status']); ?>
                </span>
            </td>
        </tr>
        <?php } ?>
        <?php } ?>
    </table>
</div>

</body>
</html>