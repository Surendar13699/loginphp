<?php
$host = "localhost";
$dbname = "continue";
$username = "root";
$password = "";


$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) 
    {
    die("connection:" . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phonenumber= trim($_POST['phonenumber']);
    $password = trim($_POST['password']);
    $confirmpassword = trim($_POST['confirmpassword']);
    $DOB = trim($_POST['DOB']);
    $stmt = $conn->prepare("INSERT INTO guestS(username, email,phonenumber, password, confirmpassword, DOB) VALUES (?, ?, ?,?,?,?)");
    if(!$stmt){
        die("Prepare Failed:" .$conn->error);
    }
    $stmt->bind_param("ssssss", $name, $email, $phonenumber, $password, $confirmpassword, $DOB);
    if ($stmt->execute()) {
        echo "Submitted Successfully";
    } else {
        echo "Something went Wrong" . $conn->error;
    }
    $stmt->close();
}
$conn->close();

?>