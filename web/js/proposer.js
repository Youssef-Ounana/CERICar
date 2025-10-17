$(document).ready(function () {
    var $form = $('#voyage-form');

    $form.on('beforeSubmit', function (event) {
        event.preventDefault();

        var data = $form.serialize();

        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function (response) {
                $('#notification-banner').show(); // Afficher le bandeau
                $('#notification-message').text(response.message); // Mettre le message
                alert('Proposition donne');
            },
            error: function () {
                $('#notification-banner').show();
                $('#notification-message').text('Une erreur est survenue. Veuillez réessayer.');
            },
        });

        return false;
    });
});
