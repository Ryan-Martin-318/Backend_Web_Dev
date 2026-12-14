<?php
    include __DIR__ . '/includes/includes.php';
    if (!checkLogin()) {
        header('Location: login.php');
        exit;
    }
    $pageTitle = '';
    $title = '';
    $event_date = '';
    $location = '';
    $description = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = filter_input(INPUT_POST, 'song_id', FILTER_VALIDATE_INT);
    } elseif (isset($_GET['id'])) {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Event</title>
    <?php bootstrapLink() ?>
</head>
<body>
    <?php getNavbar('Create Event') ?>
    <div>
        <h1>Event</h1>
        <form>
            <label style="margin-top: 5%;" class="form-label" for="_">_</label>
            <input value="<?php  ?>" class="form-control" type="text" name="_" id="_">
            <?php if(!empty($errors['_'])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php printSafe($errors['_']) ?>
                </div>
            <?php } ?>
            
            <label style="margin-top: 5%;" class="form-label" for="_">_</label>
            <input value="<?php  ?>" class="form-control" type="text" name="_" id="_">
            <?php if(!empty($errors['_'])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php printSafe($errors['_']) ?>
                </div>
            <?php } ?>
            
            <label style="margin-top: 5%;" class="form-label" for="_">_</label>
            <input value="<?php  ?>" class="form-control" type="text" name="_" id="_">
            <?php if(!empty($errors['_'])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php printSafe($errors['_']) ?>
                </div>
            <?php } ?>
            
            <label style="margin-top: 5%;" class="form-label" for="_">_</label>
            <input value="<?php  ?>" class="form-control" type="text" name="_" id="_">
            <?php if(!empty($errors['_'])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php printSafe($errors['_']) ?>
                </div>
            <?php } ?>
        </form>
    </div>
    <?php bootstrapScripts() ?>
</body>
</html>