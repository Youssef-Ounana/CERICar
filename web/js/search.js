$(document).ready(function () {
    var $form = $('#voyage-search-form'); 

    if ($form.length) {
        $form.on('beforeSubmit', function (event) {
            event.preventDefault(); 

            var data = $form.serialize(); 

            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: data,
                dataType: 'json', 
                success: function (response) {
                    console.log('Response received:', response); 

                    // afficher banner
                    $('#notification-banner').show();
                    $('#notification-message').text(response.message);

                   
                    if (response.status === 'success') {
                        
                        if (response.resultType === 'direct' || response.resultType === 'deux') {
                            $('#direct').html(response.html.direct || ''); 
                        } else {
                            $('#direct').empty(); 
                        }

                        
                        if (response.resultType === 'corr' || response.resultType === 'deux') {
                            $('#correspondance').html(response.html.correspondance || ''); 
                        } else {
                            $('#correspondance').empty(); 
                        }
                        console.log('Boutons Réserver ajoutés dynamiquement');
                    } else {
                        
                        $('#direct').empty();
                        $('#correspondance').empty();
                    }
                },
                error: function (jqXHR, errMsg) {
                    console.error('Ajax error:', errMsg);
                    $('#notification-banner').show();
                    $('#notification-message').text('Une erreur est survenue lors de la recherche.');
                }
            });

            return false; 
        });
    } else {
        console.error('The form with ID #voyage-search-form does not exist.');
    }
});
