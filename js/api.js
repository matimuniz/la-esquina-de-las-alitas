document.addEventListener('DOMContentLoaded', function () {
  const weatherContainer = document.getElementById('weatherContainer');
  const recipesContainer = document.getElementById('recipesContainer');

  if (weatherContainer) {
    fetch('api_clima.php')
      .then(response => response.json())
      .then(data => {
        weatherContainer.innerHTML = `
          <div class="weather-card text-center">
            <h5>Clima en Guayaquil</h5>
            <img src="https://openweathermap.org/img/wn/${data.icon}@2x.png" alt="Clima">
            <h2>${data.temp}°C</h2>
            <p>${data.description}</p>
          </div>
        `;
      })
      .catch(() => {
        weatherContainer.innerHTML = '<div class="weather-card text-center">No se pudo cargar el clima.</div>';
      });
  }

  if (recipesContainer) {
    fetch('api_comidas.php')
      .then(response => response.json())
      .then(data => {
        recipesContainer.innerHTML = '';
        (data.meals || []).slice(0, 4).forEach(function (meal) {
          const card = document.createElement('div');
          card.className = 'col-md-6 col-lg-3';
          card.innerHTML = `
            <div class="recipe-card text-center">
              <img src="${meal.strMealThumb}" alt="${meal.strMeal}" class="img-fluid rounded mb-2">
              <h6>${meal.strMeal}</h6>
            </div>
          `;
          recipesContainer.appendChild(card);
        });
      })
      .catch(() => {
        recipesContainer.innerHTML = '<div class="col-12 text-center">No se pudieron cargar las recetas.</div>';
      });
  }
});
