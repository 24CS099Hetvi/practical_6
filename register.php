<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Input sanitization
    $fullname = htmlspecialchars(trim($_POST['fullname']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));

    // Check if inputs are not empty
    if (!empty($fullname) && !empty($email) && !empty($password)) {
        // Store data in a text file
        $data = "Name: $fullname | Email: $email | Password: $password\n";
        file_put_contents("data.txt", $data, FILE_APPEND);

        // Redirect to success page
        header("Location: success.php");
        exit();
    } else {
        // Redirect to error page
        header("Location: error.php");
        exit();
    }
} else {
    echo "Invalid request method.";
}
?>
