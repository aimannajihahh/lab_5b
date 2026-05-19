<?php
include 'db.php';
include 'user.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();

    $user = new User($db);
    
    $result = $user->createUser($_POST['matric'], $_POST['name'], $_POST['password'], $_POST['role']);

    $db->close();

    if ($result === true) {
        // Redirect ke login selepas pendaftaran berjaya
        header("Location: login.php");
        exit();
    } else {
        echo "Registration failed: " . $result;
    }
}
?>