<?php
    require_once __DIR__ . DIRECTORY_SEPARATOR . "data" . DIRECTORY_SEPARATOR . "functions.php";
    session_start();

    $view   = filter_input(INPUT_GET, 'view') ?: 'list';
    $action = filter_input(INPUT_POST, 'action');

    function require_login(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ?view=login');
            exit;
        }
    }

    $public_views = ['login', 'register', 'events'];
    $public_actions = ['login', 'register'];

    if ($action && !in_array($action, $public_actions, true)) {
    require_login();
    }

    if (!$action && !in_array($view, $public_views, true)) {
        require_login();
    }

    switch($action){
        case 'login':
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($username && $password) {
            $user = find_user_by_username($username);
            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = (int)$user['id'];
                $view = 'registrations';
            } else {
                $login_error = "Invalid username or password.";
                $view = 'login';
            }
        } else {
            $login_error = "Enter both fields.";
            $view = 'login';
        }
        break;

        case 'logout':
            $_SESSION = [];
            session_destroy();
            session_start();
            $view = 'login';
            break;

        case 'register':
            $name = trim((string)filter_input(INPUT_POST, 'name'));
            $email = trim((string)filter_input(INPUT_POST, 'email'));
            $e_id = (int)filter_input(INPUT_POST, 'event_sel' ?? 0);
            // echo("$name, $email, $e_id");
            
            if($name && $email && $e_id){
                create_new_registration($name, $email, $e_id);
                $view = 'created';
            } else {
                // echo("faile");
                $view = 'register';
            }
            break;

        case 'delete':
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            // echo($id);
            if($id){
                $deleted = delete_event($id);
                // print_r($deleted);
            }
            $view = "admin_all_events";
            break;

        case 'create':
            $title = trim((string)(filter_input(INPUT_POST, 'title') ?? ''));
            $location = trim((string)(filter_input(INPUT_POST, 'location') ?? ''));
            $description = trim((string)filter_input(INPUT_POST, 'description') ?? "");
            $date = trim((string)filter_input(INPUT_POST, 'event_date') ?? "");

            if($title && $location && $description && $date){
                create_event($title, $location, $description, $date);
                $view = "admin_all_events";
            }
            else{
                $view = 'create';
            }
            break;

        case 'edit':
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if ($id) {
                $record = get_upcoming_events($id);
                $record = $record[0];
                // print_r($record);
            }
            $view = 'create';
            break;

        case 'update':
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            $title = (string)filter_input(INPUT_POST, 'title',  FILTER_UNSAFE_RAW);
            $location = (string)filter_input(INPUT_POST, 'location', FILTER_UNSAFE_RAW);
            $description  = filter_input(INPUT_POST, 'description',   FILTER_UNSAFE_RAW);
            $date = strtotime((string)filter_input(INPUT_POST, 'event_date', FILTER_UNSAFE_RAW));

            if($id && $title && $description && $location && $date){
                update_event($id, $title, $location, $description, $date);
            }
            $view = 'admin_all_events';
            $action = '';
            break;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href=assets/styles.css rel=stylesheet>
    <title>Final Exam</title>
</head>

<body>
    <?php include __DIR__ . '/components/nav.php'; ?>
    <main class="container mt-5">
        <?php
            if ($view === 'login') {
                include __DIR__ . DIRECTORY_SEPARATOR . "partials" . DIRECTORY_SEPARATOR . "admin_login.php";
            }
            elseif($view === 'register'){
                include __DIR__ . DIRECTORY_SEPARATOR . "partials" . DIRECTORY_SEPARATOR . "register_form.php";
            }
            elseif($view === 'events'){
                include __DIR__ . DIRECTORY_SEPARATOR . "partials" . DIRECTORY_SEPARATOR . "upcoming_events.php";    
            }
            elseif($view === 'registrations'){
                include __DIR__ . DIRECTORY_SEPARATOR . "partials" . DIRECTORY_SEPARATOR . "registrations.php";    

            }
            elseif($view === 'create'){
                include __DIR__ . DIRECTORY_SEPARATOR . "partials" . DIRECTORY_SEPARATOR . "create_event.php";    
            }
            elseif($view === "admin_all_events"){
                include __DIR__ . DIRECTORY_SEPARATOR . "partials" . DIRECTORY_SEPARATOR . "admin_all_events.php";    

            }
            else{
                // default page
                include __DIR__ . DIRECTORY_SEPARATOR . "partials" . DIRECTORY_SEPARATOR . "upcoming_events.php";            
            }
        ?>  
    </main>
</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</html>