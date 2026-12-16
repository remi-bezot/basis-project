<script>
    const apiKey = '{API_KEY}';
const city = 'Marseille';

fetch(`https://api.openweathermap.org/data/2.5/weather?q=${city}&appid=${apiKey}&units=metric`)
  .then(response => response.json())
  .then(data => {
    console.log(`Temperature in ${city}: ${data.main.temp}°C`);
    console.log(`Weather: ${data.weather[0].description}`);
  })
  .catch(error => console.error('Error:', error));
</script>