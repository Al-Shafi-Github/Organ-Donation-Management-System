<?php
require_once __DIR__ . '/app.php';
$user = require_user();
?>


<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Organ Donation System</title>
  <!-- Icon needed -->
    
</head>

<body>

  <header>
   <a href="#" class="brand">Organ Donation</a>
                                          
      <div class="navigation-items">
        <a href="#">Home</a>
        <a href="#">Our Vision</a>
        <a href="available_to_donate.php">Donate Organ</a>
        <?php if ((int) $user['is_admin']): ?>
        <a href="dashboard.php">Dashboard</a>
        <?php endif; ?>
        <a href="FAQ.php">FAQ's</a>
        <a href="#">Contact</a>
      </div>
    
  </header>

  <section class="home">
    <div class="content active">
       <h1 style="color: black">Welcome! <br>Feel Free to Donate</h1>
     
       <div class="center">
          <div class="btn-1">
            <form action="logout.php" method="post">
              <?= csrf_field() ?>
              <button type="submit"><span>Log out</span></button>
            </form>
          </div>
       </div>

    </div>
   

  <style>
    .home {
      padding: 2rem 1.5rem;
      background: linear-gradient(#fff5eedd, #fff5ee80), url("images/01.jpg") center / cover;
    }
  /*Login And Sign Up Button Style Start*/
  body {
      background: #FFF5EE;
    }

    .center {
      display: flex;
      align-items: center;
      min-height: 50vh;
      font-size: 1rem;
    }

    .btn-1
    {
      width: 132px;
      height: 100px;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
    }

   
   
    .btn-1 button
     {
      text-decoration: none;
      border: 2px solid #010100;
      padding: 15px;
      color: #000;
      text-transform: uppercase;
      letter-spacing: 2px;
      position: relative;
      display: inline-block;
    }

    span {
      position: relative;
      
      z-index: 3;
    }

    /* Button 1 styles */
    .btn-1 button::before {
      content: "";
      position: absolute;
      top: 5px;
      left: -2px;
      width: calc(100% + 6px);
      /*100% plus double the times left values*/
      height: calc(100% - 10px);
      background-color: #ffffff;
      transition: all 0.5s ease-in-out;
      transform: scaleY(1);
    }

    .btn-1 button:hover::before {
      transform: scaleY(0);
    }

    .btn-1 button::after {
      content: "";
      position: absolute;
      left: 5px;
      top: -5px;
      width: calc(100% - 10px);
      /*100% plus double the times left values*/
      height: calc(100% + 10px);
      background-color: #ffffff;
      transition: all 0.5s ease-in-out;
      transform: scaleX(1);
    }

    .btn-1 button:hover::after {
      transform: scaleX(0);
    }

    /*Login And Sign Up Button Style End*/

    </style>
    </section>


<section>

    <section class="container">
      <div class="card">
        <div class="card-image card-1"> </div>  
        
        <div class="card-text card_1">
        
          <h2>Request for Organ</h2>
          <div class="value"><a href="organ_requests.php">Request</a></div>


        </div>
      </div>
       <!-- card 2 starts -->

      <div class="card">
        <div class="card-image card-2"></div>
         <div class="card-text card_2">
          <h2>Donate A Organ</h2>
          <div class="value"><a href="available_to_donate.php">Donate</a></div>
         </div>
        </div>
      </div>

      <!-- card  3 starts-->
      
      <div class="card">
        <div class="card-image card-3"></div>
         <div class="card-text card_3">
          <h2>Donation Record</h2>
          <div class="value"><a href="donation_record.php">Record</a></div>
         </div>
        </div>
      </div>
</section>


<style>

.container {
    display : flex;
    justify-content: center;
    flex-wrap: wrap;
}

.card {
    background: white ;
    height: 460px;
    width: 270px;
    margin: 10px;
    border-radius: 15px;
}

.card-image{
    background-color: aqua;
    height:220px;
    margin-bottom: 15px;
    background-size: cover;
    border-radius: 10px 12px 0 0;
}

.card-text {
  grid-area: text;
  margin: 30px;
  text-align: center;
}

.card-text p {
  color: grey;
  font-size: 10px;
  font-weight: 300;
}

.card-text h2 {
  margin-top: 0px;
  font-size: 28px;
  padding: 10px;
  
}


/*card1*/
.card-1 {
    background-image: url("images/request.jpg");
    background-size: cover;
}
.card-2 {
    background-image: url("images/donation.jpg");
    
}

.card-3 {
  background-image: url("images/02.jpg");
}

.card-text.card3 .date {
  color: rgb(0, 189, 63);
}

.card a{
    background-color: black;
    color: white;
    padding: 15px  20px;
    display: block;
    text-align: center;
    margin : 20px 50px;
    text-decoration: none;
}

.card:hover{
    background-color: rgb(62,62,62);
    color: white;
    cursor: pointer;
    transform: scale(1.03);
    transition: all 0.5 ease ;
}

 
      
    </style>
  </section>

 


</body>

</html>