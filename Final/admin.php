<?php
    include __DIR__ . '/includes/includes.php';
    if (!checkLogin()) {
        header('Location: login.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration</title>
</head>
<body>
    <?php getNavbar('Administration') ?>
</body>
</html>