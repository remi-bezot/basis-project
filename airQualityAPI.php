<script>
    const apiKey = '{API_KEY}';
const city = 'London';

fetch(`https://api.airvisual.com/v2/city?city=${city}&key=${apiKey}`)
  .then(response => response.json())
  .then(data => {
    console.log(`Air Quality: ${data.data.current.pollution.aqius}`);
  })
  .catch(error => console.error('Error:', error));
</script>