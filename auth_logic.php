<?php
include('includes/db.php');

// registration logic
if(isset($_POST['register'])){
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $ff_name = sanitize_input($_POST['ff_name']);
    $ff_uid = sanitize_input($_POST['ff_uid']);
    $pass = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if($pass !== $confirm){
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
        exit();
    }

    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
    
    $check = $conn->query("SELECT id FROM users WHERE email='$email' OR username='$name'");
    if($check->num_rows > 0){
        echo "<script>alert('Email or Username already exists!'); window.history.back();</script>";
    } else {
        $sql = "INSERT INTO users (username, email, password, ff_name, ff_uid) 
                VALUES ('$name', '$email', '$hashed_pass', '$ff_name', '$ff_uid')";
        
        if($conn->query($sql)){
            $new_user_id = $conn->insert_id;
            
            // Automatic Welcome Notification
            $title = "Welcome to the Throne, Sultan!";
            $msg = "Aapka account Sultan Champion Arena mein activate ho chuka hai. Matches join karein aur apni jeet ka safar shuru karein. Good luck warrior!";
            $conn->query("INSERT INTO notifications (user_id, title, message, type) VALUES ('$new_user_id', '$title', '$msg', 'welcome')");
            
            echo "<script>alert('Registration Successful!'); window.location='login.php';</script>";
        }
    }
}

// login logic
if(isset($_POST['login'])){
    $email = sanitize_input($_POST['email']);
    $pass = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($res->num_rows > 0){
        $user = $res->fetch_assoc();
        if(password_verify($pass, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['username'];
            header("Location: dashboard.php");
        } else {
            echo "<script>alert('Incorrect Password!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Account not found!'); window.history.back();</script>";
    }
}
?>