$(document).ready(function() {
    var rating_data = 0;

    // Show Modal
    $('#add_review').click(function(){
        $('#review_modal').modal('show');
    })

    // Mouse Enter in Stars => background (text-warning)
    $('.submit_star').mouseenter(function(){
        var rating = $(this).attr('data-rating');
        
        reset_background();

        for(var count = 1 ; count <= rating ; count++) {
            $('#submit_star_'+count).addClass('text-warning');
        }
    });

    // Reset background (light-start)
    function reset_background() {
        for(var count = 1 ; count <= 5 ; count++) {
            $('#submit_star_'+count).addClass('star-light');
            $('#submit_star_'+count).removeClass('text-warning');
        }
    }

    // Mouse Leave in Stars => reset background
    $('.submit_star').mouseleave(function(){
        reset_background();

        for(var count = 1; count <= rating_data ; count++) {
            $('#submit_star_'+count).removeClass('star-light');
            $('#submit_star_'+count).addClass('text-warning');
        }
    });

    // Update rating_data From 0 To (data-rating)
    $('.submit_star').click(function(){
        rating_data = $(this).attr('data-rating');
    });

    // Button => Save Review
    $('#save_review').click(function(){
        var user_name = $('#user_name').val();
        var user_review = $('#user_review').val();

        // Send Alert IF ALL Inputs is Empty
        if(user_name == '' || user_review == '') {
            alert('Please Fill Both Field');
            return false;
        } else {
            $.ajax({
                type: 'POST',
                url: 'functions/submitRating.php',
                data: {
                    rating_data: rating_data,
                    user_name: user_name,
                    user_review: user_review
                },
                success: function(response) {
                    $('#review_modal').modal('hide');

                    //Call Function Load Rating Data
                    load_rating_data(); 

                    // Show success message
                    alertify.set('notifier', 'position', 'top-center');
                    alertify.success(response);
                }
            });
        }
    });

    // Call Function
    load_rating_data();

    // Load Rating Data
    function load_rating_data() {
        $.ajax({
            type: 'POST',
            url: 'functions/submitRating.php',
            data: {action: 'load_data'},
            dataType: 'JSON',
            success: function(res) {
                $('#average_rating').text(res.average_rating);
                $('#total_review').text(res.total_review);

                var count_star = 0;

                // Main Stars
                $('.main_star').each(function(){
                    count_star++;
                    if(Math.ceil(res.average_rating) >= count_star)
                    {
                        $(this).addClass('text-warning');
                        $(this).addClass('star-light');
                    }
                });

                // Every star alone

                // Five
                $('#total_five_star_review').text(res.five_star_review);

                // Four
                $('#total_four_star_review').text(res.four_star_review);

                // Three
                $('#total_three_star_review').text(res.three_star_review);

                // Two
                $('#total_two_star_review').text(res.two_star_review);

                // One
                $('#total_one_star_review').text(res.one_star_review);

                // Progress Bar

                // Five
                $('#five_star_progress').css('width', (res.five_star_review/res.total_review) * 79 + '%');

                // Four
                $('#four_star_progress').css('width', (res.four_star_review/res.total_review) * 79 + '%');

                // Three
                $('#three_star_progress').css('width', (res.three_star_review/res.total_review) * 79 + '%');

                // Two
                $('#two_star_progress').css('width', (res.two_star_review/res.total_review) * 79 + '%');

                // One
                $('#one_star_progress').css('width', (res.one_star_review/res.total_review) * 79 + '%');

                if(res.review_data.length > 0) {
                    var html = '';

                    for(var count = 0; count < res.review_data.length ; count++) {
                        html += '<div class="row mb-3">';

                        html += '<div class="col-sm-1"><div class="rounded-circle bg-danger text-white pt-2 pb-2"><h3 class="text-center">'+res.review_data[count].user_name.charAt(0)+'</h3></div></div>';

                        html += '<div class="col-sm-11">';

                        html += '<div class="card">';

                        html += '<div class="card-header"><b>'+res.review_data[count].user_name+'</b></div>';

                        html += '<div class="card-body">';

                        for(var star = 1; star <= 5; star++)
                        {
                            var class_name = '';

                            if(res.review_data[count].rating >= star)
                            {
                                class_name = 'text-warning';
                            }
                            else
                            {
                                class_name = 'lightStar';
                            }

                            html += '<i class="fas fa-star '+class_name+' mr-1"></i>';
                        }

                        html += '<br/>';

                        html += res.review_data[count].user_review;

                        html += '</div>';

                        html += '<div class="card-footer text-right">On '+res.review_data[count].date+'</div>';

                        html += '</div>';

                        html += '</div>';

                        html += '</div>';
                    }

                    $('#review_content').html(html);
                }
            }
        })
    }
});