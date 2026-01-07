<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT password FROM students WHERE student_id = ?"
    );
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $stmt->bind_result($storedhash);

    if ($stmt->fetch()) {
        if (password_verify($password, $storedhash)) {
            $_SESSION['logged_in'] = true;
            header("Location: dashboard.php");
            exit();
        }
    }
    echo "Invalid login!";
}
?>

<form method="post">
    Student ID: <input type="text" name="student_id" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit" name="login">Login</button>
</form>
