<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "niimaabdulkadri64@.com"; // <- Replace with your real email
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    $fullMessage = "You got a new message from:\n\n".
                   "Name: $name\n".
                   "Email: $email\n".
                   "Subject: $subject\n\n".
                   "Message:\n$message";

    $headers = "From: $email";

    if (mail($to, $subject, $fullMessage, $headers)) {
        echo "Message sent successfully.";
    } else {
        echo "Something went wrong. Please try again.";
    }
}
?>
