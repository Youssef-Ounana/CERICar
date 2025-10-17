$(document).on('click', '.reserver-btn', function () {
    var isGuest = $(this).data('guest');
    var voyageId = $(this).data('id');
    var nbVoyageurs = $(this).data('voyageurs');

    console.log('isGuest:', isGuest);
    console.log('voyageId:', voyageId); 
    console.log('nbVoyageurs:', nbVoyageurs);


    if (isGuest) {
        alert('vous devez etre connecter ');
        var currentUrl = window.location.href; // URL actuelle
        var loginUrl = '/~uapv2100334/Projet_CERICar/web/site/login?redirect=' + encodeURIComponent(currentUrl);
        window.location.href = loginUrl;
    } else {
        $.ajax({
            url: reserverUrl, // Utilisation de l'URL générée dynamiquement
            type: 'POST',
            data: {
                id: voyageId,
                nbVoyageurs: nbVoyageurs,
            },
            success: function (response) {
                $('#notification-banner').show();
                $('#notification-message').text(response.message);
                alert('reservation donne');
                console.log(response);
            },
            error: function (xhr) {
                console.error('Erreur AJAX:', xhr.responseText);
                alert('Une erreur est survenue. Veuillez réessayer.');
            },
        });
        
    }
});
