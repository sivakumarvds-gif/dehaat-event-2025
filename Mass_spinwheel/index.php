<?php
session_start();
require __DIR__ . '/../serverconfig/checkuserloginsession.php';  
?>

<!DOCTYPE html>
<html lang="en">
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Spinning Wheel</title>
	<link rel="stylesheet" href="spin/css/reset.css"> <!-- CSS reset -->
	<link rel="stylesheet" href="spin/css/easywheel.css"> <!-- Resource style -->
	<link rel="stylesheet" href="spin/css/styles.css"> <!-- Resource style -->
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
	<!-- <script src="spin/js/jquery.min.js"></script> -->
	<script src="spin/js/jquery.easing.1.3.js"></script>
	<script src="spin/js/jquery.easywheel.min.js"></script>
<style>
        ul .active{
            display: block;
        }

        ul .inactive{
            display: none;
        }
        body.bg {
        background-image: url(../product_images_new/01-Bajra-Event-Web-Banner-W-1600-x-H-900-px-02-1.jpg);
            height: 100%;
        
            background-repeat: no-repeat;
            background-size: cover;
            overflow: hidden;
        }
        .modal-content {

            background: linear-gradient(to right, #08425d, #063f59);
        }
        .spinner-message {
            color: #fff !important;
        }
        .winner_list ol li {
            color: #fff;
            font-size: 25px;
            text-align: center;
        }
        .btn-default {
            color: #bc1115;
            background-color: #fcfcfc;
            border-color: #ffffff;
            font-weight: bold;
        }
        @media (min-width: 992px) {
            .modal-lg {
                width: 400px;
            }
        }
        @media (min-width:481px) and (orientation:landscape) {
        #over img {
        margin-left: auto;
        margin-right: auto;
        max-width:100%;
        max-height:100%;
        display: block;
        bottom: 34px;
        position: relative;
        
        }
        }
        @media only screen and (min-width: 1700px) {
        #over img {

            top: 44px !important;
        
        }
        }

        .easyWheel .eWheel>.eWheel-txt-wrap>.eWheel-txt>div {
        
            padding-right: 2% !important;
        }
        .eWheel-center img {
            width: 18% !important;
        }
        @media (max-width:600px) and (orientation:portrait) {
            #over img {
                bottom: 21px;
            position: relative;
            max-width: 290px;
            display: block;
            margin-left: auto;
            margin-right: auto;

            
            }
            .easyWheel{
                margin-left: auto;
                margin-right: auto;
                max-width: 250px;
                display: block;
            margin-left: auto;
            margin-right: auto 
            }
            .text-center{
                bottom:5%;
            }
            
            
        }
        @media (max-width:560px) and (orientation:landscape) {
        #over img {
        display: none;
        }
        .easyWheel{
            display: none;
        }
        } 

        .spinner-message {
            text-align: center;
            font-size: 20px;
        }

        ol, ul {
            list-style: show!important;
            padding: 20px;
        }
        .winner_list ol li {
            font-size: 24px;
            color: #000;
        }
        .modal-body h4 {
            color: #0f5b85;
        }
        .btn-default {
            color: #333;
            background-color: #fff;
            border-color: #ccc;
        }
        .btn-default {
            color: #fff;
            background-color: #ca2128;
            border-color: #ca2128;
        }

        .btn-default:hover {
            color: #ffffff;
            background-color: #126fa3;
            border-color: #126fa3;
        }
        .modal-header {
            display: none;
        }
        .modal-body h4 {
            text-align: center;
            color: #fff;
        }
        .modal-footer .btn-default {
            color: #fff;
            background-color: #000;
            border-color: #000;
        }
        .winner_list h6 {
            font-size: 22px;
            text-align: center;
            color: #fff;
            /* display: flex
        ; */
            /* justify-content: center; */
            /* align-items: center; */
            padding-top: 0px;
        }
        .modal-body h4 {
            text-align: center;
            color: #fff;
            font-size: 24px;
        }
        .modal-dialog.modal-lg {
            margin-top: 120px;
        }
        .modal-content {
            background: linear-gradient(to right, #08425d, #063f59);
            background: linear-gradient(145deg, #2d3748, #1a202c);
            border-radius: 25px;
            padding: 10px;
            text-align: center;
            color: #feca57;
            font-size: 1.5rem;
            font-weight: 900;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.1), 0 0 30px rgba(254, 202, 87, 0.3);
            border: 2px solid rgba(254, 202, 87, 0.5);
            max-width: 400px;
            animation: popupBounce 0.8s ease-out;
        }
        .modal-content {

            background: linear-gradient(145deg, #f1c579, #c98f54);}
            img.jack_logo {
            width: 150px;
            margin-bottom: 20px;
        }
        .rightsideprize img{
        width: 250px !important;
        }
        .rightsideprize h6 {
            font-size: 36px;
            color: #000000;
            
        }

        .rightsideprize h6 {
            font-size: 36px;
            color: #000000;
            padding-left: 49px;
            padding-top: 20px;
        }
        .rightsideprize {
            position: absolute;
            width: 450px;
            right: 4%;
            top: 29%;
        }
        @media only screen and (min-width: 1700px) {
        .eWheel-wrapper {
            position: relative;
            top: 80px;
        }
        .rightsideprize {
            position: absolute;
        width: 450px;
            right: 14%;
            top: 23%;
        }
        .rightsideprize img{
        width: 400px !important;
        }
        }
        .winner_list li {
            padding-bottom: 10px;
            font-size: 18px;
            line-height: 29px;
            /* border: 1px solid #49443b; */
            border: 1px solid #eab65d;
            padding: 13px;
            color: #fff;
            text-shadow: none;
            background: #ca2128;
        }
        #prizeName{
            color:white;
        }
        @media only screen and (min-width: 1440px) {
        
        body.bg {
    
    height: 100%;
    background-repeat: no-repeat;
    background-size: 100% 100%;
    overflow: hidden;
    min-height: 100vh;
    overflow-y: scroll;
}
}
.rightsideprize img {
    width: 460px !important;
}
 @media only screen and (min-width: 1600px) {
.rightsideprize img {
    width: 560px !important;
}
}
</style>


</head>
<body style="color:rgb(144, 164, 174)" class="bg">

 <div id="over" style="position:absolute; width:100%; height:100%">
  <img src="assets/dhaats_spin_outer.png" alt=""/>
</div> 
<div class="easywheel  spin-to-win" style="display: block;"></div>
<br><br><br><br><br><br>
<div class="text-center">
    <div class="rightsideprize">
    <div id="prizeImage">
       
    </div>
    <h6 id="prizeName"></h6>
    </div>
<!--<center><div class="winner_list" style="display:none"></div>	</center>
<div class="spinner-message" style="width: 400px; max-width: 100%; margin: 10px auto;padding: 20px;font-family:arial;font-weight: bold;">&nbsp;
	<a href="index.html" class="form-control btn btn_sect">Start Again</a>
</div>-->
</div>
<div class="modal fade" id="myModal" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Winner List</h4>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-12">
                 
                    <div class="spinner-message" style="width: 400px; max-width: 100%; margin: 10px auto;padding: 20px;font-family:arial;font-weight: bold;">&nbsp;</div>
                    
                </div>
                     <div class="col-md-12" id="winnerdiv_section">
<img src="assets/Jackpot_winner.png" class="jack_logo">
                    <div class="winner_list" style="display:none;heght:500px;"></div>
                     </div>
        </div>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal" id="next_spin">Go Back</button>
        <button type="button" id="nextSpinbtn" class="btn btn-primary" style="display: none;" onclick="location.reload();">
            Next Spin
        </button>
          <!--<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
        </div>
      </div>
    </div>
  </div>
  
<div class="modal fade" id="infoModal"  role="dialog" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Information</h4>
        </div>
        <div class="modal-body" id="errorModelbody" style="font-size:20px;color:#fff;text-align:center;">
            
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
        </div>
    </div>
</div>
<script>
// --- Main logic ---
let rawPrizeId = new URLSearchParams(window.location.search).get('prizeid');
let prizeId = rawPrizeId ? decodePrizeId(rawPrizeId) : null;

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


jQuery(document).ready(function($){
    var spin_count=0;
    var spin_status=1;
    // $('#myModal').modal('toggle');
const spinSound = new Audio('https://dehaat.info/spining_new.mp3');
$('#infoModal').on('hidden.bs.modal', function () {
    window.location.href = "../";  // or "Khuraak.html" depending on your route
});
function get_prize_list(){
$('.spinner-message').html('<a href="index.html" class="form-control btn btn_sect">Start Again</a>');
$('.winner_list').css('display','none');
 $.ajax({
 	'url':'php/ajax.php',
 	'method':'GET',
 	'data':{'function':'get_prizes','prize_id':prizeId},
 	'success':function(res){
 		res=JSON.parse(res);
        let selectedPrize = res.prices.find(p => p.id == prizeId);
        if (selectedPrize) {
            setSelectedPrize(selectedPrize);
        } else {
            $('#errorModelbody').html('Selected prize not found');
            $('#infoModal').modal('toggle');
            return;
        }
 		show_spin_wheel(res.prices);
 		res=res.part_list;
 	  	var list='<ul id="part_list_ani" style="list-style-type: none;">';
        for (var i = 0; i < res.length; i++) {
            // $('.winner_list').css('color','red').html(res[i]['DNAME']);
            if (i==0) {
                list+='<li style="color:black;" class="active">'+res[i]['DNAME']+'</li>';	
            }else{
                list+='<li style="color:black;" class="inactive">'+res[i]['DNAME']+'</li>';	
            }
            
        }
        list+='</ul>';
        $('.winner_list').html(list);
 	}
 })
}
get_prize_list();
function setSelectedPrize(prize){
    $('#prizeImage').html(`<img src="../${prize.img}" alt="${prize.Prize_Name_title}" width="100%">`);
    $('#prizeName').text(prize.Prize_Name_title);
}

function show_spin_wheel(items){
    	var selection_array=[];
    	for (var i = 0; i < items.length; i++) {
    		if (items[i]['no_available_price']>items[i]['no_allocatted_price'] && prizeId==items[i]['id']) {
    			selection_array.push(items[i]['id']);
    		}
    		

    	}
    	if(selection_array.length==0){
        	
        	$('#errorModelbody').html('All Prizes are Distributed');
            $('#infoModal').modal('toggle');
        	return false;
        }

    	// console.log(Math.floor(Math.random()*selection_array.length));

    	// console.log(selection_array);

	$('.easywheel').easyWheel({

		items: items,
		duration:8000,rotates:8,frame:1,easing:"easyWheel",rotateCenter:false,type:"spin",markerAnimation:false,centerClass:0,width:380,fontSize:16,textOffset:10,letterSpacing:1,textLine:"v",textArc:true,shadowOpacity:0,sliceLineWidth:0,outerLineWidth:0,centerWidth:5,centerLineWidth:5,centerImageWidth:22,textColor:"rgb(252, 254, 255)",markerColor:"rgb(253, 255, 255)",centerLineColor:"rgb(236, 240, 241)",centerBackground:"rgb(41, 128, 185)",sliceLineColor:"rgb(241, 196, 15)",outerLineColor:"#f00a0argb(255, 255,",shadow:"rgb(189, 195, 199)",selectedSliceColor:"rgb(127, 140, 141)",random:true,
		selector:'id',
		selected:selection_array[Math.floor(Math.random()*selection_array.length)],	   
		button : '.spin-to-win',
		onStart: function(results, spinCount, now) {
			$('.spinner-message').css('color','#90A4AE');
 			$('.spinner-message').html('Spinning...');
 			spinSound.play();
    	},
    	
 	    // selector:'name',
        // selected:['SORRY'],
		onComplete : function(results,count,now){
		    
			console.log(results,count,now);
            results.img=`<img src="../${results.img}" alt="${results.message}" width="100%" />`;
			var r=results.img+"</br></br>"+results.message;
			$('.spinner-message').css('color',results.color).html(r);
			$('.winner_list').html('');
			$('.winner_list').css('display','block');
		    if(parseInt(results.no_available_price)<=parseInt(results.no_allocatted_price)){
                $('#errorModelbody').html('All Prizes are Distributed');
                $('#infoModal').modal('toggle');
                return false;
            }
            if(parseInt(results.no_available_price)>parseInt(results.no_allocatted_price)+1){
                $('#nextSpinbtn').show();
            }
			
			get_winner_list(results.id);
		}
	});
}


function get_winner_list(prize_id){
    const winSound = new Audio('https://dehaat.info/Congratulations.mp3');

	$.ajax({
		'url':'php/ajax.php',
		'method':'POST',
		'data':{'function':'get_winner_list','price_id':prize_id},
		'success':function(res){
			res=JSON.parse(res);
			// console.log(res)
			var view='<h6 style="list-style-type:none">';
	      	var total = 0;

            var b=1;
			for (var i = 0; i < res.length; i++) {
				view+='<li>'+res[i]['DNAME']+'</li>';
				total += b;

			}
	    
	        
			view+='</h6>';
			setTimeout(function(){
			   $('#myModal').modal('toggle');
				$('.winner_list').html(view);
				$('#myModal').css('background',"url('assets/images/1034335_985ee.gif')");
				$('#myModal').css('background-repeat',"repeat");
				$('.modal-body').css('background-repeat',"repeat");
			},100);
		},
        error: function(xhr, status, error) {
            if(xhr.status === 400) {
                let err = JSON.parse(xhr.responseText);
                $('#errorModelbody').html(err.message || 'An error occurred');
            } else {
                $('#errorModelbody').html('An unexpected error occurred. Please try again later.');
            }
            $('#infoModal').modal('toggle');
            // $('.winner_list').html('<p class="text-danger">Error fetching winner list. Please try again later.</p>');
            console.error('AJAX Error: ' + status + error);
        }
	});
}
$(document).on('click', '#next_spin', function() {
    // get_prize_list();
    window.location.href = "../";  // or "Khuraak.html" depending on your route
})
/*$(document).on('click','#next_spin',function(){
   // get_prize_list();
   window.location.reload();
    
})*/
});

</script>
</body>
</html>

