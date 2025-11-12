<?php
session_start();
require __DIR__ . '/../serverconfig/checkuserloginsession.php';  
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>3D Slot Machine - Lucky Draw</title>
<!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet"> -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
<style>
        * {
        box-sizing: border-box;
        }

        body {
            background: url('../product_images_new/01-Bajra-Event-Web-Banner-W-1600-x-H-900-px-02.jpg');
            min-height: 100vh;
            font-family: "Poppins", sans-serif;
            overflow-x: hidden;
            perspective: 1000px;
            position: relative;
            background-repeat: no-repeat;
            background-size: cover; /* ✅ Fit properly on all screens */
        }

        /* ✅ Extra optimization for small mobile screens */
        @media only screen and (max-width: 768px) {
            body {
                background-size: cover;
                background-position: top center; /* Better alignment for mobiles */
            }
        }


        body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background:
        radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.2) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.2) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.15) 0%, transparent 50%);
        z-index: -1;
        animation: backgroundShift 10s ease-in-out infinite;
        }

        @keyframes backgroundShift {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.8; }
        }

        .particles {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: -1;
        overflow:hidden;
        }

        .particle {
        position: absolute;
        width: 4px;
        height: 4px;
        background: rgba(255, 255, 255, 0.8);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
        0%, 100% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { transform: translateY(-10vh) rotate(360deg); opacity: 0; }
        }

        .slot-machine {

        border-radius: 30px;
        padding: 40px;
        max-width: 450px;
        margin: 30px auto;
        position: relative;
        transform-style: preserve-3d;
        transition: transform 0.3s ease;

        }

        .slot-machine:hover {
        transform: rotateY(2deg) rotateX(2deg);
        }

        .machine-glow {
        position: absolute;
        top: -10px;
        left: -10px;
        right: -10px;
        bottom: -10px;
        background-size: 400% 400%;
        border-radius: 35px;
        z-index: -1;
        animation: gradientShift 4s ease infinite;
        opacity: 0.7;
        filter: blur(10px);
        }

        @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
        }

        .jackpot-banner {
        background: linear-gradient(45deg, #0d4962, #0d4962, #0d4962);
        background-size: 200% 200%;
        animation: shimmer 2s ease-in-out infinite;
        color: white;
        padding: 20px;
        border-radius: 20px;
        text-align: center;
        margin-bottom: 25px;
        font-weight: 900;
        font-size: 18px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        box-shadow: 0 8px 16px rgb(22 76 105);
        transform: translateZ(10px);
        }

        @keyframes shimmer {
        0% { background-position: -200% center; }
        100% { background-position: 200% center; }
        }

        .database-status {
        padding: 12px 20px;
        border-radius: 15px;
        font-size: 0.9rem;
        font-weight: bold;
        margin-bottom: 20px;
        text-align: center;
        color: white;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }

        .status-connected {
        background: linear-gradient(45deg, #48bb78, #38a169);
        border: 2px solid rgba(72, 187, 120, 0.4);
        box-shadow: 0 4px 12px rgba(72, 187, 120, 0.3);
        }

        .status-disconnected {
        background: linear-gradient(45deg, #f56565, #e53e3e);
        border: 2px solid rgba(245, 101, 101, 0.4);
        box-shadow: 0 4px 12px rgba(245, 101, 101, 0.3);
        }

        .status-loading {
        background: linear-gradient(45deg, #4299e1, #3182ce);
        border: 2px solid rgba(66, 153, 225, 0.4);
        box-shadow: 0 4px 12px rgba(66, 153, 225, 0.3);
        }

        .slot-display {
        background: linear-gradient(145deg, #8e0971, #70013b);
        border-radius: 20px;
        padding: 25px;
        margin: 25px 0;
        border: 3px solid #4a5568;
        position: relative;
        overflow: visible;
        box-shadow:
        inset 0 8px 16px rgba(0,0,0,0.3),
        0 4px 8px rgba(0,0,0,0.2);
        transform: translateZ(20px);
        }

        .slot-display::before {
        content: '';
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        background: linear-gradient(45deg, #4ecdc4, #44a08d);
        border-radius: 22px;
        z-index: -1;
        opacity: 0;
        transition: opacity 0.3s ease;
        }

        .slot-display:hover::before {
        opacity: 0.5;
        }

        .slot-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 15px;
        margin-bottom: 25px;
        perspective: 1000px;
        }

        .slot-reel {
        background: linear-gradient(145deg, #de8e00, #f9c248);
        border-radius: 15px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        font-weight: bold;
        color: #000000;
        border: 2px solid #ffbe3a;
        position: relative;
        overflow: hidden;
        transform-style: preserve-3d;
        transition: all 0.3s ease;
        box-shadow:
        0 8px 16px rgba(0,0,0,0.3),
        inset 0 2px 4px rgba(255,255,255,0.1);
        padding: 10px;
        text-align: center;
        line-height: 1.2;
        width: 100%;
        }

        .slot-reel:hover {
        transform: translateZ(10px) rotateX(10deg);
        box-shadow: 0 12px 24px rgba(0,0,0,0.4);
        }

        .slot-reel::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        transition: left 0.5s ease;
        }

        .slot-reel:hover::before {
        left: 100%;
        }

        .slot-reel.spinning {
        animation: reel-spin 0.1s linear infinite;
        transform: rotateX(360deg);
        }

        .slot-reel.winning {
        animation: winning-pulse 0.5s ease-in-out 3;
        border-color: #feca57;
        box-shadow:
        0 0 20px rgba(254, 202, 87, 0.6),
        0 0 40px rgba(254, 202, 87, 0.4),
        0 0 60px rgba(254, 202, 87, 0.2);
        }

        @keyframes reel-spin {
        0% { transform: rotateX(0deg); }
        100% { transform: rotateX(360deg); }
        }

        @keyframes winning-pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
        }

        .win-message {
        text-align: center;
        font-size: 1.8rem;
        font-weight: 900;
        margin: 20px 0;
        min-height: 40px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        transform: translateZ(15px);
        }

        .controls {
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 30px 0 40px 0;
        }

        .spin-btn {
        background: linear-gradient(145deg, #FFD700, #FFA500, #DAA520, #B8860B);
        background-size: 300% 300%;
        color: #2c1810;
        border: none;
        padding: 15px 30px;
        border-radius: 15px;
        font-size: 16px;
        font-weight: 900;
        font-family: "Poppins", sans-serif;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        transform-style: preserve-3d;
        text-transform: uppercase;
        letter-spacing: 3px;
        padding: 15px 30px;
        box-shadow:
        0 15px 30px rgba(255, 215, 0, 0.4),
        0 0 0 0 rgba(255, 215, 0, 0.3),
        inset 0 3px 6px rgba(255, 255, 255, 0.4),
        inset 0 -3px 6px rgba(0, 0, 0, 0.3),
        inset 0 0 0 2px rgba(255, 215, 0, 0.8);
        animation: goldShine 3s ease-in-out infinite;
        text-shadow: 
        0 1px 0 rgba(255, 255, 255, 0.4),
        0 -1px 0 rgba(0, 0, 0, 0.6);
        padding: 15px 30px;
        }

        .spin-btn::before {
        content: '';
        position: absolute;
        top: -3px;
        left: -3px;
        right: -3px;
        bottom: -3px;
        background: linear-gradient(45deg, #FFD700, #FFA500, #DAA520, #FFD700, #FFA500);
        background-size: 400% 400%;
        border-radius: 18px;
        z-index: -1;
        animation: goldGlow 2s linear infinite;
        opacity: 0.8;
        filter: blur(6px);
        }

        .spin-btn::after {
        content: '';
        position: absolute;
        top: 20%;
        left: 20%;
        width: 60%;
        height: 30%;
        background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(255,255,255,0.3) 50%, transparent 100%);
        border-radius: 8px;
        filter: blur(2px);
        animation: goldReflection 4s ease-in-out infinite;
        }

        @keyframes goldShine {
        0%, 100% {
        background-position: 0% 50%;
        transform: translateZ(0px) rotateX(0deg) rotateY(0deg);
        }
        25% {
        background-position: 100% 50%;
        transform: translateZ(15px) rotateX(3deg) rotateY(3deg);
        }
        50% {
        background-position: 100% 100%;
        transform: translateZ(20px) rotateX(0deg) rotateY(6deg);
        }
        75% {
        background-position: 0% 100%;
        transform: translateZ(15px) rotateX(-3deg) rotateY(3deg);
        }
        }

        @keyframes goldGlow {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
        }

        @keyframes goldReflection {
        0%, 100% {
        opacity: 0.6;
        transform: translate(-5px, -2px) scale(1) skewX(0deg);
        }
        50% {
        opacity: 0.9;
        transform: translate(5px, 2px) scale(1.1) skewX(-10deg);
        }
        }

        .spin-btn:hover:not(:disabled) {
        transform: translateZ(25px) scale(1.05) rotateX(5deg);
        box-shadow:
        0 25px 50px rgba(255, 215, 0, 0.6),
        0 0 0 15px rgba(255, 215, 0, 0.1),
        inset 0 4px 8px rgba(255, 255, 255, 0.5),
        inset 0 -4px 8px rgba(0, 0, 0, 0.4),
        inset 0 0 0 2px rgba(255, 215, 0, 1);
        animation: goldHoverPulse 0.8s ease-in-out infinite;
        }

        @keyframes goldHoverPulse {
        0%, 100% {
        box-shadow:
        0 25px 50px rgba(255, 215, 0, 0.6),
        0 0 0 15px rgba(255, 215, 0, 0.1),
        inset 0 4px 8px rgba(255, 255, 255, 0.5),
        inset 0 -4px 8px rgba(0, 0, 0, 0.4),
        inset 0 0 0 2px rgba(255, 215, 0, 1);
        }
        50% {
        box-shadow:
        0 30px 60px rgba(255, 215, 0, 0.8),
        0 0 0 25px rgba(255, 215, 0, 0.15),
        inset 0 6px 12px rgba(255, 255, 255, 0.6),
        inset 0 -6px 12px rgba(0, 0, 0, 0.5),
        inset 0 0 0 2px rgba(255, 215, 0, 1);
        }
        }

        .spin-btn:disabled {
        opacity: 0.4;
        cursor: not-allowed;
        transform: translateZ(3px);
        animation: none;
        background: linear-gradient(145deg, #8B7355, #6B5B47);
        color: #4a4a4a;
        }

        .spin-btn:disabled::before {
        animation: none;
        opacity: 0.2;
        }

        .spin-btn:disabled::after {
        animation: none;
        opacity: 0.1;
        }

        .spins-counter {
        text-align: center;
        color: #feca57;
        font-size: 16px;
        font-weight: 900;
        margin: 25px 0;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        transform: translateZ(10px);
        background: rgba(254, 202, 87, 0.1);
        padding: 15px 25px;
        border-radius: 20px;
        border: 2px solid rgba(254, 202, 87, 0.3);
        }

        .winning-line {
        position: absolute;
        top: 50%;
        left: 5%;
        right: 5%;
        height: 4px;
        background: linear-gradient(90deg, transparent, #feca57, #ff6b6b, #feca57, transparent);
        transform: translateY(-50%);
        opacity: 0;
        border-radius: 2px;
        box-shadow: 0 0 10px rgba(254, 202, 87, 0.8);
        }

        .win-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.9);
        z-index: 2000;
        display: none;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        }

        .winner-popup {
        background: linear-gradient(145deg, #2d3748, #1a202c);
        border-radius: 25px;
        padding: 10px;
        text-align: center;
        color: #feca57;
        font-size: 1.5rem;
        font-weight: 900;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        box-shadow:
        0 25px 50px rgba(0,0,0,0.4),
        inset 0 1px 0 rgba(255,255,255,0.1),
        0 0 30px rgba(254, 202, 87, 0.3);
        border: 2px solid rgba(254, 202, 87, 0.5);
        max-width: 400px;
        animation: popupBounce 0.8s ease-out;
        }

        @keyframes popupBounce {
        0% { transform: scale(0.3) rotate(-10deg); opacity: 0; }
        50% { transform: scale(1.1) rotate(2deg); opacity: 0.8; }
        100% { transform: scale(1) rotate(0deg); opacity: 1; }
        }

        .winner-number {
        font-size: 2.5rem;
        color: #FFC107;
        margin: 20px 0;
        text-shadow: 0 0 20px rgba(255, 107, 107, 0.6);
        animation: numberGlow 2s ease-in-out infinite alternate;
        }

        @keyframes numberGlow {
        0% { transform: scale(1); text-shadow: 0 0 20px rgba(255, 107, 107, 0.6); }
        100% { transform: scale(1.05); text-shadow: 0 0 30px rgba(255, 107, 107, 0.8); }
        }

        .confetti-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 2500;
        overflow:hidden;
        }

        .confetti {
        position: absolute;
        width: 10px;
        height: 10px;
        background: #feca57;
        animation: confetti-fall 3s ease-out forwards;
        }

        @keyframes confetti-fall {
        0% {
        transform: translateY(-100vh) rotateZ(0deg);
        opacity: 1;
        }
        100% {
        transform: translateY(100vh) rotateZ(720deg);
        opacity: 0;
        }
        }

        .game-complete {
            color: #ffff;
    font-size: 2rem;
    font-weight: 900;
   text-align:center;
    text-shadow: 0 0 20px rgb(255 107 107 / 0%);
        animation: gameCompleteGlow 2s ease-in-out infinite alternate;
        margin: 50px 0;
        }

        @keyframes gameCompleteGlow {
        0% { transform: scale(1); }
        100% { transform: scale(1.1); }
        }

        .loading-spinner {
        display: none;
        justify-content: center;
        align-items: center;
        margin: 20px 0;
        }

        .spinner {
        width: 30px;
        height: 30px;
        border: 3px solid #4a5568;
        border-top: 3px solid #feca57;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        }

        @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
        .slot-machine {
        margin: 20px;
        padding: 25px;
        max-width: 95%;
        }

        .slot-reel {
        height: 60px;
        font-size: 1rem;
        padding: 8px;
        }

        .jackpot-banner {
        font-size: 1rem;
        padding: 15px;
        }

        .spin-btn {
        padding: 15px 35px;
        font-size: 1.5rem;
        letter-spacing: 2px;
        }

        .winner-popup {
        margin: 20px;
        padding: 30px;
        font-size: 1.3rem;
        }

        .winner-number {
        font-size: 2rem;
        }
        }
        .slot-machine {
            float: right;
            width: 500px;
        }
        .giftfan {
            position: absolute;
            top: 23%;
            right: 47%;
        }
        .giftfan img{
            width:400px;
        }
        .giftfan h5 {
            color: #ffffff;
            text-align: center;
            font-size:34px;
        }
         span#spincompletionstatus {
    color: #fff;
}
        @media (min-width: 900px) and (max-width: 1440px) {
            
        .giftfan img{
            width:350px;
        }   
        .giftfan {
                position: absolute;
                top: 26%;
                right: 43%;
        } 
        }
        img.jack_pot {
            width: 350px;
            margin: 0 auto;
            display: block;
            position: relative;
            right: 10px;
        }
        .slot-display {
            margin-top: 0px;
        }
        .slot-display {
            margin-top: 0px;
            z-index: -1;
            top: -40px;
        }

        .slot-display {
            margin-top: 0px;
            z-index: -1;
        top: 100px;
        }
        img.jack_pot {
            width: 350px;
            margin: 0 auto;
            display: block;
            position: relative;
            right: 29px;
            top: -25px;
            margin-top: -128px;
        }
        img.lucky_winner_img {
            width: 200px;
        }
        img.fan_popup {
            width: 200px;
        }
        .spins-counter {
            display: none;
        }
        
   @media only screen and (min-width: 1440px) {
        body.bg {
    
    background-repeat: no-repeat;
    background-size: 100% 100%;
    overflow: hidden;
    min-height: 100vh;
    overflow-y: scroll;
}
}
</style>

<style>
    .modal{
        font-size: 20px;
        text-align: center;
        color: #fff;
        /* background: url('../Mass_spinwheel/assets/images/1034335_985ee.gif'); */

        /* $('#myModal').css('background',"url('assets/images/1034335_985ee.gif')"); */
				/* $('#myModal').css('background-repeat',"repeat"); */

    }
</style>
</head>
<body>
<div class="particles" id="particles"></div>
<div class="confetti-container" id="confettiContainer"></div>

<div class="win-overlay" id="winOverlay">
<div class="winner-popup" id="winnerPopup">
    
<div style="font-size: 3rem; margin-bottom: 15px;">🎉</div>
<div>LUCKY WINNER!</div>
<div class="selectedPrizeImage">

</div>
<div class="winner-number" id="winnerNumber"></div>
<div style="font-size: 1.2rem; color: #4ecdc4;">Congratulations!</div>
<div style="font-size: 0.9rem; color: #a0aec0; margin-top: 15px;">Click anywhere to continue</div>
</div>
</div>

<div class="container">
    <div class="giftfan" style="text-align:center;">
        <h5 id="prizeName"></h5>
        <div class="selectedPrizeImage"></div>
        <span id="spincompletionstatus"></span>
    <div class="controls">
<button class="spin-btn" id="spinBtn" title="SPIN TO WIN!" disabled>
<i class="fas fa-sync-alt" style="margin-right: 10px;"></i>SPIN
</button>
</div>
    </div>
<div class="slot-machine">
<div class="machine-glow"></div>

<!--<div class="jackpot-banner">
Ceiling Fan
</div>-->


<div class="database-status" id="dbStatus" style="display:none">
<i class="fas fa-database"></i> Connecting to database...
</div>


<div class="spins-counter">
🎯 SPINS LEFT: <span id="spinsLeft">5</span> / 5
</div>

<div class="slot-display">
    <img src="Jackpot_Icon.png" class="jack_pot">
<div class="loading-spinner" id="loadingSpinner">
<div class="spinner"></div>
</div>
<div class="slot-grid" id="slotGrid">
<div class="slot-reel" data-reel="0">Loading...</div>
<div class="slot-reel" data-reel="1">Loading...</div>
<div class="slot-reel" data-reel="2">Loading...</div>
<div class="slot-reel" data-reel="3">Loading...</div>
<div class="slot-reel" data-reel="4">Loading...</div>
</div>
<div class="winning-line" id="winningLine"></div>
</div>

<div class="win-message" id="winMessage"></div>



<div id="gameCompleteMessage"></div>
</div>
</div>

<div class="modal fade" id="infoModal"  role="dialog" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Information</h4>
        </div>
        <div class="modal-body" id="errorModelbody" style="font-size:20px;text-align:center;">
            
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
        </div>
    </div>
</div>

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script>
    var applicationUrl = "<?php echo $applicationURL??''; ?>";
    let rawPrizeId = new URLSearchParams(window.location.search).get('prizeid');
    let prizeId = rawPrizeId ? decodePrizeId(rawPrizeId) : null;
    var prizeImageurl='';
    if (!prizeId) {
        $('#errorModelbody').html('Invalid Prize ID');
        $('#infoModal').modal('toggle');
    }
    function decodePrizeId(encoded) {
        try {
            // Convert back to standard Base64
            encoded = encoded.replace(/-/g, '+').replace(/_/g, '/');

            // Add padding if missing
            let pad = encoded.length % 4;
            if (pad) {
                encoded += '='.repeat(4 - pad);
            }

            // Try decoding
            return atob(encoded);
        } catch (e) {
            console.error("Prize ID decode error:", e);
            return null; // return null on error
        }
    }
    function updateSpin_Statuscount(total,completed){
        const statusEl = document.getElementById('spincompletionstatus');
        if  (statusEl) {
                statusEl.textContent = `Spin ${completed} of ${total} completed`;
        }
    }
class SlotMachine {
    constructor() {
        this.totalSpins = 0;
        this.maxSpins = 0;
        this.isSpinning = false;
        this.winners = [];
        this.participants = [];
        this.isConnected = false;

        this.reels = Array.from(document.querySelectorAll('.slot-reel'));

        this.initializeEvents();
        this.updateDisplay(true);  // ✅ Load saved spin count on startup
        this.createParticles();
        this.initAudio();
        this.connectToDatabase();
    }

    async connectToDatabase() {
        const statusEl = document.getElementById('dbStatus');
        const spinBtn = document.getElementById('spinBtn');
        const loadingSpinner = document.getElementById('loadingSpinner');

        try {
            statusEl.className = 'database-status status-loading';
            statusEl.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Connecting to database...';
            loadingSpinner.style.display = 'flex';
            await this.loadParticipants();
            
            statusEl.className = 'database-status status-connected';
            statusEl.innerHTML = '<i class="fas fa-check-circle"></i> Database Connected - ' +
                this.participants.length + ' participants loaded';

            this.isConnected = true;
            if (this.totalSpins < this.maxSpins) {
                spinBtn.disabled = false;
            }
            loadingSpinner.style.display = 'none';
            this.initializeReels();

        } catch (error) {
            console.error('Database connection failed:', error);
            statusEl.className = 'database-status status-disconnected';
            statusEl.innerHTML = '<i class="fas fa-exclamation-circle"></i> Connection Failed - Please try again later!';
            loadingSpinner.style.display = 'none';
            spinBtn.disabled = true;
        }
    }

    async loadParticipants() {
        return new Promise(async (resolve, reject) => {
            try {
                const response = await fetch('get_numbers.php');
                const data = await response.json();
                this.participants = data;
                resolve();
            } catch (err) {
                reject(err);
                $('#errorModelbody').html('Error loading participants. Please try again later.');
                $('#infoModal').modal('toggle');

            }
        });
    }
    async loadPrizeDetails() {
        const params = {
            function: 'get_prizes',
            prize_id: prizeId
        };
        // Implementation for loading prize details
        try {
            const response = await fetch('../getprizelist.php?' + new URLSearchParams(params));
            const data = await response.json();

            if (data.status==="success" && data.prizes.length > 0) {
                let prize = data.prizes.find(p => p.id === prizeId); // Assuming only one prize is returned
                this.maxSpins=parseInt(prize.Number_of_prizes)
                prizeImageurl=prize.prize_image
                // Update UI with prize details
                document.getElementById('prizeName').innerText = prize.prize_name;
                // document.getElementsByClassName('selectedPrizeImage')[0].innerHTML = `<img src="${data.prize.image}" alt="${data.prize.name}">`;
                // Apply for multiple elements
                const selectedPrizeImages = document.getElementsByClassName('selectedPrizeImage');
                for (let imgContainer of selectedPrizeImages) {
                    imgContainer.innerHTML = `<img src="../${prize.prize_image}" width="100%"/>`;
                }
            } else {
                throw new Error(data.message);
            }
        } catch (error) {
            console.error('Error loading prize details:',error);
            $('#errorModelbody').html('Error loading prize details. Please try again later.');
            $('#infoModal').modal('toggle');
        }
    }

    initAudio() {
        try {
            this.audioContext = new (window.AudioContext || window.webkitAudioContext)();
        } catch (e) {
            console.log('Audio not supported');
            this.audioContext = null;
        }

        this.sounds = {
            spin: () => this.playSpinSound(),
            win: () => this.playWinFanfare(),
            click: () => this.playTone(800, 0.05)
        };
    }

    playTone(frequency, duration, type = 'sine', volume = 0.1) {
        if (!this.audioContext) return;
        try {
            const oscillator = this.audioContext.createOscillator();
            const gainNode = this.audioContext.createGain();

            oscillator.connect(gainNode);
            gainNode.connect(this.audioContext.destination);

            oscillator.frequency.value = frequency;
            oscillator.type = type;

            gainNode.gain.setValueAtTime(volume, this.audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.001, this.audioContext.currentTime + duration);

            oscillator.start(this.audioContext.currentTime);
            oscillator.stop(this.audioContext.currentTime + duration);
        } catch (e) {
            console.log('Audio error:', e);
        }
    }

    playSpinSound() {
        if (!this.audioContext) return;
        for (let i = 1; i < 5; i++) {
            setTimeout(() => {
                this.playTone(200 + i * 50, 0.1, 'square', 0.05);
            }, i * 50);
        }
    }

    playWinFanfare() {
        if (!this.audioContext) return;
        const melody = [523, 659, 784, 1047, 1319];
        melody.forEach((freq, index) => {
            setTimeout(() => {
                this.playTone(freq, 0.3, 'triangle', 0.15);
            }, index * 150);
        });
    }

    createParticles() {
        const particlesContainer = document.getElementById('particles');
        for (let i = 0; i < 50; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 6 + 's';
            particle.style.animationDuration = (Math.random() * 3 + 3) + 's';
            particlesContainer.appendChild(particle);
        }
    }

    initializeEvents() {
        document.getElementById('spinBtn').addEventListener('click', () => {
            if (this.audioContext && this.audioContext.state === 'suspended') {
                this.audioContext.resume();
            }
            this.sounds.click();
            this.spin();
        });

        document.getElementById('winOverlay').addEventListener('click', () => {
            // this.hideWinOverlay();
        });
    }

    async updateDisplay(isOnLoad = false) {
        
        await this.loadPrizeDetails();
        const params = {
            prize_id: prizeId
        };
        fetch("get_spin_count.php?" + new URLSearchParams(params))
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.totalSpins = parseInt(data.count);
                    updateSpin_Statuscount(this.maxSpins,this.totalSpins)
                    let spinsLeft = this.maxSpins - this.totalSpins;
                    if (spinsLeft < 0) spinsLeft = 0;
                    
                    document.getElementById('spinsLeft').textContent = spinsLeft;

                    const spinBtn = document.getElementById('spinBtn');

                    // ✅ Disable spin if all spins used
                    if (this.totalSpins >= this.maxSpins) {
                        spinBtn.disabled = true;
                        spinBtn.innerHTML = '<i class="fas fa-check" style="margin-right: 10px;"></i>COMPLETE';
                        spinBtn.style.opacity = '0.3';
                        if (isOnLoad) this.endGame();
                    } else {
                        spinBtn.disabled = false;
                        spinBtn.innerHTML = '<i class="fas fa-sync-alt" style="margin-right: 10px;"></i>SPIN';
                    }
                } else {
                    console.error("Failed to fetch spin count!");
                }
            })
            .catch(error => console.error("Error fetching spin count:", error));
    }

    initializeReels() {
        this.reels.forEach(reel => {
            const participant = this.getRandomParticipant();
            reel.textContent = participant.phone;
            reel.style.fontSize = '1.8rem';
            reel.style.fontWeight = 'bold';
            reel.style.color = '#000000';
        });
    }

    getRandomParticipant() {
        return this.participants[Math.floor(Math.random() * this.participants.length)];
    }

    async spin() {
        if (this.isSpinning || this.totalSpins >= this.maxSpins || !this.participants.length) {
            return;
        }

        this.isSpinning = true;

        const spinBtn = document.getElementById('spinBtn');
        spinBtn.disabled = true;
        spinBtn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 10px;"></i>SPINNING...';
        document.getElementById('winMessage').textContent = '';

        this.sounds.spin();

        this.reels.forEach(reel => {
            reel.classList.add('spinning');
            reel.classList.remove('winning');
        });

        const spinDurations = [800, 1200, 1600, 2000, 2400];
        const finalParticipants = [];

        this.reels.forEach((reel, i) => {
            const changeInterval = setInterval(() => {
                if (reel.classList.contains('spinning')) {
                    const participant = this.getRandomParticipant();
                    reel.textContent = participant.phone;
                }
            }, 80);

            setTimeout(() => {
                clearInterval(changeInterval);
                reel.classList.remove('spinning');
                const finalParticipant = this.getRandomParticipant();
                reel.textContent = finalParticipant.phone;
                finalParticipants[i] = finalParticipant;

                reel.style.transform = 'scale(1.1)';
                setTimeout(() => {
                    reel.style.transform = 'scale(1)';
                }, 200);
            }, spinDurations[i]);
        });

        setTimeout(() => {
            this.selectWinner(finalParticipants);

            this.totalSpins++; // ✅ Increment only after spin finishes

            this.isSpinning = false;

            if (this.totalSpins >= this.maxSpins) {
                this.endGame();
            } else {
                spinBtn.disabled = false;
                spinBtn.innerHTML = '<i class="fas fa-sync-alt" style="margin-right: 10px;"></i>SPIN';
            }

            this.updateDisplay();
        }, 2600);
    }

    async selectWinner(participants) {
        const winner = participants[Math.floor(Math.random() * participants.length)];
        const winnerIndex = participants.findIndex(p => p.phone === winner.phone);

        this.winners.push({
            spin: this.totalSpins + 1,
            ...winner
        });

        if (winnerIndex >= 0) {
            this.reels[winnerIndex].classList.add('winning');
        }
        this.highlightWinningLine();
        const saved = await this.saveWinnerToDatabase(winner);
        if (saved) {
            this.showWinnerPopup(winner);
            this.sounds.win();
            this.createConfetti();
        } else {
            console.log("Winner not saved. Popup will not be shown.");
        }
       
        
    }

    async saveWinnerToDatabase_old(winner) {
        try {
            await fetch('save_winner.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    participant_id: winner.id,
                    phone: winner.phone,
                    name: winner.name,
                    spin_number: this.totalSpins + 1,
                    prize_id:prizeId
                })
            });
        } catch (error) {
            console.error("Error saving winner:", error);
        }
    }
    async saveWinnerToDatabase(winner) {
        try {
            const response = await fetch('save_winner.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    participant_id: winner.id,
                    phone: winner.phone,
                    name: winner.name,
                    spin_number: this.totalSpins + 1,
                    prize_id: prizeId
                })
            });

            if (!response.ok) {
                // HTTP error
                console.error("Failed to save winner, status:", response.status);
                return false;
            }

            const data = await response.json();
            // assuming your PHP returns { success: true/false }
            if (!data.success) {
                console.error("Server returned failure:", data.message);
                return false;
            }

            return true; // saved successfully
        } catch (error) {
            console.error("Error saving winner:", error);
            return false;
        }
    }

    showWinnerPopup(winner) {
        const overlay = document.getElementById('winOverlay');
        const popup = document.getElementById('winnerPopup');

        const popupContent = `
            <div style="font-size: 3rem; margin-bottom: 15px;">🎉</div>
            <div><img src="Jackpot_winner.png" class="lucky_winner_img"></div>
            <img src="../${prizeImageurl}" class="fan_popup">
            <div class="winner-number">${winner.phone}</div>
            <div style="font-size: 26px; color: #ffffff; margin-bottom: 10px; font-weight:normal">${winner.name}</div>
            <div style="font-size: 1.2rem; color: #4ecdc4; font-weight:normal">Congratulations!</div>
            <button id="closePopup" style="
                margin-top: 15px;
                padding: 8px 18px;
                font-size: 16px;
                background-color: #ff4757;
                color: #fff;
                border: none;
                border-radius: 5px;
                cursor: pointer;
            " onclick="location.reload();">Close</button>`;
        popup.innerHTML = popupContent;
        overlay.style.display = 'flex';

        this.updateDisplay();
    }

    hideWinOverlay() {
        document.getElementById('winOverlay').style.display = 'none';
    }

    highlightWinningLine() {
        const winningLine = document.getElementById('winningLine');
        winningLine.style.opacity = '1';
        winningLine.style.animation = 'none';
        setTimeout(() => {
            winningLine.style.animation = 'shimmer 0.5s ease-in-out 4';
        }, 50);

        setTimeout(() => {
            winningLine.style.opacity = '0';
        }, 2000);
    }

    createConfetti() {
        const container = document.getElementById('confettiContainer');
        const colors = ['#ff6b6b', '#4ecdc4', '#45b7d1', '#feca57', '#ff9ff3', '#96ceb4'];

        for (let i = 0; i < 100; i++) {
            setTimeout(() => {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.left = Math.random() * 100 + '%';
                confetti.style.animationDelay = Math.random() * 2 + 's';
                confetti.style.animationDuration = (Math.random() * 2 + 2) + 's';

                container.appendChild(confetti);

                setTimeout(() => {
                    confetti.remove();
                }, 4000);
            }, i * 30);
        }
    }

    endGame() {
        const spinBtn = document.getElementById('spinBtn');
        spinBtn.disabled = true;
        spinBtn.innerHTML = '<i class="fas fa-check" style="margin-right: 10px;"></i>COMPLETE';
        spinBtn.style.opacity = '0.3';

        const gameCompleteDiv = document.getElementById('gameCompleteMessage');
        gameCompleteDiv.className = 'game-complete';
        gameCompleteDiv.innerHTML = `
                🎉 SPIN COMPLETED! 🎉<br>
                <div style="font-size: 1.2rem; margin-top: 15px; color: #ffffff;">
                    Total Winners: ${this.totalSpins}<br>
                   
                </div>
                <br>
                <a href="${applicationUrl}" 
                style="
                        display: inline-block;
                        margin-top: 15px;
                        padding: 10px 20px;
                        font-size: 1rem;
                        color: #fff;
                        background-color: #750245;
                        border-radius: 8px;
                        text-decoration: none;
                        font-weight: bold;
                        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
                        transition: background 0.3s ease;
                "
                onmouseover="this.style.backgroundColor='#3bb9a6'"
                onmouseout="this.style.backgroundColor='#4ecdc4'">
                ⬅ Go Back
                </a>`;
    }
}

// Initialize the slot machine when page loads
document.addEventListener('DOMContentLoaded', () => {
    window.slotMachine = new SlotMachine();
});

// Enable audio context on click
document.addEventListener('click', function initAudio() {
    document.removeEventListener('click', initAudio);
});

</script>


</body>
</html>