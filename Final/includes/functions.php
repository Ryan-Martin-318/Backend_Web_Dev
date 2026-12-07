<?php
    function printSafe(string$string) {
        echo htmlspecialchars($string);
    }
    function checkLogin(): bool {
        if (isset($_SESSION['user_id'])) {
            return true;
        } else {
            return false;
        }
    }
    function getTime(): DateTime {
        $timeZone = new DateTimeZone("America/Chicago");
        // 'Y-m-d h:i:s'
        return new DateTime("now", $timeZone);
    }
    function getEvent(PDO $db, int $id) {

    }
    function addEvent(PDO $db, Event $event) {

    }
    function updateEvent(PDO $db, Event $event) {
        $sql = 'UPDATE events
                SET title = :title, event_date = :date, location = :location, description = :description
                WHERE id = :id';
        $statement = $db->prepare($sql);
        $statement->execute([
            ':id'=> $event->id,
            ':title'=> $event->title,
            ':date'=> $event->date,
            'location'=> $event->location,
            ':description'=> $event->description
        ]);
    }
    function deleteEvent(PDO $db, int $id) {
        $sql = 'DELETE FROM events WHERE id = :id';
        $statement = $db->prepare($sql);
        $statement->execute([':id' => $id]);
    }
    function addRegistration(PDO $db, int $eventID, string $name, string $email) {
        $currentDate = date('Y-m-d H:i:s');
        $sql = 'INSERT INTO registrations (event_id, name, email, registered_at) 
                VALUES (:eventID, :name, :email, :date)';
        $statement = $db->prepare($sql);
        $statement->execute([
            ':eventID'=> $eventID,
            ':name'=> $name,
            ':email'=> $email,
            ':date'=> $currentDate
        ]);
    }