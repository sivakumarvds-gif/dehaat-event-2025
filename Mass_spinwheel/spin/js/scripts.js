jQuery(document).ready(function($){
	
	$('.easywheel').easyWheel({
			items: [
			{
				id      : 'a',
				name: "500 Points",
	            color: "rgb(0 147 69)",
	            message: "Awesome! You have won 500 points",
				win     : false
			},{
				id      : 'b',
				name: "100 Points",         
	            color: "rgb(235 0 139)",         
	            message: "Congratulations! You have won 100 points",
				win     : true
			},{
				 id      : 'c',
				 name: "50 Points",            
	             color: "rgb(37 169 224)",    
	             message: "Congratulations! You have won 50 points",
				win     : true
			},{
				id      : 'd',
				name: "25 Points",  
	            color: "rgb(101 45 144)",  
	            message: "Congratulations! You have won 25 points",
				win     : true
			},{
				id      : 'e',
				name: "Bad Luck",      
	            color: "rgb(235 28 36)",       
	            message: "Sorry ! better luck next time" ,  
				win     : true
			}
		],
	duration: 8000,
    rotates: 8,
    frame: 1,
    easing: "easyWheel",
    rotateCenter: true,
    type: "spin",
    markerAnimation: true,
    centerClass: 0,
    width: 400,
    fontSize: 13,
    textOffset: 6,
    letterSpacing: 0,
    textLine: "h",
    textArc: true,
    shadowOpacity: 0,
    sliceLineWidth: 0,
    outerLineWidth: 10,
    centerWidth: 0,
    centerLineWidth: 0,
    centerImageWidth: 0,
    textColor: "#fff",
    markerColor: "#CC3333",
    centerLineColor: "#424242",
    centerBackground: "#333333",
    sliceLineColor: "#424242",
    outerLineColor: "#0256a5",
    shadow: "#000",
    selectedSliceColor: "#333",
		random: true,
		button : '.spin-to-win',
		onStart: function(results, spinCount, now) {
			$('.spinner-message').css('color','#90A4AE');
			$('.spinner-message').html('Spinning...');
		},
		onComplete : function(results,count,now){
			
			$('.spinner-message').css('color',results.color).html(results.message);
			console.log(results,count,now);
		}
	});
});