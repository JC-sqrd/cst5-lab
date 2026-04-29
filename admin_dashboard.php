<?php
session_start();

include 'verify.php';
include 'db_connection.php';

    $sql = "SELECT id,username  FROM  users";
    $result = $conn->query($sql);
    $user_data = $_SESSION["user_data"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DASHBOARD</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f7fc;
        display: grid;
        grid-template-row: auto 1fr auto;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .container {
        width: 100%;
        max-width: 500px;
        background-color: white;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        padding: 20px;
    }

    h2 {
        text-align: center;
        color: #333;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    label {
        font-size: 14px;
        margin-bottom: 5px;
        color: #555;
    }

    input[type="text"],
    input[type="password"],
    input[type="tel"] {
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 16px;
    }

    button {
        padding: 10px;
        font-size: 16px;
        color: white;
        background-color: #b23b3b;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    button:hover {
        background-color: #904e4e;
    }

    .form-toggle {
        text-align: center;
        margin-top: 10px;
    }

    .form-toggle a {
        color: #007bff;
        text-decoration: none;
        font-size: 14px;
    }

    .form-toggle a:hover {
        text-decoration: underline;
    }

    .form-container {
        display: none;
    }

    .form-container.active {
        display: block;
    }

    .gif-container {
        text-align: center;
        margin-bottom: 20px;
    }

    .gif-container img {
        max-width: 100%;
        height: auto;
    }
    </style>

</head>
<body>
    <h1>
        Admin Dashboard
    </h1>   

    <div>
        Welcom back, <?php echo $user_data['full_name'] . "!";?>
    </div>
    <div>
        <table>
            <tr>
                <th>Username</th>
                <th>Email</th>
            <tr>
            <tr>
                <th><?php echo $user_data['username'] ?></th>
                <th><?php echo $user_data['email'] ?></th>
            </tr>
        </table>
    </div>


    <form action="logout.php" method="post">
        <button type="submit">
            Logout
        </button>
    </form>
    
</body>
</html>