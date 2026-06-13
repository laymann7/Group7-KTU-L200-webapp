<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrow Book</title>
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

        select, input {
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

        .error {
            color: red;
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
    $user_id = $_POST['user_id'];
    $book_id = $_POST['book_id'];
    $borrow_date = $_POST['borrow_date'];

    $check = mysqli_query($conn, "SELECT * FROM borrowing WHERE user_id=$user_id AND book_id=$book_id AND status='borrowed'");
    if (mysqli_num_rows($check) > 0) {
        $error = "This student already borrowed this book!";
    } else {
        $query = "INSERT INTO borrowing (user_id, book_id, borrow_date, status) VALUES ('$user_id', '$book_id', '$borrow_date', 'borrowed')";
        if (mysqli_query($conn, $query)) {
            $success = "Book borrowed successfully!";
        }
    }
}

$users = mysqli_query($conn, "SELECT * FROM users WHERE role='student'");
$books = mysqli_query($conn, "SELECT * FROM books WHERE quantity > 0");
?>

<div class="navbar">
    <h1>📚 Library System — Admin</h1>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>➕ New Borrow Record</h2>

    <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <div class="form-group">
            <label>Select Student</label>
            <select name="user_id" required>
                <option value="">-- Select Student --</option>
                <?php while ($user = mysqli_fetch_assoc($users)) { ?>
                <option value="<?php echo $user['id']; ?>">
                    <?php echo $user['name']; ?>
                </option>
                <?php } ?>
            </select>
        </div>
        <div class="form-group">
            <label>Select Book</label>
            <select name="book_id" required>
                <option value="">-- Select Book --</option>
                <?php while ($book = mysqli_fetch_assoc($books)) { ?>
                <option value="<?php echo $book['id']; ?>">
                    <?php echo $book['title']; ?>
                </option>
                <?php } ?>
            </select>
        </div>
        <div class="form-group">
            <label>Borrow Date</label>
            <input type="date" name="borrow_date" required>
        </div>
        <button type="submit">Record Borrow</button>
    </form>

    <a class="back" href="borrow_records.php">← Back to Borrow Records</a>
</div>

</body>
</html>