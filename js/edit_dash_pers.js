function enableRow(button) {
    let form = button.closest('form'); // Trouver le formulaire parent
    if (form) {
        // Sélectionner tous les éléments désactivés dans le formulaire
        let disabledElements = form.querySelectorAll('input[disabled], textarea[disabled]');
        
        disabledElements.forEach(element => {
            element.removeAttribute('disabled'); // Retirer l'attribut disabled
        });

        // Modifier le texte du bouton après activation des champs
        button.textContent = "Champs activés";
        button.disabled = true; // Désactiver le bouton après action
    }
}