<?php
session_start();
require __DIR__ . '/serverconfig/checkuserloginsession.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
  header("Location: logout.php");  // Redirect to login page
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lucky Draw Event</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/animation-single.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    /* Page Background */
    body {
      background: #004d86;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
    }

    /* Section Styling */
    #prize_list_page.container {
     background-color: transparent;
      padding: 1rem;
      border-radius: 20px;
    
    }
    ul.winner_ul.gif_section {
        height: 400px;
        overflow: auto;
        /* float: left !important; */
        padding-bottom: 60px;
        /* display: block !important; */
    }
    .footer.mt-4.text-end {
        text-align: center!important;
    }
      #prize_list_page   h2 {
          color: #004d86;
          font-weight: bold;
        }

        /* Card Customization */
        #prize_list_page .card {
          border: none;
          overflow: hidden;
          transition: transform 0.3s ease, box-shadow 0.3s ease;
          border-radius: 15px;
          background: linear-gradient(135deg, #ffffff, #f3f4f6);
        }

        #prize_list_page .card:hover {
            cursor: pointer;
          transform: translateY(-10px);
          box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        #prize_list_page .card img {
          transition: transform 0.3s ease;
          border-top-left-radius: 15px;
          border-top-right-radius: 15px;
        }

        #prize_list_page .card:hover img {
          transform: scale(1.1);
        }

        #prize_list_page .card-title {
          font-size: 18px;
          font-weight: 500;
          color: #fff;
        }

        #prize_list_page .card-text {
          font-size: 0.9rem;
          font-weight: 600;
          color:#fff;
          padding-top:10px;
        }

        /* Custom Button */
        #prize_list_page .btn-custom {
          background-color: #2575fc;
          color: white;
          border-radius: 20px;
          padding: 0.5rem 1.5rem;
          font-weight: bold;
          transition: background-color 0.3s ease, transform 0.3s ease;
        }

        #prize_list_page .btn-custom:hover {
          background-color: #1a5ab8;
          transform: translateY(-2px);
        }



        /* Container Styling */
        #luckydraw_page.container {
          background-color: transparent
          padding: 2rem;
          border-radius: 20px;
        
        }

        #luckydraw_page h2 {
          color: #ffffff;
          font-weight: bold;
        }

        #luckydraw_page p, #luckydraw_page li {
          color: #ffffff;
          font-size: 1rem;
        }

        /* Equal Height Styling */
        #luckydraw_page .equal-height {
          height: 100%;
          display: flex;
          gap: 1rem;
        }

        #luckydraw_page .column {
          flex: 1;
          padding: 1rem;
          border-radius: 15px;
      
          height: 350px;
        }

        #luckydraw_page .column::-webkit-scrollbar {
          width: 5px;
        }

        #luckydraw_page .column::-webkit-scrollbar-thumb {
          background-color: #004d86;
          border-radius: 10px;
        }

        #luckydraw_page .column::-webkit-scrollbar-track {
          background-color: #126fa3;
        }

        /* Custom Button */
        #luckydraw_page .btn-custom {
          background-color:#126fa3;
          color: white;
          border-radius: 20px;
          padding: 0.5rem 1.5rem;
          font-weight: bold;
          transition: background-color 0.3s ease, transform 0.3s ease;
        }

        #luckydraw_page .btn-custom:hover {
          background-color: #1a5ab8;
          transform: translateY(-2px);
        }
        #luckydraw_page .btn-customnext{
        background-color: #fdd836;
        color: #194d26;
        border-radius: 20px;
        padding: 0.5rem 1.5rem;
        font-weight: bold;
        transition: background-color 0.3s ease, transform 0.3s ease;
        }
        #luckydraw_page .btn-customnext:hover {
        background-color: #004d86 !important;
        color: #fff !important;
        }
        .column h4{
            color:#000000;
        }
      #luckydraw_page li {
    background: linear-gradient(to bottom, #08425d, #063f59);
      color: #f4c17c;
        text-align: center;
        border-radius: 16px !important;
        padding: 6px !important;
        margin-top: 10px;
        border-color: #174d25;
    }
        img.card-img-top {
      
        filter: drop-shadow(10px 10px 15px rgba(0, 0, 0, 0.5));
    }
    .card-bodys.text-center {
        margin-top: 5px !important;
    }
    div#luckydraw_page .column img {
        margin: 0 auto;
        display: block;
    }
    button#spin_btn_start {
    background-color: #ca2128 !important;
        color: #ffffff !important;
    }
    .cards img.card-img-top:hover {
        transform: scale(1.2);
        transition: 1s ease;
            cursor: pointer;
    }
      </style>

    <style>
    /* ===== Scrollbar CSS ===== */
      /* Firefox */
      * {
        scrollbar-width: auto;
        scrollbar-color: #126fa3;
      }

      /* Chrome, Edge, and Safari */
      *::-webkit-scrollbar {
        width: 16px;
      }

      *::-webkit-scrollbar-track {
        background: #ffffff;
      }

      *::-webkit-scrollbar-thumb {
        background-color: #126fa3;
        border-radius: 10px;
        border: 3px solid #1780aa;
      }
      
            :root{
                
                --change1:-2500%;
                --change2: -5000%;
                --change3: -7500%;
                --change4: -10000%;
            }
            ul{
                list-style: none;
            }
          .spinning_start li{
                margin: 10px;
                font-weight: 800;
                border: 1px solid blue;
                position: relative;
                /* animation-fill-mode: forwards; */
                /* animation-name: example;
                animation-duration: 1s;  
                animation-fill-mode: forwards; */
            }

            .spinning_animation li{
                animation: example 2s linear infinite;

            }
            @keyframes example {

                    0% {
                        transform: translateY(0);
                    }
                    50% {
                        transform: translateY(var(--change2));
                    }
                    75% {
                        transform: translateY(var(--change3));
                    }
                    100% {
                        transform: translateY(var(--change4));
                    }
            }






          .left_arrow {
        z-index: 99;
        position: absolute;
        top: 391px;
        font-weight: bolder;
        font-size: xx-large !important;
        left: 714px;
    }

            .right_arrow {
        z-index: 99;
        position: absolute;
        top: 391px;
        font-weight: bolder;
        font-size: xx-large !important;
        left: 1182px;
    }
          .spin_btn {
        z-index: 99;
        position: absolute;
        top: 391px;
        left: 68%;
        font-weight: bolder;
        background-color: transparent; /* No background color */
        border: 2px solid #ff2730; /* Yellow border */
        color: yellow; /* Yellow text */
        border-radius: 5px; /* Optional: Rounded corners */
        padding: 10px 20px; /* Optional: Padding for better size */
        cursor: pointer; /* Change cursor to pointer on hover */
        transition: background-color 0.3s ease, color 0.3s ease; /* Smooth hover effect */
    }

    .spin_btn:hover {
        background-color: yellow; /* Solid yellow background on hover */
        color: black; /* Text turns black on hover */
    }

            .winner_ul{
              .winner_ul {
        display: none;
        z-index: 99;
        font-weight: bolder;
        color: white !important;
        /* margin: 10px 10px 10px 8px; */
        /* border: 1px solid blue; */
        padding-left: 0px !important;
        animation: popUp 2s ease-in-out;
    }
                
            h2.con_header.text-center {
                background-image: url("1034335_985ee.gif");
    }
            .con_header{
              animation: popUp 2s ease-in-out;
              
            }
            .winner_ul li{
              /* animation: blinking 2s linear infinite; */
              margin: 10px;
              font-weight: 800;
              border: 1px solid blue;
              position: relative;
              text-transform: capitalize;
            }
            @keyframes popUp {
            0% {
                transform: scale(0.5);
                opacity: 0;
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
          }
            @keyframes blinking {
            0% {
              background-color: #06c3d1;
              border: 3px solid #666;
            }
            100% {
              background-color: #270da6;
              border: 3px solid #666;
            }
          }
          .othercon{
            margin-top: 50px;
          }
          audio::-webkit-media-controls-mute-button {
        display: none !important;
      }

      audio::-webkit-media-controls-volume-slider {
          display: none !important;
      }
      .swal2-container.swal2-center>.swal2-popup{
          top:-150px
      }
    </style>
    
<style>
    .card-disabled {
        position: relative;
        opacity: 1;
        transition: opacity 0.3s ease, transform 0.2s ease;
    }

    .card-disabled.disabled {
        pointer-events: none;
        opacity: 0.5;
        background-color: #f8f9fa;
        filter: grayscale(100%);
    }

    .card-disabled.disabled::after {
        content: "";
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-size: 1rem;
        font-weight: bold;
    }

    .card-disabled:hover:not(.disabled) {
        transform: scale(1.05);
        cursor: not-allowed;
    }
    .card-bodys.text-center {
    margin-top: 30px;
  }
  .card-disabled.disabled {
      pointer-events: none;
      opacity: 0.5;
      background-color: #f8f9fa00;
      filter: grayscale(100%);
  }
  #prize_list_page .card {
    
      background: transparent;
  }

  .cards img.card-img-top {

      width: 200px;
      margin: 0 auto;
      display: block;
  }
  .card.card-disabled.disabled img {
      width: 200px;
      margin: 0 auto;
  }
  img.logoo {
      margin: 0 auto;
      width: 150px;
      background: transparent;
      border-radius: 10px;
  }
  body {
    background-image: url(product_images_new/01-Bajra-Event-Web-Banner-W-1600-x-H-900-px-02.jpg);
      background-repeat:no-repeat;
      background-color:#126fa3;
  }
 
  div#prize_list_page {
      margin-top: 0rem !important;
      margin-bottom: 1rem !important;
  }
  button.btn.btn-danger {
          background:#ca2128;
      border: 1px solid #ca2128;
      
      
      
      color: #ffffff;
      font-weight: bold;
  }

  div#luckydraw_page img.logoo {
      margin: 0 auto;
      display: block;
      margin-bottom: 30px;
  }
  h4#selectedprixeName {
      text-align: right;
      color: #ffffff;
  }
  h2.con_header.text-center {
      margin-bottom: 30px;
  }

  button.btn.btn-danger {
      background: #ca2128;
      border: 1px solid #ca2128;
      color: #ffffff;
      font-weight: bold;
  }

  ul.winner_ul.gif_section {
      z-index: 9999;
      position: relative;
      display: block;
      width: 100%;
      float: left !important;
  }
    
  </style>

  <style>
      
      .scratchWinnerul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    gap: 20px;
    flex-direction: row;
    flex-wrap: wrap;
    align-content: space-between;
    justify-content: center;
  }

  .scratchWinnerul li {
    position: relative;
    width: 150px;
    height: 150px;
    background-color: #f3f3f3;
    border: 1px solid #ddd;
    border-radius: 8px;
    text-align: center;
    line-height: 50px;
    font-size: 16px;
    font-weight: bold;
    color: black;
    overflow: hidden;
    text-transform: capitalize;
  }

  .scratchWinnerul li .scratch-layer {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    margin:0 auto;
    background: linear-gradient(45deg, #ccc, #ddd);
    /*background-image: url(prizeimages/Scratchcard.png);*/
      /* background-repeat: no-repeat; */
      background-size: 164px 162px;
    cursor: pointer;
    z-index: 2;
  }
  .winner_ul_swalscratch{
    height: 400px;
  }
  .winner_ul_swalscratch .winnername{
    position: relative;
    width: 100%;
    height: 100%;
  
    border-radius: 8px;
    text-align: center;
    align-content: center;
  /* background-image: url(prizeimages/1034335_985ee.gif);*/
    line-height: 50px;
    font-size: 60px;
    font-weight: bold;
    color: black;
    overflow: hidden;
    margin: 0 auto;
    
  text-transform: capitalize;

  }

  .winner_ul_swalscratch .scratch-layer-new {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    /*background: linear-gradient(45deg, #ccc, #ddd);*/
    /*background-image: url(prizeimages/Scratchcard.png);*/
    cursor: pointer;
    z-index: 2;
  }
  div#prizes-container {
      width: 75%;
      float: right;
  }
  /*img#selected_prize_imagesrc {
      position: relative;
      top: 93%;
      left: -166px;
  }
  h4#selectedprixeName {
      position: relative;
      top: 95%;
      left: -376px;
  }*/

  img#selected_prize_imagesrc {
    float: right;
      top: 162px;
      /* width: 200px; */
      left: 50px;
      position: relative;
  }
  h4#selectedprixeName {
      text-align: right;
      color: #ffffff;
      top: 187px;
      position: relative;
  }


      .spin_btn {
          top: 100% !important;
          left: 68% !important;
      }
  @media only screen and (max-width: 1400px) {
  body {
  
      background-position: top left;
  }

      .spin_btn {
      top: 100% !important;
      left: 71% !important;
  }

  }


  .swal2-popup.swal2-modal.swal2-show {
      background: #125028;
      width: 530px !important;
  padding-top: 15px;
      padding-bottom: 20px;
    background: linear-gradient(to right, #a2191f, #ff0000);
  }
  button:where(.swal2-styled):where(.swal2-confirm) {

      background-color: #e9bb1a;
      color: #201515;

  }

  div#swal2-html-container .winnername {
      color: #fff !important;
      line-height: 70px !important;
      font-size: 50px !important;
  }
  li.actualParticipants {
      line-height: 38px;
  }
  .animate_bg {
  
    animation: float 3s ease-in-out infinite;
  }

  @keyframes float {
    0% {
      transform: translateY(0);
    }
    50% {
      transform: translateY(-10px); /* Adjust how high it floats */
    }
    100% {
      transform: translateY(0);
    }
  }

  /* Define the spinning animation */
  @keyframes spin {
    0% {
      transform: translateY(0); /* Start position */
    }
    20% {
      transform: translateY(-30px); /* First bounce up */
    }
    40% {
      transform: translateY(0); /* Back to original position */
    }
    50%, 55% {
      transform: translateX(-10px); /* Shake left */
    }
    60%, 65% {
      transform: translateX(10px); /* Shake right */
    }
    70% {
      transform: translateX(0); /* Stop shaking */
    }
    80% {
      transform: translateY(-20px); /* Second smaller bounce up */
    }
    100% {
      transform: translateY(0); /* Return to original position */
    }
  }

  /* Apply the animation to the element */
  #spinningul_image_forSingleWinner {
    animation: spin 2s linear infinite; /* 2 seconds per spin, runs infinitely */
    display: block; /* Ensure it's block-level for visibility, if needed */
    margin: 0 auto; /* Centering, optional */

  }

  div:where(.swal2-container) button:where(.swal2-styled):where(.swal2-confirm) {

      background-color: #FFEB3B !important;
      color: #000 !important;

  }
  body .my-5 {
      margin-top: 0rem !important;
      margin-bottom: 3rem !important;
  }
  #luckydraw_page .equal-height {

      position: relative;
      top: -90px;
  }
  @media (min-width: 1600px) and (max-width: 2000px) {
  .spin_btn {
          top: 99% !important;
          left: 64% !important;
      }    
      #luckydraw_page .equal-height {

      position: relative;
      top: -100px;
  }
  .Sickle {
      left: -137px !important;
  }
      
  }

  .footer.mt-4.text-end button#nextSpin {
      
  }
  @media (min-width: 1401px) and (max-width: 1599px) {

  img#spinningul_image_forSingleWinner {
      width: 300px;
  }
  .spin_btn {
          top: 98% !important;
          left: 70% !important;
      }
      .Sickle {
      left: -137px !important;
  }
  }
  @media only screen and (min-width: 1400px) {
      
      .spin_btn {
  top: 330px !important;
          left: 71% !important;
  }
  .left_arrow {

      left: 759px;
      top: 433px !important;
  }
  .right_arrow {

      left: 91.5% !important;
      top: 433px !important;
  }
      h2.con_header.text-center {
      margin-bottom: 30px;
  }
  h4#selectedprixeName {
        position: relative;
          top: 86px;
          left: 68px;
      }
      
          .Sickle {
          position: relative;
          top: 362px !important;
          left: -46px;
      }
      .Spray.Machine{
          
          left: -39px; 
      }
      img#selected_prize_imagesrc {
    float: right;
          top: 100px;
          /* width: 200px; */
          left: 125px;
          position: relative;
  }
  img.animate_bg {
      width: 400px;
  }
  ul.winner_ul.gif_section{
      height:300px;
  }
  .Sickle {
      left: -137px !important;
  }

    h4.\31 .GM.Gold.Coin {
          position: relative;
          top: 311px !important;
          left: -80px !important;
      }
      h4.Hero.Splendor.Plus {
      top: 302px !important;
  }
      h4.E-Bike {
          left: -131px !important;
          top: 299px !important;
      }
      h4.Samsung.LED.TV.\33 2{
  top: 304px !important;
      }
    h4.LG.Microwave {
      top: 313px !important;
      left: -93px !important;
  }
  h4.Safari.Trolley.Bag {
      top: 301px !important;
      left: -69px !important;
  }
  h4.Samsung.LED.TV.\34 3 {
      left: 18px !important;
      top: 275px !important;
  }
  .Washing.Machine {
      left: 0px !important;
      top: 280px !important;
  }
  h4.LG.Microwave {
      left: -13px !important;
      top: 285px !important;
  }
  h4.Wrist.Watch {
      left: -32px;
  }
      h4#selectedprixeName {
          position: relative;
          top: 86px;
          left: -21px;
      }
  }

  @media (min-width: 1200px) and (max-width: 1400px) {
  #luckydraw_page .equal-height {
      position: relative;
      top: 0px;
  }
  img#spinningul_image_forSingleWinner {
      width: 300px !important;
  }
      .spin_btn {
          top: 80% !important;
          left: 70% !important;
      }
    
  body{
  background-size: 100%;
  background-repeat: no-repeat;
          background-color: #126fa3;
          

  }
  .cards img.card-img-top {
      width: 160px;

  }
  .column.left_Side_view {
      position: relative;
      top: -40px;
  }
  img#selected_prize_imagesrc {
              float: right;
          top: 274px;
          left: 90px;
          position: relative;
        
  }
  h4#selectedprixeName {
      position: relative;
      top: 100px;
      left: -46px;
  }
  img#selected_prize_imagesrc {
          float: right;
          top: 100px;
          left: 90px;
          position: relative;
      }
      
      img.animate_bg {
      width: 400px;
  }
  ul.winner_ul.gif_section{
      height:300px;
  }
  .Sickle {
      left: -137px !important;
  }
  }
  #luckydraw_page li{
      border-radius:0px !important;
  }

  .footer.mt-4.text-end button#nextSpin {
      border: 1px solid #ff2730;
      background: #ca2128;
      color: #ffffff;
  }
  .swal2-container.swal2-center.swal2-backdrop-show {
      /*background-image: url(prizeimages/1034335_985ee.gif);*/
  }

  #fullScreenDiv {
        position: fixed; /* Fixed position ensures it stays on the screen */
        top: 0;
        left: 0;
        width: 100vw; /* Full width of the viewport */
        height: 100vh; /* Full height of the viewport */
        z-index: 9999; /* Very high z-index */
        background-image: url(prizeimages/1034335_985ee.gif); /* First background (CSS) */
        background-position: top left;
        background-repeat: repeat;
        /*background-size: contain; */
        display:none;
        pointer-events: none;
      }
    body{
  background-size: 100%;
  background-repeat: no-repeat;
          background-color:#126fa3;
          

  }
  button#nextSpin {
          position: absolute;
          top: 30px;
          border-radius: 50px !important;
          right: 20px;
      }
      #luckydraw_page .btn-customnext:hover {

      border: 1px solid #157fa9;
  }
  .cards.one {
      margin-left: 548px;
  }

  h2#swal2-title {
      color: #fff;
  }
  div#swal2-html-container {
      color: #fff;
  }
  @media only screen and (min-width: 1440px) {
  body {
      background-size: 100% 100% !important;
  }
  }
  div#prizes-container {
    width: 70%;
    float: right;
}
 @media (min-width: 1400px) and (max-width: 1600px) {
   div#prizes-container {
      width: 65%;
      float: right;
  }
  
  }
   @media (min-width: 1200px) and (max-width: 1399px) {
   div#prizes-container {
      width: 60%;
      float: right;
  }
  
  }
</style>
</head>
<body>
  <style>
        .event-status {
          padding: 12px;
          border-radius: 6px;
          font-weight: bold;
          text-align: center;
          margin: 10px 0;
        }
        
        .event-status.completed {
          background-color: #e6ffed;
          color: #2e7d32;
          border: 1px solid #81c784;
        }
    </style>
    <div class="event-status completed">
      ✅ Event Completed
    </div>
 <?php exit; ?>
    <div id="fullScreenDiv"></div>
  <div class="container my-5" id="prize_list_page" style="display:block;">
  <div class="d-flex justify-content-end align-items-center mb-4">
       <!--<img src="logo-234.png" class="logoo">-->
        <form method="POST" class="d-inline-block">
            <button type="submit" name="logout" class="btn btn-danger">
                <i class="bi bi-box-arrow-right"></i> Back
            </button>
        </form>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-1 text-right" id="prizes-container">
   
 
    </div>
  </div>

  <div class="container my-5" id="luckydraw_page" style="display:none;">
       <!--<img src="logo-234.png" class="logoo">-->
   
    <div class="equal-height">
      <!-- Left Column -->
      <div class="column left_Side_view"> 
     
        <h4 id="selectedprixeName"></h4>
        <img src="" alt="selected prize image" id="selected_prize_imagesrc" height="280">
      </div>
      <!-- Right Column -->
      <div class="column">
        <!---<h4 class="text-center" style="color:000000;">Lucky Draw SPIN</h4>--->
        <h2 style="font-weight:600;color: #ffffff;font-family: 'Shellbold', sans-serif;display:none;" class="con_header text-center">
Congratulations Winners</h2>
        <img src="prizeimages/biker.gif" id="spinningul_image_forSingleWinner" style="display:none">
        <ul id="spinningul" class="spinning_start" style="height: 300px; overflow: hidden;">

        </ul>
        <div id="multipleWinner_view" style="display:none;">
            <img src="prizeimages/BOX_BG-123.png" class="animate_bg">
        <ul class="winner_ul gif_section" id="gif_section"  style="display:none;"></ul>
 <img src="prizeimages/BOX_BG-1234.png" class="animate_bg">
        </div>
        <div class="present" id="singleWinner_view" style="display:none; height:350px;overflow:auto;width:521px;">
            <ul class="winner_ul scratchWinnerul">
            </ul>
        </div>
        <!--<ul class="winner_ul gif_section" style="display:none;"></ul>-->
        <p class="left_arrow"><i class="bi bi-caret-right"></i></p>
            <p class="right_arrow"><i class="bi bi-caret-left"></i></p>
<button class="btn btn-customnext rounded-5 spin_btn" id="spin_btn_start">SPIN</button>
</div>
    </div>
    <div class="footer mt-4 text-end">
      <button class="btn btn-customnext" id="nextSpin">Next</button>
    </div>
    
  </div>
  <div class="modal fade" id="infoModal"  role="dialog" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Information</h4>
        </div>
        <div class="modal-body" id="errorModelbody" style="font-size:40px;color:#000;text-align:center;">
            
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
        </div>
    </div>
</div>
    <!-- Add jQuery and JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/index.js?v=15"></script>
</body>
</html>

