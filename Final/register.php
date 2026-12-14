<?php
    include __DIR__ . '/includes/includes.php';
    $events = getAllEvents($db);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $eventID = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_SPECIAL_CHARS);
        $errors = [];
        $regularExpression = '/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/';

        if($name === '' || empty($name)) {
            $errors['name'] = 'Name is empty!';
        }
        if($email === '' || empty($email)){
            $errors['email'] = 'Email is empty!';
        } elseif (!preg_match($regularExpression, $email)) {
            $errors['email'] = 'Email is formmated improperly!';
        }

        if(empty($errors)) {
            addRegistration($db, $eventID, $name, $email, getTime(true));
            header('Location: index.php');
            exit;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <?php bootstrapLink() ?>
</head>
<body>
    <?php getNavbar('Registration') ?>
    <div style="margin: 5%;">
        <h1 style="text-align: center;">Event Registration</h1>
        <form method="POST">
            <label style="margin-top: 5%;" class="form-label" for="event">Event</label>
            <select class="form-control" name="event" id="event">
                <?php foreach ($events as $event) { ?>
                    <option value="<?php printSafe($event['id']) ?>"><?php printSafe($event['title']) ?></option>
                <?php } ?>
            </select>

            <label style="margin-top: 5%;" class="form-label" for="name">Name</label>
            <input class="form-control" type="text" name="name" id="name">
            <?php if(!empty($errors['name'])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php printSafe($errors['name']) ?>
                </div>
            <?php } ?>

            <label style="margin-top: 5%;" class="form-label" for="email">Email</label>
            <input class="form-control" type="text" name="email" id="email">
            <?php if(!empty($errors['email'])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php printSafe($errors['email']) ?>
                </div>
            <?php } ?>

            <div style="text-align: center;">
                <button type="submit" style="margin-top: 5%;" class="btn btn-primary mb-3">Register Event</button>
            </div>
        </form>
    </div>
    <?php bootstrapScripts() ?>
</body>
</html>