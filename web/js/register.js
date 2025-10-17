$(document).ready(function () {
    var $form = $('#register-form');

    $form.on('beforeSubmit', function (event) {
        event.preventDefault(); 

        var data = $form.serialize(); // Sérialiser les données du formulaire

        // Envoi de la requête AJAX
        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function (response) {
                $('#notification-banner').show(); // Afficher le bandeau
                $('#notification-message').text(response.message); // Mettre le message
            },
            error: function () {
                $('#notification-banner').show();
                $('#notification-message').text('Une erreur est survenue. Veuillez réessayer.');
            },
        });

        return false; // Empêcher l'envoi normal du formulaire
    });
});
