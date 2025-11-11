// Add Admin
$(document).on('submit', '#adminSave', function(e) {
    e.preventDefault();

    $('.errors').text('');

    var formData = new FormData(this);
    formData.append('save_admin', true);

    $.ajax({
        type: 'POST',
        url: 'functions/adminAdd.php',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            
            // var res = jQuery.parseJSON(response);
            var res = JSON.parse(response);

            if(res.status == 422) {
                $.each(res.message, function(key, value) {
                    $('#' + key).next('.errors').text(value);
                });
            } else if(res.status == 200) {
                // Hide modal and reset form
                $('#add_modal').modal('hide');
                $('#adminSave')[0].reset();

                // Show success message
                alertify.set('notifier', 'position', 'top-center');
                alertify.success(res.message);

                // Refresh table content
                $('#myTable').load(location.href + " #myTable > ");
            }
        }
    });
});

// Clear errors when the modal is closed
$(document).ready(function() {
    // hidden.bs.modal => event in Bootstrap
    $('#add_modal').on('hidden.bs.modal', function () {
        // Clear error messages
        $('.errors').text('');
        // Optionally reset the form inputs
        $('#adminSave')[0].reset();
    });
});