
function enableRow(button) {
    let row = button.closest('tr'); // Trouver la ligne parente
    row.querySelectorAll('input.form-control, textarea.form-control, select.form-select').forEach(element => {
        element.removeAttribute('disabled'); // Activer les inputs et textareas de cette ligne uniquement
    });
}
