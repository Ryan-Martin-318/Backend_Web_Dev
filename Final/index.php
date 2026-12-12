<?php
    include __DIR__ . '/includes/includes.php';
    $events = getAllEvents($db);
    $registers = getAllRegistrations($db);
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
    <table>
        <th>
            <td>Event</td>
            <td>Name</td>
            <td>Email</td>
            <td>Registration Date</td>
        </th>
        <?php foreach($registers as $registration) { ?>
            <tr>
                <td><?php printSafe(getEventName($db, $registration['event_id'])) ?></td>
                <td><?php printSafe($registration['name']) ?></td>
                <td><?php printSafe($registration['email']) ?></td>
                <td><?php printSafe($registration['registered_at']) ?></td>
            </tr>
        <?php } ?>
    </table>

</body>
</html>