document.addEventListener("DOMContentLoaded", function() {

    const deleteForms = document.querySelectorAll(".delete-form");

    deleteForms.forEach(function(form) {
        form.addEventListener("submit", function(e) {
            const confirmation = confirm("Supprimer ce MOOC ?");
            if (!confirmation) {
                e.preventDefault();
            }
        });
    });

});


document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.js-confirm').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            const msg = btn.getAttribute('data-confirm') || 'Confirmer ?';
            if (!confirm(msg)) e.preventDefault();
        });
    });
});