
// Vérifier si la page a été redirigée avec un paramètre 'updated=true'
$(document).ready(function () {
    var urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('updated') && urlParams.get('updated') === 'true') {
        // Si 'updated=true', on actualise la page
        location.reload(); // Actualiser la page
    }
});