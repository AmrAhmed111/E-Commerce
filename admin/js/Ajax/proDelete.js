// Product Delete
$(document).ready(function(){
    var id = null;
    var username = null;

    // Event ModalBtn
    $(".proDelete").click(function(){
        id = $(this).attr('data-id');
        username = $(this).attr('data-username');
        $(".usernamemodel").html(username);
    });

    // Event Confirm-Delete
    $(".confirm-delete").click(function(){
        $.ajax({
            url: 'functions/products/proDelete.php',
            type: 'POST',
            data: {id: id},
            success: function(response) {
                if (response === 'success') {
                    $('#pro_delete').modal('hide');
                    $('button[data-id="' + id + '"]').closest('tr').remove();
                } else {
                    alert('Error deleting admin.');
                }
            },
            error: function() {
                alert('Error deleting admin.');
            }
        });
    });
});

