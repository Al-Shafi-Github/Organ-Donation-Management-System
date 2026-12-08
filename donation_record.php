<?php
require_once __DIR__ . '/app.php';
$user = require_user();

if (is_post()) {
    verify_csrf();
    db()->execute_query(
        'INSERT INTO donation_record (REGISTRATION_ID, ORGAN_TYPEd, BLOOD_GROUPd, QUANTITYd, short_note)
         VALUES (?, ?, ?, ?, ?)',
        [
            $user['REGISTRATION_ID'], post_option('ORGAN_TYPEd', RECORD_ORGANS), post_option('BLOOD_GROUPd', BLOOD_GROUPS),
            post_int('QUANTITYd', 1, 7), post_text('short_note', 1000, false),
        ]
    );
    redirect('donation_record.php?added');
}

$records = db()->execute_query(
    'SELECT last_donated, ORGAN_TYPEd, BLOOD_GROUPd, QUANTITYd, short_note FROM donation_record
     WHERE REGISTRATION_ID = ? ORDER BY last_donated DESC',
    [$user['REGISTRATION_ID']]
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
    <title>Organ Donation</title>
    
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

        <div class="head py-4">
            <div class="container">
                <div class="row text-center">
                    <div class="col-12 col-sm-6 col-lg-5 col-xl-4 m-auto">
                        <h3 class="text-start" style="font-size:30px;font-family: 'Poppins', sans-serif; font-weight:700; color:#212529;">Donation Record</h3>
                    </div>
                </div>
            </div>
        </div>
        <!-- Banner -->

        <section class="container-fluid">
            <section class="row py-4 mb-4 bg-light justify-content-center">
                <section class="col-12 col-sm-6">
                    <?php if (isset($_GET['added'])): ?>
                        <div class="alert alert-success" role="status">Donation record added.</div>
                    <?php endif; ?>
                    <form method="post">
                        <?= csrf_field() ?>
                    <div class="mb-4">
                            <label for="exampleInputPassword1" class="form-label">Organ Type</label>
                            <div>
                                <select class="form-select" aria-label="Default select example" name="ORGAN_TYPEd" required>
                                    <option selected disabled>Select Group </option>
                                    <option value="Kidney">Kidney</option>
                                    <option value="Liver">Liver</option>
                                    <option value="Lungs">Lungs</option>
                                    <option value="Pancreas">Pancreas</option>
                                    <option value="Intestines">Intestines</option>
                                    <option value="Eye">Eye</option>
                                    <option value="Heart Valves">Heart Valves</option>
                                </select>
                            </div>

                        </div>
                        <div class="mb-4">
                            <label for="exampleInputPassword1" class="form-label">Blood Group</label>
                            <div>
                                <select class="form-select" aria-label="Default select example" name="BLOOD_GROUPd" required>
                                    <option selected disabled> Select Group </option>
                                    <option value="A+">A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="AB+">AB+</option>
                                    <option value="AB-">AB-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>
                                </select>
                            </div>

                        </div>
                        <div class="mb-4">
                            <label for="exampleInputPassword1" class="form-label">Quantity</label>
                            <div>
                                <select class="form-select" aria-label="Default select example" name="QUANTITYd" required>
                                    <option selected disabled> Select Quantity</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                  
                                </select>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="exampleInputPassword1" class="form-label">Short Note (optional): </label>
                            <div class="form-floating">
                                <textarea class="form-control" placeholder="Anything you want to add..." id="floatingTextarea" name="short_note"></textarea>
                            </div>
                        </div>
                        <button class="w-100 btn btn-lg btn-primary" type="submit" name="submit">Submit</button>
                    </form>
                </section>
            </section>
            <div>
                <h3 class="fw-bolder text-center">My History</h3>
                <table class="table my-3">
                    <thead class="table-dark">
                        <th>Donation Date</th>
                        <th>Organ Type</th>
                        <th>Blood Group</th>
                        <th>Quantity</th>
                        <th>Note</th>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $record): ?>
                            <tr>
                                <td><?= escape($record['last_donated']) ?></td>
                                <td><?= escape($record['ORGAN_TYPEd']) ?></td>
                                <td><?= escape($record['BLOOD_GROUPd']) ?></td>
                                <td><?= escape($record['QUANTITYd']) ?></td>
                                <td><?= escape($record['short_note']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
          </div>
    </div>
</body>

</html>

<style>
    .head{
        background-color: #fcc358;
    }
</style>