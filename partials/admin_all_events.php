<!-- PAGE THAT SHOWS ALL UPCOMING EVENTS -->

<?php
    $rows = get_upcoming_events();
    // print_r($rows);
?>
<h1>ALL EVENTS</h1>
<table class="table">
  <thead>
    <tr>
      <th scope="col"></th>
      <th scope="col">TITLE</th>
      <th scope="col">DATE</th>
      <th scope="col">LOCATION</th>
      <th scope="col">DESCRIPTION</th>
      <th></th>
      <th></th>
    </tr>
  </thead>
  <tbody>
    <?php if (count($rows) > 0): ?>
        <?php foreach($rows as $row): ?>
            <tr>
                <td></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['event_date']) ?></td>
                <td><?= htmlspecialchars($row['location']) ?></td>
                <td><?= htmlspecialchars($row['description']) ?></td>
                <td>
                  <form method = "POST">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="action" value="edit">
                    <button class="btn btn-info" href="?view=create">Edit</button>
                  </form>
                </td>
                <td>
                  <form method = "POST" onsubmit="return confirm('Delete this record?');">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="action" value="delete">
                    <button class="btn btn-danger">Delete</button>
                  </form>
                </td>
            </tr>
        <?php endforeach ?>
    <?php endif ?>
  </tbody>
</table>