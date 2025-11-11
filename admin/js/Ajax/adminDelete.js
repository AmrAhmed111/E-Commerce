// AdminDelete
$(document).ready(function(){
    var id = null;
    var username = null;

    // Event ModalBtn
    $(".modalBtn").click(function(){
        id = $(this).attr('data-id');
        username = $(this).attr('data-username');
        $(".usrnamemodel").html(username);
    });
    
    // Event Confirm-Delete
    $(".confirm-delete").click(function(){
        $.ajax({
            url: 'functions/adminDelete.php',
            type: 'POST',
            data: {id: id},
            success: function(response) {
                if (response === 'success') {
                    $('#delete_modal').modal('hide');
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