<?php
    include __DIR__ . '/includes/includes.php';
    // Username is admin
    // Password is finalproject
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $errors = [];

        if($username === '' || empty($username)) {
            $errors['name'] = 'Name is empty!';
        }
        if($password === '' || empty($password)){
            $errors['email'] = 'Email is empty!';
        }
        
        if(empty($errors)) {
            $user = getUser($db, $username);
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
    <?php bootstrapScripts() ?>
    <p><?php echo($user['username']) ?></p>
    <div style="margin: 5%;">
        <h1 style="text-align: center;">Admin Login</h1>
        <form action="POST">
            <label class="form-label" for="name">Username</label>
            <input class="form-control" type="text" name="username" id="username">
            <?php if(!empty($errors['username'])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php printSafe($errors['username']) ?>
                </div>
            <?php } ?>

            <label style="margin-top: 5%;" class="form-label" for="name">Password</label>
            <input class="form-control" type="text" name="password" id="password">
            <?php if(!empty($errors['password'])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php printSafe($errors['password']) ?>
                </div>
            <?php } ?>

            <div style="text-align: center;">
                <button type="submit" style="margin-top: 5%;" class="btn btn-primary mb-3">Login</button>
            </div>
        </form>
    </div>
</body>
</html>