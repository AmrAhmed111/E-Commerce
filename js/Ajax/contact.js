$(".formMessage").submit(function(e){
    e.preventDefault();

    var data = {};
    // Variable to validate data
    var isValid = true;

    // Each loop in elements => function CallBack
    $('.formMessage input, textarea').each(function(index, item){
        if($(item).val() != '') {
            data[$(item).attr('name')] = $(item).val();
            $(item).next('.error').remove();
        } else {
            isValid = false;
            $(item).next('.error').remove();
            $(item).after('<small class="error text-danger">This field is required</small>');
        }
    });

    // Submit data only if all fields are valid
    if(isValid) {
        $.post('functions/sendMessage.php', data, function(data){
            $('.newData').append(data);
            // Reset Form
            $('.formMessage input, textarea').val('');
        })
    }
});