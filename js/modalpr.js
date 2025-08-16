
$(document).ready(function() {
    $('.btn-contacter').click(function() {
        const id_produit = $(this).data('id');

        $.ajax({
            url: 'get_produit_info.php',
            type: 'POST',
            data: { id_produit: id_produit },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    $('#modalTitre').text(response.titre);
                    $('#modalNom').text(response.nom_vendeur);
                    $('#modalTele').text(response.tele);
                    $('#modalPrix').text(response.prix);
                    $('#modalImage').attr('src', '../admin/products_globale/' + response.image);
                    
                    // تحديث رابط واتساب
                    // صيغة الرابط: https://wa.me/رقم_الهاتف?text=رسالة_مبدئية
                    let phone = response.tele.replace(/\D/g,''); // نحذف أي حروف أو رموز من رقم الهاتف
                    // إذا رقم الهاتف لا يبدأ بـ 212، نضيفها
                    if (!phone.startsWith('212')) {
                        phone = '212' + phone;
                    }
                    let message = `Bonjour ${response.nom_vendeur}, je suis intéressé par votre produit "${response.titre}".`;
                    let whatsappUrl = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
                    $('#modalWhatsappBtn').attr('href', whatsappUrl);
                } else {
                    alert("Erreur : " + response.message);
                }
            },
            error: function() {
                alert("Erreur lors de la récupération des données");
            }
        });
    });
});
