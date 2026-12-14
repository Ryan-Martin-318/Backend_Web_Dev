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
    </div>
    <?php bootstrapScripts() ?>
</body>
</html>