<?php

    // determines if the action is edit or create and adjusts the form appropriately

    $is_edit   = isset($record) && isset($record['id']);
    // print_r($record);
    $action    = $is_edit ? 'update' : 'create';
    // get information from database to easily fill in fields on update
    $title     = $is_edit ? htmlspecialchars($record['title'])  : '';
    $description    = $is_edit ? htmlspecialchars($record['description']) : '';
    $location     = $is_edit ? htmlspecialchars($record['location'])  : '';
    $date = $is_edit ? strtotime(htmlspecialchars($record['event_date'])) : time();
?>

<h1><?= $is_edit ? "Edit Event" : "Add Event" ?></h1>

<form method="POST">
    <div class="mb-3">
        <label for="title" class="form-label">Event Title</label>
        <input type="text" class="form-control" id="title" name="title" value="<?= $title ?>">
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <input type="text" class="form-control" id="description" name="description" value="<?= $description ?>">
    </div>
    <div class="mb-3">
        <label for="location" class="form-label">Location</label>
        <input type="text" class="form-control" id="location" name="location" value="<?= $location ?>">
    </div>
    <div class="mb-3">
        <label for="date" class="form-label">Date</label>
        <input type="datetime-local" class="form-control" id="date" name="event_date" value="<?= $event_date ?>">
    </div>
    <br>

    <input type="hidden" name="action" value="<?= $action ?>">
    <?php if ($is_edit): ?>
        <input type="hidden" name="id" value="<?= (int)$record['id'] ?>">
    <?php endif; ?>

    <button class="btn btn-primary"><?= $is_edit ? 'Update' : 'Create' ?></button>
    <a href="?view=admin_all_events" class="btn btn-outline-secondary">Cancel</a>
</form>