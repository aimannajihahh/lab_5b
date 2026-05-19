<?php
session_start(); // Memulakan session untuk auth tracking

include 'db.php';
include 'user.php';

if (isset($_POST['submit']) && ($_SERVER['REQUEST_METHOD'] == 'POST')) {
    $database = new Database();
    $db = $database->getConnection();

    $matric = $db->real_escape_string($_POST['matric']);
    $password = $db->real_escape_string($_POST['password']);

    if (!empty($matric) && !empty($password)) {
        $user = new User($db);
        $userDetails = $user->getUser($matric);

        if ($userDetails && password_verify($password, $userDetails['password'])) {
            // Set session apabila login sukses
            $_SESSION['loggedin'] = true;
            $_SESSION['matric'] = $userDetails['matric'];
            
            // Redirect ke halaman paparan data
            header("Location: read.php");
            exit();
        } else {
            // Struktur HTML pastel cutesy untuk ralat login
            echo '
            <!DOCTYPE html>
            <html>
            <head><link rel="stylesheet" href="style.css"></head>
            <body>
                <div class="error-message">
                    Invalid username or password, try <a href="login.php">login</a> again.
                </div>
            </body>
            </html>';
        }
    } else {
        echo 'Please fill in all required fields.';
    }
    
    // Tutup sambungan database
    $db->close();
} // Tag penutup untuk IF utama (POST submit)
?>