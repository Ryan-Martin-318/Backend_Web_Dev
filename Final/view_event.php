<?php
    include __DIR__ . '/includes/includes.php';

    $id = 0;
    $title = '';
    $event_date = '';
    $location = '';
    $description = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    } elseif (isset($_GET['id'])) {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    }
    if ($id > 0) {
        $event = getEvent($db, $id);
        if (!empty($event)){
            $title = $event['title'];
            $event_date = $event['event_date'];
            $location = $event['location'];
            $description = $event['description'];
        }
    } else {
        header('Location: index.php');
        exit;
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Event</title>
    <?php bootstrapLink() ?>
</head>
<body>
    <?php getNavbar('View Event') ?>
    <div style="margin: 5%;">
        <div class="card" style="width: 18rem;">
            <div class="card-body">
                <h5 class="card-title"><?php printSafe($title) ?></h5>
                <h6 class="card-subtitle mb-2 text-body-secondary"><?php printSafe($event_date) ?></h6>
                <p class="card-text"><?php printSafe($description) ?></p>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">Location: <?php printSafe($location) ?> </li>
            </ul>
        </div>
    </div>
    <?php bootstrapScripts() ?>
</body>
</html>