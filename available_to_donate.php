<?php
require_once __DIR__ . '/app.php';
$user = require_user();

$requests = db()->execute_query(
    'SELECT REQUEST_ID, ORGAN_TYPE, BLOOD_GROUPn, QUANTITY, REQUEST_TYPE, REQUEST_TIME
     FROM organ_requests WHERE BLOOD_GROUPn = ? AND REGISTRATION_ID <> ? AND QUANTITY > 0
     ORDER BY REQUEST_TIME DESC',
    [$user['BLOOD_GROUPr'], $user['REGISTRATION_ID']]
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <title>Available to Donate</title>
    <!-- ICON -->

</head>

<body>
    <div style="font-family: 'Poppins', sans-serif; font-weight:400">
        <header class="sticky-top">
            <nav class="navbar navbar-expand-sm  justify-content-between" style="background-color: #212529;">
                <a href="logged_in.php" class="navbar-brand" style="font-weight:700; color:White;">
                   Home
                </a>
                <a  class="navbar-brand" style="font-weight:700;color:White;">
                   ORGAN DONATION
                </a>
                <form action="logout.php" method="post" class="m-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-warning">Log out</button>
                </form>

            </nav>
        </header>

        <div class="header py-4">
            <div class="container">
                <div class="row text-center">
                    <div class="col-12 col-sm-6 col-lg-5 col-xl-4 m-auto">
                        <h3 class="text-start" style="font-size:30px;font-family: 'Poppins', sans-serif; font-weight:700; color:#212529;"> Requests For Organ</h3>
                    </div>
                </div>
            </div>
        </div>
        <!-- Banner -->

        <main class="container-fluid py-3">
            <?php if (isset($_GET['applied'])): ?>
                <p class="alert alert-success" role="status">Donation application submitted.</p>
            <?php endif; ?>
            <?php if ($requests->num_rows === 0): ?>
                <p>No open requests match your blood group.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">Organ type</th>
                                <th scope="col">Blood group</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Request type</th>
                                <th scope="col">Request time</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($requests as $request): ?>
                                <tr>
                                    <td><?= escape($request['ORGAN_TYPE']) ?></td>
                                    <td><?= escape($request['BLOOD_GROUPn']) ?></td>
                                    <td><?= escape($request['QUANTITY']) ?></td>
                                    <td><?= escape($request['REQUEST_TYPE']) ?></td>
                                    <td><?= escape($request['REQUEST_TIME']) ?></td>
                                    <td><a class="btn btn-primary" href="organ_don_req_F.php?blodr=<?= escape($request['REQUEST_ID']) ?>">Donate</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>

    </div>
</body>

</html>


<style>
    .header{
        background-color: #fcc358;
    }
    </style>