function actualizarCarrito() {
  const cartCount = document.querySelector('.cart-btn span');
  if (!cartCount) return;

  fetch('api_comidas.php?action=cart_count')
    .then(response => response.json())
    .then(data => {
      cartCount.textContent = data.count || 0;
    })
    .catch(() => {
      console.warn('No se pudo actualizar el carrito.');
    });
}

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-action="add-to-cart"]').forEach(function (button) {
    button.addEventListener('click', function () {
      const id = this.dataset.id;
      const cantidad = 1;

      fetch('php/agregar_producto.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${encodeURIComponent(id)}&cantidad=${encodeURIComponent(cantidad)}`
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            actualizarCarrito();
            alert(data.message);
          } else {
            alert(data.message || 'No se pudo agregar el producto.');
          }
        })
        .catch(() => alert('Ocurrió un error al agregar el producto.'));
    });
  });
});
