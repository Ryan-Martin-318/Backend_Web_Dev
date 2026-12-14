<?php
    include __DIR__ . '/includes/includes.php';
    if (!checkLogin()) {
        header('Location: login.php');
        exit;
    }
    $events = getAllEvents($db);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id !== false || $id !== null || $id > 0) {
            deleteEvent($db, $id);
            header('Location: admin.php');
            exit;
        }
    }
    $registrations = getAllRegistrations($db)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration</title>
    <?php bootstraplink() ?>
</head>
<body>
    <?php getNavbar('Administration') ?>
    <div style="margin: 5%;">
        <!--==================== Event Table ====================-->
        <h2>Events</h2>
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th scope="col">Title</th>
                    <th scope="col">Date</th>
                    <th scope="col">Edit Event</th>
                    <th scope="col">Delete Event</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($events as $event) { ?>
                    <tr>
                        <td><?php printSafe($event['title']) ?></td>
                        <td><?php printSafe($event['event_date']) ?></td>
                        <td><a class="btn btn-primary" href="event.php?id=<?= (int) $event['id'] ?>" role="button">Edit</a></td>
                        <td>
                            <form class="inline" action="admin.php" method="post">
                                <input type="hidden" name="id" value="<?= (int) $event['id'] ?>">
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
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
                    <?php foreach($registrations as $registration) { ?>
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