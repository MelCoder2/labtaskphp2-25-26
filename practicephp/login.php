<?php  
session_start();
$session_id = session_id();
if (isset($_SESSION['username'])) {
    header("location: welcome.php");
    exit();

}

$users = [
    "admin" => "1234",
    "michael" => "pass123",
    "student1" => "abc123"
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];
}

    if (isset($users[$username]) && $users[$username] === $password) {

        $_SESSION['username'] = $username;

        header("location: welcome.php");
        exit();

    }else{
        $error = "Invalid Username Or Password!";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
</head>
<body>

<h2>Login</h2>
    
<form methods="POST">
    username: <input type="text" name="username" required><br><br>
    password: <input type="password" name="password" required><br><br>
    <button type="submit"> login </button>
</form>
<scritpt>
    let phpSessionId = "<?php echo $session_id; ?>"
    sessionStorage.setItem("PHP_SESSION_ID", phpSessionId);
</scritpt>
    
</body>
</html>