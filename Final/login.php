<?php
    include __DIR__ . '/includes/includes.php';
    if(checkLogin()) {
        header('Location: admin.php');
        exit;
    }
    // Username is admin
    // Password is finalproject
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
        $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_SPECIAL_CHARS);
        $errors = [];

        if($username === '' || empty($username)) {
            $errors['username'] = 'Username is empty!';
        }
        if($password === '' || empty($password)){
            $errors['password'] = 'Password is empty!';
        }
        
        if(empty($errors)) {
            $user = getUser($db, $username);
            if($user != false) {
                if(checkPassword($db, $username, $password)) {
                    $_SESSION['user_id'] = true;
                    header('Location: admin.php');
                    exit;
                } else {
                    $errors['login'] = 'Username and/or password is incorrect!';
                } 
            } else {
                $errors['login'] = 'Username and/or password is incorrect!';
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <?php bootstrapLink() ?>
</head>
<body>
    <?php getNavbar('Login')?>
    <div style="margin: 5%;">
        <h1 style="text-align: center;">Admin Login</h1>
        <form method="POST">
            <label style="margin-top: 5%;" class="form-label" for="name">Username</label>
            <input class="form-control" type="text" name="username" id="username">
            <?php if(!empty($errors['username'])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php printSafe($errors['username']) ?>
                </div>
            <?php } ?>

            <label style="margin-top: 5%;" class="form-label" for="password">Password</label>
            <input class="form-control" type="text" name="password" id="password">
            <?php if(!empty($errors['password'])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php printSafe($errors['password']) ?>
                </div>
            <?php } ?>

            <div style="text-align: center;">
                <button type="submit" style="margin-top: 5%;" class="btn btn-primary mb-3">Login</button>
            </div>
            <?php if(empty($errors['username']) && empty($errors['password']) && !empty($errors['login'])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php printSafe($errors['login']) ?>
                </div>
            <?php } ?>
        </form>
    </div>
    <?php bootstrapScripts() ?>
</body>
</html>