<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>

    <style>
        body {
            font-family: Arial;
            background: linear-gradient(to right, #ff9a9e, #fad0c4);
            margin: 0;
            padding: 0;
        }

        .container {
            width: 60%;
            margin: auto;
            margin-top: 40px;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        h2 {
            color: #ff4d6d;
        }

        input {
            padding: 10px;
            margin: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
            width: 30%;
        }

        button {
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            background: #ff4d6d;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background: #e63950;
        }

        table {
            width: 100%;
            margin-top: 15px;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th {
            background: #ff4d6d;
            color: white;
        }

        td {
            text-align: center;
            padding: 8px;
        }

        .msg {
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
        }

        .success {
            background: #d4edda;
            color: #155724;
        }

        .delete {
            background: #f8d7da;
            color: #721c24;
        }

    </style>

</head>

<body>

<div class="container">

<!-- ADD -->
<h2>Add</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Enter Name" required>
    <input type="email" name="email" placeholder="Enter Email" required>
    <button type="submit" name="add">Add</button>
</form>

<!-- DELETE -->
<h2>Delete</h2>
<form method="POST">
    <input type="number" name="id" placeholder="Enter ID" required>
    <button type="submit" name="delete">Delete</button>
</form>

<hr>

<h2>Read</h2>

<?php
// ADD
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    if ($conn->query("INSERT INTO students (name, email) VALUES ('$name','$email')")) {
        echo "<div class='msg success'>Student Added Successfully</div>";
    }
}

// DELETE
if (isset($_POST['delete'])) {
    $id = $_POST['id'];

    if ($conn->query("DELETE FROM students WHERE id=$id")) {
        echo "<div class='msg delete'>Student Deleted Successfully</div>";
    }
}

// READ
$result = $conn->query("SELECT * FROM students");

echo "<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
</tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['name']}</td>
    <td>{$row['email']}</td>
    </tr>";
}

echo "</table>";
?>

</div>

</body>
</html>