<?php
    include __DIR__ . '/includes/includes.php';
    $events = getAllEvents($db)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <?php getNavbar('Home'); ?>
    <table>
        <th>
            <td>Title</td>
            <td>Date</td>
            <td>Location</td>
            <td>Description</td>
        </th>
        <?php foreach($events as $event) { ?>
            <tr>
                <td><?php printSafe($event['title']) ?></td>
                <td><?php printSafe($event['event_date']) ?></td>
                <td><?php printSafe($event['location']) ?></td>
                <td><?php printSafe($event['description']) ?></td>
            </tr>
        <?php } ?>
    </table>

</body>
</html>