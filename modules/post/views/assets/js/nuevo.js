document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('form1');
    form.addEventListener('submit', function(event) {
        let isValid = true;
        const titulo = document.getElementById('titulo');
        const cuerpo = document.getElementById('cuerpo');

        // Clear previous errors
        clearErrors();

        if (titulo.value.trim() === '') {
            showError(titulo, "Debe introducir el titulo del post.");
            isValid = false;
        }

        if (cuerpo.value.trim() === '') {
            showError(cuerpo, "Debe introducir el cuerpo del post.");
            isValid = false;
        }

        if (!isValid) {
            event.preventDefault();
        }
    });
});

function clearErrors() {
    // Remove error messages
    const errors = document.querySelectorAll('.error-message');
    errors.forEach(error => error.remove());
}

function showError(field, message) {
    const error = document.createElement('div');
    error.className = 'error-message';
    error.textContent = message;
    field.parentNode.insertBefore(error, field.nextSibling);
}