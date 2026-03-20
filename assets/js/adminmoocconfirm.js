document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.js-confirm-delete').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            const msg = btn.getAttribute('data-confirm') || 'Confirmer la suppression ?';
            if (!confirm(msg)) e.preventDefault();
        });
    });
});