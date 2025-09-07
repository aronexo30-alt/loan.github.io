<?php
    include('connect.php');
    if(isset($_POST['submit_btn']))
    $username = $_POST['Name'];
    $email    = $_POST['Email'];
    $password = $_POST['Password'];
    $cpassword = $_POST['Cpassword'];
    $sql = $conn->prepare("INSERT INTO users (name, email, password, cpassword)    
    VALUES ('$username', '$email', '$password', '$cpassword')");
    
    // Execute the statement
    if ($sql->execute()) {
        echo "Data inserted successfully.";
    } else {
        echo "Error: " . $sql->error;
    }
    
    // Close the statement
    $sql->close();

?>

