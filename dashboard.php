<?php
require_once __DIR__ . '/app.php';

require_user(true);
$connection = db();
$counts = $connection->query(
    'SELECT (SELECT COUNT(*) FROM registration WHERE is_admin = FALSE) AS users,
            (SELECT COUNT(*) FROM organ_requests) AS requests,
            (SELECT COUNT(DISTINCT REGISTRATION_ID) FROM donor) AS donors,
            (SELECT COUNT(DISTINCT REGISTRATION_ID) FROM donation_record) AS records'
)->fetch_assoc();

$tables = [
    [
        'title' => 'Users',
        'columns' => ['ID', 'First name', 'Last name', 'Age', 'Email', 'Blood group', 'Gender', 'Phone', 'Address', 'Postal code'],
        'query' => 'SELECT REGISTRATION_ID, FIRST_NAME, LAST_NAME, AGE, EMAIL, BLOOD_GROUPr, Gender, phoneR, ADD_RESSr, ZIP_CODE
                    FROM registration WHERE is_admin = FALSE ORDER BY REGISTRATION_ID',
        'deletable' => true,
    ],
    [
        'title' => 'Requests',
        'columns' => ['ID', 'Name', 'Phone', 'Address', 'Blood group', 'Request type', 'Quantity', 'Request time'],
        'query' => "SELECT o.REQUEST_ID, CONCAT_WS(' ', r.FIRST_NAME, r.LAST_NAME), o.phoneN, o.ADD_RESSn,
                           o.BLOOD_GROUPn, o.REQUEST_TYPE, o.QUANTITY, o.REQUEST_TIME
                    FROM organ_requests o LEFT JOIN registration r USING (REGISTRATION_ID)
                    ORDER BY o.REQUEST_TIME DESC",
        'deletable' => false,
    ],
    [
        'title' => 'Donors',
        'columns' => ['ID', 'Name', 'Applications', 'Phone', 'Email'],
        'query' => "SELECT d.REGISTRATION_ID, CONCAT_WS(' ', r.FIRST_NAME, r.LAST_NAME), d.total, r.phoneR, r.EMAIL
                    FROM (SELECT REGISTRATION_ID, COUNT(*) AS total FROM donor GROUP BY REGISTRATION_ID) d
                    LEFT JOIN registration r USING (REGISTRATION_ID) ORDER BY d.REGISTRATION_ID",
        'deletable' => false,
    ],
    [
        'title' => 'Donation records',
        'columns' => ['ID', 'Name', 'Blood group', 'Quantity', 'Last donated'],
        'query' => "SELECT d.REGISTRATION_ID, CONCAT_WS(' ', r.FIRST_NAME, r.LAST_NAME), d.BLOOD_GROUPd, d.QUANTITYd, d.last_donated
                    FROM donation_record d LEFT JOIN registration r USING (REGISTRATION_ID)
                    ORDER BY d.last_donated DESC",
        'deletable' => false,
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <title>Dashboard</title>
</head>
<body>
    <header class="sticky-top navbar bg-dark px-3">
        <a href="logged_in.php" class="navbar-brand text-white">Home</a>
        <h1 class="h4 text-white m-0">Dashboard</h1>
        <form action="logout.php" method="post" class="m-0">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-warning">Log out</button>
        </form>
    </header>

    <main class="container-fluid py-3">
        <div class="row g-3 mb-4">
            <?php foreach (['users' => 'Users', 'requests' => 'Open requests', 'donors' => 'Donors', 'records' => 'Users with donation records'] as $key => $label): ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="card bg-warning-subtle">
                        <div class="card-body">
                            <h2 class="h6"><?= escape($label) ?></h2>
                            <p class="fs-2 fw-bold mb-0"><?= escape($counts[$key]) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php foreach ($tables as $table): ?>
            <section class="mb-4">
                <h2 class="h4"><?= escape($table['title']) ?></h2>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <?php foreach ($table['columns'] as $column): ?>
                                    <th scope="col"><?= escape($column) ?></th>
                                <?php endforeach; ?>
                                <?php if ($table['deletable']): ?>
                                    <th scope="col">Action</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $rows = $connection->query($table['query']); ?>
                            <?php while ($row = $rows->fetch_row()): ?>
                                <tr>
                                    <?php foreach ($row as $value): ?>
                                        <td><?= escape($value) ?></td>
                                    <?php endforeach; ?>
                                    <?php if ($table['deletable']): ?>
                                        <td>
                                            <form action="delete.php" method="post" class="m-0">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="REGISTRATION_ID" value="<?= escape($row[0]) ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endforeach; ?>
    </main>
</body>
</html>
