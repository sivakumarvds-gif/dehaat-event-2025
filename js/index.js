let selectedPrize = null;
let numberOfWinners=1;
// Load prizes when the page loads
$(document).ready(function() {
    loadPrizes();
    $(document).on('click','#nextSpin',function(e){
        location.reload();
    })
});

// Load prizes from server
function loadPrizes() {
    $.ajax({
        url: 'getprizelist.php',
        method: 'GET',
        async: true,
        dataType: 'json',
        success: function(data) {
            if (data.status === 'completed') {
                swal.fire({
                    icon:'info',
                    title:'Prizes Completed',
                    text: 'All prizes have been allocated.',
                })
            } else {
                $('#prizes-container').html('');
                data.prizes.forEach(prize => {
                    
                    let prizeCard='';
                    if(prize.isavailable=='available' && prize.error===''){
                         prizeCard=`<div class="col">
                        <div id="prizeCard_${prize.id}" class="cards" onclick="selectPrize(${prize.id}, '${prize.prize_name}', '${prize.prize_image}', '${prize.prize_type}')">
                        <img src="${prize.prize_image}" class="card-img-top" alt="Card Image">
                        <div class="card-bodys text-center">
                            <h5 class="card-title">${prize.prize_name}</h5>
                            <p class="card-text">Winner Count ${prize.items_allocatted_price} / ${prize.Number_of_prizes}</p>
                            
                        </div>
                        </div>`;
                    }else{
                         prizeCard=`<div class="col">
                        <div id="prizeCard_${prize.id}" class="card card-disabled disabled">
                        <img src="${prize.prize_image}" class="card-img-top" alt="Card Image">
                        <div class="card-body text-center">
                            <h5 class="card-title">${prize.prize_name}</h5>
                            <p class="card-text">Winner Count ${prize.items_allocatted_price} / ${prize.Number_of_prizes}</p>
                            
                        </div>
                        </div>`;
                    }
                    
                    $('#prizes-container').append(prizeCard);
                });
            }
        }
    });
}

function getPrizeUrl(prizeId) {
    let encoded = btoa(prizeId.toString())
        .replace(/=+$/, '')   // strip "=" padding
        .replace(/\+/g, '-')  // replace "+" with "-"
        .replace(/\//g, '_'); // replace "/" with "_"
    return encoded;
}
// Select a prize
function selectPrize(prizeId, prizeName, prizeImage, prize_type = 'normalprize') {
    // Handle Mega Prize - 1
    if (prize_type === 'megaprize' || prize_type === 'megaone' || prize_type === 'megatwo' ) {
        $.ajax({
            url: 'update_item.php',
            type: 'POST',
            data: { id: prizeId },
            success: function (response) {
                console.log(response);
                window.location.href = "Mass_spinwheel/?prizeid=" + getPrizeUrl(prizeId);
            },
            error: function (xhr, status, error) {
               $('#prizeCard_'+prizeId).removeClass('cards').addClass('card card-disabled disabled').removeAttr('onclick');
               swal.fire({
                    icon:'error',
                    title:'Prize Allocated',
                    text: 'This prize is already allocated. Please choose another prize.',
                });
            }
        });
        return;
    }
    // Handle Special Redirect
    if (prize_type === 'megathree' || prize_type === 'megafour') {
        
         $.ajax({
            url: 'update_item.php',
            type: 'POST',
            data: { id: prizeId },
            success: function (response) {
                console.log(response);

                 window.location.href = "vertical_spin_new/?prizeid=" + getPrizeUrl(prizeId);
            },
            error: function (xhr, status, error) {
               $('#prizeCard_'+prizeId).removeClass('cards').addClass('card card-disabled disabled').removeAttr('onclick');                 
               swal.fire({
                   icon:'error',
                   title:'Prize Allocated',
                   text: 'This prize is already allocated. Please choose another prize.',
               });
            }
        });
        return;
    }
    $.ajax({
            url: 'update_item.php',
            type: 'POST',
            async: true,
            data: { id: prizeId },
            success: function (response) {
                 // ✅ Set Selected Prize Info
                selectedPrize = {
                    id: prizeId,
                    name: prizeName,
                    image: prizeImage
                };

                $('#selectedprixeName').text(prizeName).addClass(prizeName);
                $('#selected_prize_imagesrc').attr('src', prizeImage);

                // Load participants based on prize ID
                loadParticipants(prizeId);
            },
            error: function (xhr, status, error) {
               $('#prizeCard_'+prizeId).removeClass('cards').addClass('card card-disabled disabled').removeAttr('onclick');                 
               swal.fire({
                   icon:'error',
                   title:'Prize Allocated',
                   text: 'This prize is already allocated. Please choose another prize.',
               });
            }
        });
   
}


// Load participants for selected prize
function loadParticipants(prizeId) {
    $.ajax({
        url: 'get_data.php',
        method: 'POST',
        data: { prize_id: prizeId },
        dataType: 'json',
        success: function(data) {
            $('#spinningul').html('');
            if(data.status=='success'){
                numberOfWinners=parseInt(data.noofWinners);
                if(numberOfWinners<=23){
                    $('#spinningul').css('display','none');
                }
                data.participants.forEach(participant => {
                    const participantCard = `<li class="actualParticipants" data-particeipantid="${participant.id}">${participant.tobe_display}</li>`;
                    $('#spinningul').append(participantCard);
                    
                });
                if(data.participants.length<200){
                    for (let index = data.participants.length; index < 200; index++) {
                        const participantCard = `<li class="dummyParticipants">Participant ${index}</li>`;
                        $('#spinningul').append(participantCard);
                    }
                }
                
                $('#luckydraw_page').css('display','block');
                $('#prize_list_page').css('display','none');
                showSpinsection(numberOfWinners,data.gifURL);
            }else{
                $('#spin_btn_start').css('display','none');
                swal.fire({
                    icon:'error',
                    title:data.title,
                    text: data.message,
                })
            }
        }
    });
}

// Spin and select winner
function spin() {
    const participants = $('.participant-card');
    let winnerIndex = Math.floor(Math.random() * participants.length);

    let interval = setInterval(() => {
        participants.removeClass('highlight');
        $(participants[winnerIndex]).addClass('highlight');
        winnerIndex = (winnerIndex + 1) % participants.length;
    }, 50);

    setTimeout(() => {
        clearInterval(interval);
        const winner = $(participants[winnerIndex]).text();
        $('#winner-name').text(winner);

        // Save winner details
        $.ajax({
            url: 'save_winner.php',
            method: 'POST',
            data: {
                prize_id: selectedPrize.id,
                participant_id: $(participants[winnerIndex]).data('id')
            },
            success: function() {
                $('#lucky-draw-section').addClass('hidden');
                $('#winner-section').removeClass('hidden');
            }
        });
    }, 1000);
}

const spinSound = new Audio('https://dehaat.info/spining.mp3');
const winSound = new Audio('https://dehaat.info/Game-Show-Winner.mp3');

$(document).on('click', '#spin_btn_start', function (e) {
    // Play the spinning sound
    //spinSound.play();
    $('#nextSpin').css('visibility','hidden');
    // Add spinning animation
    $('#spinningul').addClass('spinning_animation');

    // Hide the spin button
    $('.spin_btn').css('display', 'none');
    
    // Execute additional functions
    setTimeout(select_winner, 1000);
    // select_winner();
});

function select_winner(){
    var list_of_li=$('#spinningul li.actualParticipants');
    // //console.log(list_of_li);
    var part_list=[];
    // list_of_li.forEach(element => {
    //     part_list.push(element.html());
    // });
    for (let index = 0; index < list_of_li.length; index++) {
        const element = $(list_of_li[index])[0];
        part_list.push(element);
        
    }
    var max=part_list.length-1;
    var random_index=Math.round(Math.random()*max);
    // //console.log(random_index)
    // //console.log(part_list[random_index]);

    var winner_name=part_list[random_index];
    var winner_li="";
    var random_indexs= new Set();
    var winner_list_arr_new=[];
    // for(i=0;i<numberOfWinners;i++){
    //     random_index= Math.round(Math.random()*max)
    //     if(!random_indexs.includes(random_index)){
    //         random_indexs.push(random_index);
    //         winner_list_arr_new.push(part_list[random_index]);
    //     }else{
    //         i--;
    //     }
         
    //  }
    while (winner_list_arr_new.length < numberOfWinners) {
        let random_index = Math.floor(Math.random() * (max + 1)); // Use floor instead of round
    
        if (!random_indexs.has(random_index)) {
            random_indexs.add(random_index);
            winner_list_arr_new.push(part_list[random_index]);
        }
    }
     var winner_li=[];
     var winner_idARR=[];
    //  for(const li of list_of_li){
    //      // if($(li).html()==winner_name){
    //      if(winner_list_arr_new.includes($(li).html())){
    //          winner_idARR.push(li.getAttribute('data-particeipantid'));
    //          winner_li.push(li.outerHTML);
    //      }
    //  }
    for(let i=0;i<winner_list_arr_new.length;i++){
        // debugger;
         winner_idARR.push($(winner_list_arr_new[i])[0].dataset['particeipantid'])
         winner_li.push($(winner_list_arr_new[i])[0].outerHTML);
    }

    $('#spinningul').removeClass('spinning_animation');
     shuffleElements(list_of_li);

    $(winner_li).css('top','133px');
    // $('#winnermodal').modal('show')
    hideSpinsection();
    
    $('.winner_ul').html(winner_li);
    // $('.winner_ul,.con_header').css('display','block');
    if(winner_li.length<=2){
        $('.con_header').html('Click & Scratch');
        $('#multipleWinner_view').css('display','none');
            document.querySelectorAll('.scratchWinnerul li').forEach((li) => {
                
                const img = new Image();
                img.src = 'prizeimages/thumbnail.png';
              const scratchLayer = document.createElement('div');
            //   scratchLayer.html='click to scratch';
              scratchLayer.classList.add('scratch-layer');
            //   scratchLayer.style.background = "url('prizeimages/scratch-thumb-12.png')";
            //   scratchLayer.style.backgroundSize = "164px 162px"; 
            //   li.appendChild(scratchLayer);
            //   li.style.display = 'block';
              
              
              
              img.onload = () => {
                  scratchLayer.style.background = `url('${img.src}')`;
                  scratchLayer.style.backgroundSize = '164px 162px';
                  li.appendChild(scratchLayer);
                  li.style.display = 'block'; // Make the `li` visible after the image is loaded
                };
              li.style.display = 'none';
              scratchLayer.addEventListener('click', (e) => {
                // debugger;
                // debugger;
                // ${e.currentTarget.parentElement.textContent}
                let winnerName=e.currentTarget.parentElement.textContent;
                let currentTarget_element=e.currentTarget;
                swal.fire({
                  width: '800px',
                  allowOutsideClick: false,
                  allowEscapeKey: false,
                  html: `
                    <div class="winner_ul_swalscratch" >
                      <div class="winnername"><canvas class="scratch-layer-new" style="width:100%;height:100%"></canvas></div>
                      
                      
                    </div>
                  `,
                  didOpen: () => {
                      
                    const canvas = document.querySelector('.scratch-layer-new');
                    var ctx = canvas.getContext('2d');
                    const width = canvas.offsetWidth;
                    const height = canvas.offsetHeight;
                    var scratchImage  = new Image(); 
                    scratchImage.src = 'prizeimages/scratchcard.png'; 
                    // Set canvas dimensions to match the <li>
                    canvas.width = width;
                    canvas.height = height;
                    console.log(width,height)
                    // Draw the scratchable layer
                    scratchImage.onload = () => {
        // Draw the image as the scratchable area
         
        ctx.drawImage(scratchImage, 0, 0, width, height);
        $('.winnername').prepend(winnerName)
        let isDrawing = false;
        let totalPixels = width * height;
        let scratchedPixels = 0;

        const scratch = (e) => {
            const rect = canvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            ctx.globalCompositeOperation = 'destination-out'; // Remove the scratched area
            ctx.beginPath();
            ctx.arc(x, y, 50, 0, Math.PI * 2); // Circle radius = 50px
            ctx.fill();
        };

        const calculateScratchedArea = () => {
            const imageData = ctx.getImageData(0, 0, width, height);
            const pixels = imageData.data;
            scratchedPixels = 0;

            // Count transparent pixels (scratched area)
            for (let i = 3; i < pixels.length; i += 4) {
                if (pixels[i] === 0) {
                    scratchedPixels++;
                }
            }

            const scratchedPercentage = (scratchedPixels / totalPixels) * 100;
            return scratchedPercentage;
        };

        const checkScratchProgress = () => {
            const scratchedPercentage = calculateScratchedArea();
            console.log(scratchedPercentage);
            if (scratchedPercentage > 5) {
                 winSound.play();
                 $('.swal2-container.swal2-center.swal2-backdrop-show').css('background',"url(prizeimages/1034335_985ee.gif)")
                  canvas.style.display = 'none';
                currentTarget_element.style.display = 'none';
//                  var countHidden = $('.actualParticipants>.scratch-layer').filter(function () {
//     return $(this).is(':hidden'); // Checks for display: none or visibility: hidden
// }).length;

// Count elements with display: block
var countVisible = $('.actualParticipants>.scratch-layer').filter(function () {
    return $(this).is(':visible'); // Checks for display: block or visibility: visible
}).length;
if(countVisible===0){
    $('#nextSpin').css('visibility','visible');
}

// Log the counts
// console.log('Hidden count:', countHidden);
console.log('Visible count:', countVisible);
                // Reveal the entire name
                // canvas.style.display = 'none';
                // currentTarget_element.style.display = 'none';
            }
        };

        canvas.addEventListener('mousedown', () => {
            isDrawing = true;
        });

        canvas.addEventListener('mousemove', (e) => {
            if (isDrawing) {
                scratch(e);
                checkScratchProgress();
            }
        });

        canvas.addEventListener('mouseup', () => {
            isDrawing = false;
        });

        canvas.addEventListener('mouseleave', () => {
            isDrawing = false;
        });
    };
                  }
                })
              });
            });
            $('.con_header,#singleWinner_view').css('display','block');
              $('.winner_ul').css('display','flex');
        
    }else{
        $('.con_header').html('Congratulations Winners');
        $('#singleWinner_view').css('display','none');

       
      
        $('.winner_ul, .con_header, #multipleWinner_view').css('display', 'block');
        // $('#multipleWinner_view').css('background', 'url("prizeimages/BOX_BG.pngs")');
        $('#multipleWinner_view').css({
    'width': '100%',
    'height': '400px', // or whatever height you want
    'background-size': 'cover'
});
        
        $('#gif_section li').css({
            opacity: '0',
            transform: 'translateY(10px)',
            transition: 'opacity 0.5s ease, transform 0.5s ease'
        }).each(function(index) {
            setTimeout(() => {
                $(this).css({
                    opacity: '1',
                    transform: 'translateY(0)'
                });
                if(index===$('#gif_section li').length-1){
                    $('#nextSpin').css('visibility','visible');
                }
                // Check visibility and scroll if not visible
                if (!isElementInViewport(this)) {
                    this.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                }, index * 200);
        });
    }
    console.log(winner_li,winner_idARR)
    send_WinnerDetails(selectedPrize,winner_idARR)
    
    // send_winner_details(winner_name);
    // swal.fire({
    //     'html':' <ul style=" animation: blinking 1s infinite; color:white">'+winner_name+'</ul>',
    // }).then(function(){
    //     // end_current_even(4,winner_name);
    // })

    //console.log($(winner_li).position().top);
}

function shuffleElements($elements) {
	var i, index1, index2, temp_val;

	var count = $elements.length;
	var $parent = $elements.parent();
	var shuffled_array = [];


	// populate array of indexes
	for (i = 0; i < count; i++) {
		shuffled_array.push(i);
	}

	// shuffle indexes
	for (i = 0; i < count; i++) {
		index1 = (Math.random() * count) | 0;
		index2 = (Math.random() * count) | 0;

		temp_val = shuffled_array[index1];
		shuffled_array[index1] = shuffled_array[index2];
		shuffled_array[index2] = temp_val;
	}

	// apply random order to elements
	$elements.detach();
	for (i = 0; i < count; i++) {
		$parent.append( $elements.eq(shuffled_array[i]) );
	}
}

function showSpinsection(noofwinner=50,gifurl=''){
    // if(noofwinner<=13){
        if(gifurl!=''){
            $('#spinningul_image_forSingleWinner').attr('src',gifurl);
        }
        $('#spinningul_image_forSingleWinner').css('display','block');
        $('#spin_btn_start').html('Select Winner')
        $('.left_arrow,.right_arrow').css('display','none');
        $('#spinningul').css('display','none');
    // }else{
    //     $('#spinningul').css('display','block');
    // }
    
    
    $('#spin_btn_start').css('display','block');
    // $('.left_arrow .left_arrow').css('display','block');
    $('.winner_ul').html('');
         $('.winner_ul,.con_header,#singleWinner_view,#multipleWinner_view').css('display','none');

    // $('.winner_ul,.con_header').css('display','none');
}

function hideSpinsection(){
    $('#spinningul').css('display','none');
    $('#spinningul_image_forSingleWinner').css('display','none');
    $('#spin_btn_start').css('display','none');
    $('.left_arrow,.right_arrow').css('display','none');

}
function send_WinnerDetails(selectedPrize,winnerarr){
    if(winnerarr.length>2){
        $('#fullScreenDiv').css('display','block');
        winSound.play();
    }
    //  winSound.play();
    $.ajax({
        url: 'save_winner.php',
        method: 'POST',
        data: {
            prize_id: selectedPrize,
            participant_id: winnerarr
        },
        success: function() {
            // $('#lucky-draw-section').addClass('hidden');
            // $('#winner-section').removeClass('hidden');
        }
    });
}


// Function to check if an element is in the viewport
function isElementInViewport(el) {
    const rect = el.getBoundingClientRect();
    return (
        rect.top >= 0 &&
        rect.left >= 0 &&
        rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
        rect.right <= (window.innerWidth || document.documentElement.clientWidth)
    );
}