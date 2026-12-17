<?php
   $connection = mysqli_connect('localhost', 'root', '', 'book_db');

    if (!$connection) {
        die('Connection failed: ' . mysqli_connect_error());
    }

    if (isset($_POST['send'])) {
        $name = mysqli_real_escape_string($connection, $_POST['name']);
        $email = mysqli_real_escape_string($connection, $_POST['email']);
        $question = mysqli_real_escape_string($connection, $_POST['question']);

        $request = "INSERT INTO questions_form(name, email, question) VALUES('$name', '$email', '$question')";

        if (!mysqli_query($connection, $request)) {
            echo 'Error: ' . mysqli_error($connection);
        }
    } else {
        echo 'something went wrong please try again!';
    }
?>