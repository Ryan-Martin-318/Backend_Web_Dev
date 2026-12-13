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
    <?php bootstrapLink() ?>
</head>
<body>
    <?php getNavbar('Home'); ?>
    <div style="margin: 5%;">
        <h1 style="text-align: center;">Event Planner Website</h1>
        <div style="text-align: center;">
            <a class="btn btn-primary" href="register.php" role="button">Register for an Event now!!!</a>
        </div>
        <!--==================== Event Table ====================-->
        <h2 style="margin-top: 5%;">Events</h2>
        <div class="border rounded-3 overflow-auto">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th scope="col">Title</th>
                        <th scope="col">Date</th>
                        <th scope="col">Location</th>
                        <th scope="col">Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($events as $event) { ?>
                        <tr>
                            <td><?php printSafe($event['title']) ?></td>
                            <td><?php printSafe($event['event_date']) ?></td>
                            <td><?php printSafe($event['location']) ?></td>
                            <td><?php printSafe($event['description']) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <!--==================== Registration Table ====================-->
        <h2 style="margin-top: 5%;">Registrations</h2>
        <div class="border rounded-3 overflow-auto">
            <table class="table table-striped mb-0">
                <thead>
                    <th scope="col">Event</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Registration Date</th>
                </thead>
                <tbody>
                    <?php foreach($registers as $registration) { ?>
                        <tr>
                            <td><?php printSafe(getEventName($db, $registration['event_id'])) ?></td>
                            <td><?php printSafe($registration['name']) ?></td>
                            <td><?php printSafe($registration['email']) ?></td>
                            <td><?php printSafe($registration['registered_at']) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php bootstrapScripts() ?>
</body>
</html>