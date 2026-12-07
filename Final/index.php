<?php
    include __DIR__ . '/includes/includes.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    getNavbar('Home');
    $testEvent = new Event('test_title', getTime(), 'test_location', 'test_description');
    echo($testEvent->id);
    ?>
</body>
</html>