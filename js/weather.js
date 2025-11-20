// weather.js
document.addEventListener("DOMContentLoaded", () => {
    const apiKey = "SUA_API_KEY_AQUI"; 
    const city = "São Paulo";
    const weatherBox = document.getElementById("weather");

    if (!weatherBox) return; // se a tela não tiver o box, evita erro

    function carregarClima() {
        fetch(`https://api.openweathermap.org/data/2.5/weather?q=${city}&appid=${apiKey}&units=metric&lang=pt_br`)
            .then(response => response.json())
            .then(data => {
                if (data.cod !== 200) {
                    weatherBox.innerHTML = `
                        <div class="weather-error">
                            <p>Não foi possível carregar o clima.</p>
                        </div>
                    `;
                    return;
                }

                const temp = Math.round(data.main.temp);
                const desc = data.weather[0].description;
                const icon = data.weather[0].icon;

                weatherBox.innerHTML = `
                    <div class="weather-card">
                        <img src="https://openweathermap.org/img/wn/${icon}.png" alt="icon">
                        <div>
                            <h4>${city}</h4>
                            <p>${temp}°C • ${desc}</p>
                        </div>
                    </div>
                `;
            })
            .catch(() => {
                weatherBox.innerHTML = `
                    <div class="weather-error">
                        <p>Erro ao conectar com o serviço do clima.</p>
                    </div>
                `;
            });
    }

    carregarClima();
});
