<?php
    session_start();
    $character = $_SESSION['character'] ?? null;
    if($character !== null) {
        $message = $character;
    } else {
        $message = 'No character name saved.';
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Character</title>
</head>
<body>
    <h1>Your Character</h1>
    <p><?php echo $message; ?></p>
</body>
</html>