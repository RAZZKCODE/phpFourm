<?php
$login = false;
$showError = false;
if($_SERVER["REQUEST_METHOD"] == "POST"){
    include 'part/db_connect.php';
    $username = $_POST["username"];
    $password = $_POST["password"]; 
    
     
    $sql = "Select * from users where username='$username' AND password='$password'";
    $email = $_POST['loginEmail'];
    $pass = $_POST['loginPass'];
    $num = mysqli_num_rows($result);
    // Use prepared statement for security
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $numRows = $result->num_rows;
    $stmt->close();
    if ($num == 1){
        $login = true;
        session_start();
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header("location: Index.php");
        header("Location: Index.php?loginSuccess=true");
        exit();
    } 
    else{
        $showError = "Invalid Credentials";
    }
}
    
    } else {
        $showError = "User Not Found";
    }
    header("Location: Index.php?loginSuccess=false&error=" . urlencode($showError));
    exit();
}
?>
