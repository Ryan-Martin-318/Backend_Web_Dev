<?php
    include __DIR__ . '/includes/includes.php';
    $events = getAllEvents($db);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php getNavbar('Registration') ?>
    <form method="POST">
        <label for="event">Event</label>
        <select name="event" id="event">
            <?php foreach($events as $event) { ?>
                <option value=<?php $event['id']?> > <?php printSafe($event['title']) ?> </option>
            <?php } ?>
        </select>
        <label for="name">Name</label>
        <input type="text" name="name" id="name">
        <label for="email">Email</label>
        <input type="text" name="email" id="email">
    </form>
</body>
</html>