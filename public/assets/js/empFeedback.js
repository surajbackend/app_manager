// error field
$('.feedErrorField_cls').click(function () {
    $('.feedErrorField').hide();
});

function showAndHideFeedErrorField() {
    $('.feedErrorField').show();

    setTimeout(function () {
        $('.feedErrorField').hide();
    }, 2000);
}

$(document).ready(function () {
    showAndHideFeedErrorField();
});


const feedBackActions = document.querySelectorAll('.feedBackColm');
feedBackActions.forEach(function (container, index) {
    const rangeInput = container.querySelector('.rateProgres');
    const inputBox = container.querySelector('.starCountBox_inpu');
    const starClr = container.querySelector('.starIconSvgRate');

    function updateStarColor(value) {
        if (value == 0) {
            starClr.style.fill = '#D4D4D4';
        } else if (value <= 1) {
            starClr.style.fill = '#FF4545';
        } else if (value <= 2) {
            starClr.style.fill = '#FFA534';
        } else if (value <= 3) {
            starClr.style.fill = '#FFE234';
        } else if (value <= 4) {
            starClr.style.fill = '#B7DD29';
        } else {
            starClr.style.fill = '#60AE00';
        }
    }

    function updateRangeBackgroundColor($rangeInput, value) {
        const max = parseFloat($rangeInput.attr('max'));
        const percentage = (value / max) * 100;

        let color;
        if (value == 0) {
            color = '#D4D4D4';
        } else if (value <= 1) {
            color = '#FF4545';
        } else if (value <= 2) {
            color = '#FFA534';
        } else if (value <= 3) {
            color = '#FFE234';
        } else if (value <= 4) {
            color = '#B7DD29';
        } else {
            color = '#60AE00';
        }

        // Set the background color gradient dynamically
        $rangeInput.css('background', `linear-gradient(to right, ${color} ${percentage}%, #f2f2f2 ${percentage}%)`);
    }

    // Set the background color for each range input
    $('.rateProgres').each(function () {
        const $this = $(this);
        const oldValue = parseFloat($this.val());
        updateRangeBackgroundColor($this, oldValue);
    });

    // Update range input background color on input change
    $('.rateProgres').on('input', function () {
        updateRangeBackgroundColor($(this), parseFloat($(this).val()));
    });

    rangeInput.addEventListener('input', function () {
        inputBox.value = rangeInput.value;
        updateStarColor(parseFloat(rangeInput.value));
        // changeRangeBackgroundColor(rangeInput);
    });


    inputBox.addEventListener("input", function () {
        let value = parseFloat(inputBox.value);
        if (value < 0) {
            inputBox.value = "0";
            value = 0;
        } else if (value > 5) {
            inputBox.value = "5";
            value = 5;
        }
        rangeInput.value = value;
        updateStarColor(value);
    });

});


// $(document).ready(function () {
//     // Store the old values
//     var oldValues = [];
//     $('.rateProgres').each(function () {
//         oldValues.push(parseFloat($(this).val()));
//     });

//     // Update overall rating and stars on input change
//     $('.rateProgres, .starCountBox_inpu').on('input', function () {
//         var total = 0;
//         $('.rateProgres').each(function (index) {
//             var value = parseFloat($(this).val());
//             total += value;
//             oldValues[index] = value; // Update old value
//         });
//         var average = total / 5;
//         $('#rating_over_sta_val').text(average.toFixed(1));

//         // Set overall star color based on the average
//         var overralStar = document.getElementById("overralStar");
//         if (average == 0) {
//             overralStar.style.fill = '#D4D4D4';
//         } else if (average <= 1) {
//             overralStar.style.fill = '#FF4545';
//         } else if (average <= 2) {
//             overralStar.style.fill = '#FFA534';
//         } else if (average <= 3) {
//             overralStar.style.fill = '#FFE234';
//         } else if (average <= 4) {
//             overralStar.style.fill = '#B7DD29';
//         } else {
//             overralStar.style.fill = '#60AE00';
//         }
//     });

//     // Set old values for range inputs
//     $('.rateProgres').each(function (index) {
//         $(this).val(oldValues[index]);
//     });

//     // Trigger input event to update overall rating and stars
//     $('.rateProgres').trigger('input');
// });

// lesMorFunction
$('.lesMorBtn').click(function () {
    $(this).parents('.revieBox').find('.reviewRatingDetails').toggleClass('reviewRatingDetails_act');
    $(this).parents('.revieBox').find(".lesMorBtn").html(function () {
        let temp = $(this).html();
        
        if (temp.includes("View Details")) {
            temp = temp.replace("View Details", "View Less");
        }else{
            temp = temp.replace("View Less","View Details");
        }

        return temp;
    });
});

if ($(window).width() <= 900) {
    $('.feedBackTabmob').click(function () {
        $('.feedBackTabmob').removeClass('feedBackTabmob_act');
        $(this).addClass('feedBackTabmob_act');
        $('.lastMonFeedback').find('.monOfFee').hide();

        if ($(this).is(':first-child')) {
            $('.currFeedLis').show();
            $('.lastMonFeedback').hide();
        } else if ($(this).is(':last-child')) {
            $('.currFeedLis').hide();
            $('.lastMonFeedback').show();
        }
    });
}