const searchForm = document.getElementById("search-form");
const cityInput = document.getElementById("city-input");
const searchButton = document.getElementById("search-button");
const statusMessage = document.getElementById("status");
const weatherSection = document.getElementById("weather-section");

const weatherCodes = {
  0: ["Clear sky", "☀️"],
  1: ["Mainly clear", "🌤️"],
  2: ["Partly cloudy", "⛅"],
  3: ["Overcast", "☁️"],
  45: ["Foggy", "🌫️"],
  48: ["Foggy", "🌫️"],
  51: ["Light drizzle", "🌦️"],
  53: ["Drizzle", "🌦️"],
  55: ["Heavy drizzle", "🌧️"],
  56: ["Freezing drizzle", "🌧️"],
  57: ["Freezing drizzle", "🌧️"],
  61: ["Light rain", "🌦️"],
  63: ["Rain", "🌧️"],
  65: ["Heavy rain", "🌧️"],
  66: ["Freezing rain", "🌧️"],
  67: ["Freezing rain", "🌧️"],
  71: ["Light snow", "🌨️"],
  73: ["Snow", "🌨️"],
  75: ["Heavy snow", "❄️"],
  77: ["Snow grains", "❄️"],
  80: ["Rain showers", "🌦️"],
  81: ["Rain showers", "🌧️"],
  82: ["Heavy rain showers", "🌧️"],
  85: ["Snow showers", "🌨️"],
  86: ["Heavy snow showers", "❄️"],
  95: ["Thunderstorm", "⛈️"],
  96: ["Thunderstorm with hail", "⛈️"],
  99: ["Thunderstorm with hail", "⛈️"],
};

function getWeatherInfo(code) {
  return weatherCodes[code] || ["Weather unavailable", "🌤️"];
}

function showStatus(message, isError = false) {
  statusMessage.textContent = message;
  statusMessage.style.color = isError ? "#a33b55" : "";
}

function formatDate(dateString, options = {}) {
  return new Date(`${dateString}T12:00:00`).toLocaleDateString(
    "en-IN",
    options,
  );
}

async function getWeather(city) {
  searchButton.disabled = true;
  searchButton.textContent = "Finding your sky...";
  weatherSection.hidden = true;
  showStatus("Looking up the sky above " + city + " ✨");

  try {
    const geoResponse = await fetch(
      `https://geocoding-api.open-meteo.com/v1/search?name=${encodeURIComponent(city)}&count=1&language=en&format=json`,
    );

    if (!geoResponse.ok) {
      throw new Error("Unable to search for that city right now.");
    }

    const geoData = await geoResponse.json();
    const place = geoData.results?.[0];

    if (!place) {
      throw new Error("We couldn't find that city. Try another name!");
    }

    const weatherUrl =
      "https://api.open-meteo.com/v1/forecast" +
      `?latitude=${place.latitude}` +
      `&longitude=${place.longitude}` +
      "&current=temperature_2m,relative_humidity_2m,apparent_temperature,is_day,weather_code,wind_speed_10m,cloud_cover" +
      "&daily=weather_code,temperature_2m_max,temperature_2m_min" +
      "&timezone=auto&forecast_days=5";

    const weatherResponse = await fetch(weatherUrl);

    if (!weatherResponse.ok) {
      throw new Error("Weather data is temporarily unavailable.");
    }

    const data = await weatherResponse.json();
    displayWeather(place, data);
    showStatus(`Here's your sky update for ${place.name} ✨`);
  } catch (error) {
    showStatus(
      error.message || "Something went wrong. Please try again.",
      true,
    );
  } finally {
    searchButton.disabled = false;
    searchButton.textContent = "Find my sky ✨";
  }
}

function displayWeather(place, data) {
  const current = data.current;
  const daily = data.daily;
  const [description, emoji] = getWeatherInfo(current.weather_code);

  document.getElementById("weather-city").textContent =
    `${place.name}${place.admin1 ? ", " + place.admin1 : ""}`;

  document.getElementById("weather-date").textContent = formatDate(
    current.time.split("T")[0],
    {
      weekday: "long",
      day: "numeric",
      month: "long",
    },
  );

  document.getElementById("weather-emoji").textContent = emoji;
  document.getElementById("weather-description").textContent = description;

  document.getElementById("temperature-value").textContent = Math.round(
    current.temperature_2m,
  );

  document.getElementById("feels-like").textContent = Math.round(
    current.apparent_temperature,
  );

  document.getElementById("humidity-value").textContent =
    `${current.relative_humidity_2m}%`;

  document.getElementById("wind-value").textContent =
    `${Math.round(current.wind_speed_10m)} km/h`;

  document.getElementById("feels-detail").textContent =
    `Feels like ${Math.round(current.apparent_temperature)}°C`;

  document.getElementById("cloud-value").textContent =
    `${current.cloud_cover}%`;

  const forecastGrid = document.getElementById("forecast-grid");
  forecastGrid.replaceChildren();

  daily.time.forEach((date, index) => {
    const [forecastDescription, forecastEmoji] = getWeatherInfo(
      daily.weather_code[index],
    );

    const card = document.createElement("article");
    card.className = "forecast-card";

    const day = document.createElement("p");
    day.textContent =
      index === 0 ? "Today" : formatDate(date, { weekday: "short" });

    const icon = document.createElement("span");
    icon.className = "forecast-emoji";
    icon.textContent = forecastEmoji;
    icon.setAttribute("aria-label", forecastDescription);

    const descriptionText = document.createElement("p");
    descriptionText.textContent = forecastDescription;

    const temperatures = document.createElement("p");
    temperatures.className = "forecast-temperatures";
    temperatures.textContent =
      `${Math.round(daily.temperature_2m_max[index])}° / ` +
      `${Math.round(daily.temperature_2m_min[index])}°`;

    card.append(day, icon, descriptionText, temperatures);
    forecastGrid.appendChild(card);
  });

  weatherSection.hidden = false;
}

searchForm.addEventListener("submit", (event) => {
  event.preventDefault();

  const city = cityInput.value.trim();

  if (!city) {
    showStatus("Enter a city name to discover its sky! ☁️", true);
    cityInput.focus();
    return;
  }

  getWeather(city);
});

getWeather("Bengaluru");
