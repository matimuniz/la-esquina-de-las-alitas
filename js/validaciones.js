document.addEventListener('DOMContentLoaded', function () {
  const forms = document.querySelectorAll('form[data-validate="true"]');

  forms.forEach(function (form) {
    form.addEventListener('submit', function (e) {
      let valid = true;

      form.querySelectorAll('[required]').forEach(function (field) {
        if (!field.value.trim()) {
          valid = false;
          field.classList.add('is-invalid');
        } else {
          field.classList.remove('is-invalid');
        }
      });

      if (!valid) {
        e.preventDefault();
        alert('Por favor completa todos los campos obligatorios.');
      }
    });
  });
});
