<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "Testdb");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// CREATE
if (isset($_POST['save'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $conn->query("INSERT INTO users (name, email) VALUES ('$name', '$email')");
    header("Location: crud.php");
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: crud.php");
}

// EDIT
$edit = false;
$name = $email = "";
if (isset($_GET['edit'])) {
    $edit = true;
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM users WHERE id=$id");
    $row = $result->fetch_assoc();
    $name = $row['name'];
    $email = $row['email'];
}

// UPDATE
if (isset($_POST['update'])) {
    $id    = $_POST['id'];
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $conn->query("UPDATE users SET name='$name', email='$email' WHERE id=$id");
    header("Location: crud.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP CRUD - Testdb</title>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(120deg, #020617, #020617);
            color: #e5e7eb;
            padding: 40px;
        }

        h2 {
            color: #38bdf8;
            margin-bottom: 25px;
        }

        .container {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
        }

        /* FORM */
        .card {
            background: #020617;
            padding: 25px;
            border-radius: 12px;
            width: 380px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.6);
        }

        .card h3 {
            margin-bottom: 15px;
            color: #f8fafc;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #334155;
            background: #020617;
            color: #e5e7eb;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #38bdf8;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-save {
            background: #1e40af;
            color: white;
        }

        .btn-update {
            background: #b91c1c;
            color: white;
        }

        button:hover {
            opacity: 0.9;
        }

        /* TABLE */
        table {
            border-collapse: collapse;
            width: 650px;
            background: #020617;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.6);
        }

        th {
            background: #1e3a8a;
            padding: 14px;
            text-transform: uppercase;
            font-size: 13px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #334155;
            text-align: center;
        }

        tr:hover {
            background: #020617;
        }

        .edit {
            color: #38bdf8;
            font-weight: 600;
            margin-right: 10px;
            text-decoration: none;
        }

        .delete {
            color: #ef4444;
            font-weight: 600;
            text-decoration: none;
        }

        .delete:hover {
            text-decoration: underline;
        }

        .edit:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<h2>PHP CRUD System</h2>

<div class="container">

    <!-- FORM -->
    <div class="card">
        <h3><?= $edit ? "Update User" : "Add New User" ?></h3>

        <form method="post">
            <input type="hidden" name="id" value="<?= $edit ? $id : '' ?>">

            <input type="text" name="name" placeholder="Full Name" value="<?= $name ?>" required>
            <input type="email" name="email" placeholder="Email Address" value="<?= $email ?>" required>

            <?php if ($edit): ?>
                <button class="btn-update" type="submit" name="update">Update User</button>
            <?php else: ?>
                <button class="btn-save" type="submit" name="save">Save User</button>
            <?php endif; ?>
        </form>
    </div>

    <!-- TABLE -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM users");
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td>
                <a class="edit" href="crud.php?edit=<?= $row['id'] ?>">Edit</a>
                <a class="delete" href="crud.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>

</body>
</html>
