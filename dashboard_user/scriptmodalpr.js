$(document).ready(function () {
    $('.btn-modifier').click(function () {
        const id_produit = $(this).data('id');

        $.ajax({
            url: 'get_produit_info.php',
            type: 'POST',
            data: { id_produit: id_produit },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    $('#modalIdProduit').val(response.id_produit);
                    $('#modalTitre').val(response.titre);
                    $('#modalDescription').val(response.description);
                    $('#modalPrix').val(response.prix);
                    $('#modalQuantite').val(response.quantite);
                    $('#modalUnite').val(response.unite);
                    $('#modalPoids').val(response.poids);
                    $('#modalUnitePoids').val(response.unite_poids);
                    $('#modalLongueur').val(response.longueur);
                    $('#modalLargeur').val(response.largeur);
                    $('#modalHauteur').val(response.hauteur);
                    $('#modalUniteDimension').val(response.unite_dimension);
                    $('#modalVille').val(response.ville);
                    $('#groupeSelect2').val(response.categorie);
                    $('#modalTypeArtisan').val(response.type_artisan);
                    $('#modalMatierPrem').val(response.matiere_premiere);
                    $('#modalTechnFabr').val(response.techniques_de_fabrication);
                    $('#modalUtilFinal').val(response.utilisation_finale);
                    $('#modalFonctionStyle').val(response.fonction_Motifs_et_styles);
                    $('#modalFinition').val(response.finitions_fonction_decorative_ou_pratique);
                    $('#modalTempsProd').val(response.temps_prod);
                    $('#modalNiveauTech').val(response.niveau_tech);
                    $('#modalSavoirFaire').val(response.savoir_faire);
                    $('#modalOrgnMater').val(response.orgn_mater);
                    // بعد استرجاع بيانات المنتج عبر AJAX:
                   // Ne pas vider le conteneur pour conserver les anciennes images
$('#modalImagesContainer').empty();

if (response.images && response.images.length > 0) {
    response.images.forEach(function (img) {
        const container = $('<div>').addClass('image-container mb-2');

        const oldImg = $('<img>')
            .attr('src', img.image_destination)
            .addClass('img-thumbnail mb-1')
            .css({ width: '100px', height: '100px', objectFit: 'cover' });

        const newInput = $('<input>')
            .attr('type', 'file')
            .attr('name', 'new_images[' + img.id_image + ']')
            .addClass('form-control');

        container.append(oldImg).append(newInput);
        $('#modalImagesContainer').append(container);
    });
} else {
    $('#modalImagesContainer').append('<p>Aucune image disponible</p>');
}

// Afficher le modal
$('#editProduitModal').modal('show');
                } else {
                    alert('Erreur lors de la récupération des informations du produit.');
                }
            },
        });
    }); 
});