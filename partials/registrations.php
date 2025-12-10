<?php $rows = get_all_registrations(); ?>

<h1>ALL REGISTRATIONS</h1>
<table class="table">
  <thead>
    <tr>
      <th scope="col"></th>
      <th scope="col">NAME</th>
      <th scope="col">EMAIL</th>
      <th scope="col">EVENT TITLE</th>
    </tr>
  </thead>
  <tbody>
    <?php if (count($rows) > 0): ?>
        <?php foreach($rows as $row): ?>
            <tr>
                <td></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
            </tr>
        <?php endforeach ?>
    <?php endif ?>
  </tbody>
</table>