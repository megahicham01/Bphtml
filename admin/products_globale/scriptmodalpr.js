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
                    $('#modalImage').attr('src', response.image);

                    // إظهار المودال
                    $('#modal_edit_imagepr').modal('show');
                } else {
                    alert("Erreur : " + response.message);
                }
            },
            error: function () {
                alert("Erreur lors de la récupération des données");
            }
        });
    });
});
