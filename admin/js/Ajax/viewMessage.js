$('.modalbtn').click(function(){
    $(this).parent().prev().text('Read');

    $.post('functions/message/editMessage.php', {
        id : $(this).attr('data-id'),
    }, function(data){
        $('.spanNum').text(data);
    });
});