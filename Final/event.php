<?php
    include __DIR__ . '/includes/includes.php';
    if (!checkLogin()) {
        header('Location: login.php');
        exit;
    }
    $id = 0;
    $pageTitle = '';
    $title = '';
    $event_date = '';
    $location = '';
    $description = '';
    $errors = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    } if (isset($_GET['id'])) {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    }
    if ($id > 0) {
        $event = getEvent($db, $id);
        if (!empty($event)){
            $pageTitle = 'Modify';
            $title = $event['title'];
            $event_date = $event['event_date'];
            $location = $event['location'];
            $description = $event['description'];
        }
    } else {
        $pageTitle = 'Create';
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_SPECIAL_CHARS);
        $event_date = filter_input(INPUT_POST, 'event_date', FILTER_SANITIZE_SPECIAL_CHARS);
        $location = filter_input(INPUT_POST, 'location', FILTER_SANITIZE_SPECIAL_CHARS);
        $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS);

        if($title === '') {
            $errors['title'] = 'Title is empty!';
        }

        if($event_date === '') {
            $errors['event_date'] = 'Event date is empty!';
        } else {
            $event_date = DateTime::createFromFormat('Y-m-d\TH:i', $event_date);
            if($event_date === false) {
                $errors['event_date'] = 'Invalid event date detected!';
            } else {
                $event_date->format('Y-m-d H:i:s');
            }
        }

        if($location === '') {
            $errors['location'] = 'Location is empty!';
        }

        if($description === '') {
            $errors['description'] = 'Description is empty!';
        }

        if (empty($errors)) {
            if ($id > 0) {
                updateEvent($db, $id, $title, $event_date, $location, $description);
                header('Location: index.php');
            } else {
                addEvent($db, $title, $event_date, $location, $description);
                header('Location: admin.php');
            }
            exit;
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php printSafe($pageTitle) ?> Event</title>
    <?php bootstrapLink() ?>
</head>
<body>
    <?php getNavbar($pageTitle . ' Event') ?>
    <div style="margin: 5%">
        <h1><?php printSafe($pageTitle) ?> Event</h1>
        <!-- <p><?php printSafe($id) ?></p> -->
        <form method="POST">
            <input type="hidden" name="id" value="<?php printSafe($id) ?>">

            <label style="margin-top: 5%;" class="form-label" for="title">Event Title</label>
            <input value="<?php printSafe($title) ?>" class="form-control" type="text" name="title" id="title">
            <?php if(!empty($errors['title'])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php printSafe($errors['title']) ?>
                </div>
            <?php } ?>
            
            <label style="margin-top: 5%;" class="form-label" for="event_date">Time of Event</label>
            <input value="<?php printSafe($event_date) ?>" class="form-control" type="datetime-local" name="event_date" id="event_date">
            <?php if(!empty($errors['event_date'])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php printSafe($errors['event_date']) ?>
                </div>
            <?php } ?>
            
            <label style="margin-top: 5%;" class="form-label" for="location">Event Location</label>
            <input value="<?php printSafe($location) ?>" class="form-control" type="text" name="location" id="location">
            <?php if(!empty($errors['location'])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php printSafe($errors['location']) ?>
                </div>
            <?php } ?>
            
            <label style="margin-top: 5%;" class="form-label" for="description">Event Description</label>
            <input value="<?php printSafe($description) ?>" class="form-control" type="text" name="description" id="description">
            <?php if(!empty($errors['description'])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php printSafe($errors['description']) ?>
                </div>
            <?php } ?>

            <?php
                if($pageTitle === 'Modify') {
                    $pageTitle = 'Push Changes';
                } else {
                    $pageTitle = 'Create Event';
                }
            ?>
            <div style="text-align: center;">
                <button type="submit" style="margin-top: 5%;" class="btn btn-primary mb-3"><?php printSafe($pageTitle) ?></button>
            </div>
        </form>
    </div>
    <?php bootstrapScripts() ?>
</body>
</html>