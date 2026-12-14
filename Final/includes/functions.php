<?php
//Misc Funcitons ==============================================================
    function printSafe(string $string) {
        echo htmlspecialchars($string);
    }
    function checkLogin(): bool {
        if (isset($_SESSION['user_id'])) {
            return true;
        } else {
            return false;
        }
    }
    function getTime(bool $formatted) {
        $timeZone = new DateTimeZone("America/Chicago");
        $currentDate = new DateTime("now", $timeZone);
        if ($formatted){
            return formatTime($currentDate);
        } else {
            return $currentDate;
        }
    }
    function formatTime(DateTime $time) {
        return date_format($time, 'Y-m-d H:i:s');
    }

//Login Functions ============================================================
    function getUser(PDO $db, string $username){
        $pass = false;
        $sql = 'SELECT username, password_hash
                FROM admins
                WHERE username = :username';
        $statement = $db->prepare($sql);
        $statement->execute([':username' => $username]);
        return $statement->fetch();
    }
        function checkPassword(PDO $db, string $username, string $password): bool {
        $pass = false;
        $sql = 'SELECT password_hash
                FROM admins
                WHERE username = :username';
        $statement = $db->prepare($sql);
        $statement->execute([':username' => $username]);
        $passwordHash = $statement->fetch();
        if (password_verify($password, $passwordHash['password_hash'])){
            $pass = true;
        }
        return $pass;
    }

//Event Functions =============================================================
    function getEventName(PDO $db, int $id): string {
        $event = getEvent($db, $id);
        return $event ? $event['title'] : '';
    }
    function getEvent(PDO $db, int $id): array {
        $sql = 'SELECT title, event_date, location, description
                FROM events
                WHERE id = :id';
        $statement = $db->prepare($sql);
        $statement->execute([
            ':id' => $id
        ]);
        $x =$statement->fetch();
        if($x !== false){
            return $x;
        } else {
            return [];
        }
    }
    function getAllEvents(PDO $db): array {
        $sql = 'SELECT id, title, event_date, location, description
                FROM events
                ORDER BY event_date ASC';
        $statement = $db->prepare($sql);
        $statement->execute();
        return $statement->fetchAll();
    }
    function addEvent(PDO $db, string $title, DateTime $event_date, string $location, string $description) {
        $sql = 'INSERT INTO events (title, event_date, location, description)
                VALUES (:title, :event_date, :location, :description)';
        $statement = $db->prepare($sql);
        $statement->execute([
            ':title' => $title,
            ':event_date' => formatTime($event_date),
            ':location' => $location,
            ':description' => $description
        ]);
    }
    function updateEvent(PDO $db, int $id, string $title, DateTime $event_date, string $location, string $description) {
        $sql = 'UPDATE events
                SET title = :title, event_date = :event_date, location = :location, description = :description
                WHERE id = :id';
        $statement = $db->prepare($sql);
        $statement->execute([
            ':id'=> $id,
            ':title'=> $title,
            ':event_date'=> formatTime($event_date),
            ':location'=> $location,
            ':description'=> $description
        ]);
    }
    function deleteEvent(PDO $db, int $id) {
        $sql = 'DELETE FROM events WHERE id = :id';
        $statement = $db->prepare($sql);
        $statement->execute([':id' => $id]);
    }

//Registration Funcitons ======================================================
    function getRegistrations(PDO $db, int $id): array {
        $sql = 'SELECT id, event_id, name, email, registered_at 
                FROM registrations
                WHERE id = :id';
        $statement = $db->prepare($sql);
        $statement->execute([':id' => $id]);
        return $statement->fetch();
    }
    function getAllRegistrations(PDO $db): array {
        $sql = 'SELECT id, event_id, name, email, registered_at 
                FROM registrations
                ORDER BY registered_at ASC';
        $statement = $db->prepare($sql);
        $statement->execute();
        return $statement->fetchAll();
    }
    function addRegistration(PDO $db, int $eventID, string $name, string $email, string $date) {
        $sql = 'INSERT INTO registrations (event_id, name, email, registered_at) 
                VALUES (:eventID, :name, :email, :date)';
        $statement = $db->prepare($sql);
        $statement->execute([
            ':eventID'=> $eventID,
            ':name'=> $name,
            ':email'=> $email,
            ':date'=> $date
        ]);
    }
