<?php
    $events = get_upcoming_events();
?>

<h1>REGISTER FOR AN EVENT</h1>
<form method="POST">
    <div class="mb-3">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" class="form-control" id="name" name="name">
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email">
    </div>
    <label for="select" class="form-label">Event to Register For:</label>
    <select class="form-select" aria-label="Default select example" id="event_sel" name="event_sel">
        <?php foreach($events as $e): ?>
            <?php $event_id = $e['id']?>
            <option value="<?= $event_id ?>"><?= $e['title'] ?></option>
        <?php endforeach ?>
        <option selected>Select an Option</option>
    </select>
    <br>

    <input type="hidden" name="action" value="register">

    <button type="submit" class="btn btn-primary">Submit</button> 
</form>

