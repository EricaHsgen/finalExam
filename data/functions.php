<?php
require __DIR__ . DIRECTORY_SEPARATOR . "db.php";

    function get_upcoming_events(){
        $pdo = get_pdo();
        $stmt = $pdo -> prepare("
            SELECT * FROM events WHERE event_date >= NOW();
        ");
        // the NOW() function in SQL retrieves the current date and time so that all retrieved records will be occurring that day or later
        $stmt -> execute();
        return $stmt -> fetchAll();
    }

    function get_event_by_id($id){
        $pdo = get_pdo();
        $stmt = $pdo -> prepare("
            SELECT * FROM events WHERE id = :id;
        ");
        // the NOW() function in SQL retrieves the current date and time so that all retrieved records will be occurring that day or later
        $stmt -> execute([":id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
    
    function create_new_registration($name, $email, $event_id){
        $pdo = get_pdo();
        $stmt = $pdo -> prepare("
            INSERT INTO registrations (name, email, event_id) 
            VALUES (:name, :email, :e_id);
        ");

        $stmt -> execute([
            ":name" => $name,
            ":email" => $email,
            ":e_id" => $event_id
        ]);
    }

    function find_user_by_username(string $username): ?array
    {
        $pdo = get_pdo();
        $stmt = $pdo -> prepare("SELECT * FROM admins WHERE username = :u");

        $stmt -> execute([':u' => $username]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    function get_all_registrations(){
        $pdo = get_pdo();
        $stmt = $pdo -> prepare("
            SELECT * FROM registrations 
            JOIN events ON events.id = registrations.event_id
            GROUP BY event_id
        ");
        $stmt -> execute();
        return $stmt -> fetchAll();
    }

    function delete_event($id){
        $pdo = get_pdo();
        $stmt = $pdo -> prepare("
            DELETE FROM events WHERE id = :id
        ");
        
        $stmt -> execute([
            ':id' => $id
        ]);
        return $stmt -> fetchAll();
    }

    function create_event($title, $location, $desc, $date){
        $pdo = get_pdo();
        $stmt = $pdo -> prepare("
            INSERT INTO events (title, location, description, event_date) 
            VALUES (:title, :location, :description, :date);
        ");

        $stmt -> execute([
            ":title" => $title,
            ":location" => $location,
            ":description" => $desc,
            ":date" => $date
        ]);
    }

    function update_event($title, $location, $desc, $date, $id){
        $pdo = get_pdo();
        $stmt = $pdo -> prepare("
            UPDATE events SET
            title = :title,
            location = :l,
            description = :ds,
            event_date = :ed
            WHERE id = :id
        ");

        $stmt -> execute([
            ":title" => $title,
            ":l" => $location,
            ":ds" => $desc,
            ":ed" => $date,
            ':id' => $id
        ]);
    }
?>
