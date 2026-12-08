<?php
require_once __DIR__ . '/app.php';

$user = require_user();
$requestId = filter_input(INPUT_GET, 'blodr', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$requestId) {
    fail(404, 'No matching request was found.');
}

$requiresQuestions = $user['Gender'] !== 'Male';
$connection = db();
$findRequest = 'SELECT QUANTITY FROM organ_requests
    WHERE REQUEST_ID = ? AND BLOOD_GROUPn = ? AND REGISTRATION_ID <> ? AND QUANTITY > 0';
$requestKeys = [$requestId, $user['BLOOD_GROUPr'], $user['REGISTRATION_ID']];

if (is_post()) {
    verify_csrf();
    $feet = post_int('feet', 1, 9);
    $inches = post_int('inches', 0, 11);
    $height = ($feet * 12 + $inches) * 0.0254;
    $weight = filter_var(post_string('WEIGHT'), FILTER_VALIDATE_FLOAT);
    $day = post_int('Day', 1, 31);
    $month = post_int('month', 1, 12);
    $year = post_int('year', 1900, (int) date('Y'));
    if ($weight === false || $weight <= 0 || $weight > 9999 || !checkdate($month, $day, $year)) {
        fail(422, 'Check the weight and last donation date.');
    }

    $accident = post_option('ACCIDENT_TYPE', ['None', 'Critical', 'Minor']);
    $disease = post_option('DISEASE_TYPE', ['None', 'Chronic', 'Minor']);
    $operation = post_option('OPERATION_TYPE', ['None', 'Major', 'Bloodless']);
    $pregnancy = $requiresQuestions ? post_option('pregnant', ['yes', 'no']) : 'no';
    $menstruation = $requiresQuestions ? post_option('menstruation', ['yes', 'no']) : 'no';
    $monthsSinceDonation = ((int) date('Y') - $year) * 12 + ((int) date('n') - $month);
    if ($pregnancy === 'yes' || $menstruation === 'yes' || $user['AGE'] < 18 || $weight < 50 ||
        $monthsSinceDonation < 5 || $accident === 'Critical' || $disease === 'Chronic' || $operation === 'Major') {
        fail(422, 'The responses do not meet the prototype’s donation rules.');
    }

    $donor = [
        $user['REGISTRATION_ID'], $weight, $weight / ($height * $height),
        $operation, post_text('OPERATION_DESC', 255, false),
        $disease, post_text('DISEASE_DESC', 255, false),
        $accident, post_text('ACCIDENT_DESC', 255, false),
    ];
    $connection->begin_transaction();
    try {
        $request = $connection->execute_query($findRequest . ' FOR UPDATE', $requestKeys)->fetch_assoc();
        if ($request === null) {
            $connection->rollback();
            fail(404, 'This request is no longer available.');
        }

        $connection->execute_query(
            'INSERT INTO donor (REGISTRATION_ID, WEIGHT, BMI, OPERATION_TYPE, OPERATION_DESC, DISEASE_TYPE, DISEASE_DESC, ACCIDENT_TYPE, ACCIDENT_DESC)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            $donor
        );
        if ((int) $request['QUANTITY'] === 1) {
            $connection->execute_query('DELETE FROM organ_requests WHERE REQUEST_ID = ?', [$requestId]);
        } else {
            $connection->execute_query('UPDATE organ_requests SET QUANTITY = QUANTITY - 1 WHERE REQUEST_ID = ?', [$requestId]);
        }
        $connection->commit();
    } catch (Throwable $exception) {
        $connection->rollback();
        throw $exception;
    }

    redirect('available_to_donate.php?applied');
}

if ($connection->execute_query($findRequest, $requestKeys)->num_rows === 0) {
    fail(404, 'No matching request was found.');
}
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
    <title>Donor Registration</title>
    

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
                        <h3 class="text-start" style="font-size:30px;font-family: 'Poppins', sans-serif; font-weight:700; color:#212529;"> BE A DONOR</h3>
                    </div>
                </div>
            </div>
        </div>
        <!-- Banner -->

        <section class="container-fluid">
            <section class="row py-4 mb-4 bg-light justify-content-center">
                <section class="col-12 col-sm-6">
                <p>Use fictional information in this demonstration form.</p>
                    <form method="post">
                        <?= csrf_field() ?>

                       <div class="mb-4 ">
                            <label for="exampleInputEmail1" class="form-label">Height</label>
                            <input type="text" class="form-control" placeholder="Feet eg(01)" name="feet" required>
                            <input type="text" class="form-control" placeholder="inches eg(01)" name="inches" required>
                        </div>

                        <div class="mb-4">
                            <label for="exampleInputEmail1" class="form-label">Weight</label>
                            <input type="text" class="form-control" placeholder="weight(kg's) eg(01)" name="WEIGHT" required>
                        </div>
                        <?php if ($requiresQuestions): ?>
                        <div class="mb-4">
                            <label for="exampleInputEmail1" class="form-label">Are you Pregnant?</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="pregnant" id="pregnant-1" value="yes" required>
                                <label class="form-check-label" for="pregnant-1">
                                    Yes
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="pregnant" id="pregnant-2" value="no" required>
                                <label class="form-check-label" for="pregnant-2">
                                    No
                                </label>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="exampleInputEmail1" class="form-label">Are you in Menstruation?</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="menstruation" id="menstruation-1" value="yes" required>
                                <label class="form-check-label" for="menstruation-1">
                                    Yes
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="menstruation" id="menstruation-2" value="no" required>
                                <label class="form-check-label" for="menstruation-2">
                                    No
                                </label>
                            </div>
                        </div>
                        <?php endif; ?>
                        <div class="mb-4">
                            <label for="exampleInputEmail1" class="form-label">Last Donation</label>
                            <input type="text" class="form-control mb-1" placeholder="Day eg(01)" name="Day" required>
                            <input type="text" class="form-control mb-1" placeholder="Month eg(01)" name="month" required>
                            <input type="text" class="form-control mb-1" placeholder="year eg(2021)" name="year" required>
                        </div>
                        <div class="mb-4">
                            <label for="exampleInputEmail1" class="form-label" >Any Recent Accident?</label>
                            <div class="form-check" >
                                <input class="form-check-input" type="radio" name="ACCIDENT_TYPE" id="ACCIDENT_TYPE-1" value="None" required>
                                <label class="form-check-label" for="ACCIDENT_TYPE-1">
                                    None
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="ACCIDENT_TYPE" id="ACCIDENT_TYPE-2" value="Critical" required>
                                <label class="form-check-label" for="ACCIDENT_TYPE-2">
                                Critical
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="ACCIDENT_TYPE" id="ACCIDENT_TYPE-3" value="Minor" required>
                                <label class="form-check-label" for="ACCIDENT_TYPE-3">
                                    Minor
                                </label>
                            </div>
                            <input type="text" class="form-control mb-1" placeholder="What kind of accident?(if yes) (optional)" name="ACCIDENT_DESC">
                        </div>

                        <div class="mb-4">
                            <label for="exampleInputEmail1" class="form-label">Any Disease?</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="DISEASE_TYPE" id="DISEASE_TYPE-1" value="None" required>
                                <label class="form-check-label" for="DISEASE_TYPE-1">
                                    None
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="DISEASE_TYPE" id="DISEASE_TYPE-2" value="Chronic" required>
                                <label class="form-check-label" for="DISEASE_TYPE-2">
                                  Chronic
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="DISEASE_TYPE" id="DISEASE_TYPE-3" value="Minor" required>
                                <label class="form-check-label" for="DISEASE_TYPE-3">
                                    Minor
                                </label>
                            </div>
                            <input type="text" class="form-control mb-1" placeholder="What kind of Disease?(if yes) (optional)" name="DISEASE_DESC">
                        </div>
                        <div class="mb-4">
                            <label for="exampleInputEmail1" class="form-label">Any Recent Operation?</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="OPERATION_TYPE" id="OPERATION_TYPE-1" value="None" required>
                                <label class="form-check-label" for="OPERATION_TYPE-1">
                                    None
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="OPERATION_TYPE" id="OPERATION_TYPE-2" value="Major" required>
                                <label class="form-check-label" for="OPERATION_TYPE-2">
                                    Major
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="OPERATION_TYPE" id="OPERATION_TYPE-3" value="Bloodless" required>
                                <label class="form-check-label" for="OPERATION_TYPE-3">
                                Bloodless
                                </label>
                            </div>
                            <input type="text" class="form-control mb-1" placeholder="What kind of Operation?(if yes) (optional)" name="OPERATION_DESC">
                        </div>
                        <button class="w-100 btn btn-lg btn-warning" type="submit" name="submit">Submit</button>
                    </form>
                </section>
            </section>

    </div>
</body>

</html>

<style>
    .header{
        background-color: #fcc358;
    }
    .btnc{
        background: #fcc358
    }
    .btnc:hover{
    background: #ffbb00;
    </style>

    