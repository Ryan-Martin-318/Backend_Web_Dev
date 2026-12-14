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
                        <th scope="col">View Event</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($events as $event) { ?>
                        <tr>
                            <td><?php printSafe($event['title']) ?></td>
                            <td><?php printSafe($event['event_date']) ?></td>
                            <td><?php printSafe($event['location']) ?></td>
                            <td>
                                <form class="inline" action="view_event.php" method="post">
                                    <input type="hidden" name="id" value="<?= (int) $event['id'] ?>">
                                    <button type="submit" class="btn btn-primary">View</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php bootstrapScripts() ?>
</body>
</html>