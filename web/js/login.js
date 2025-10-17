$(document).ready(function () {
    var $form = $('#login-form');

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
                console.log(response); // Affichez la réponse complète dans la console
                $('#notification-banner').show(); // Afficher le bandeau
                $('#notification-message').text(response.message); // Mettre le message
                
            },
            error: function () {
                
            },
        });

        return false; // Empêcher l'envoi normal du formulaire
    });
});
