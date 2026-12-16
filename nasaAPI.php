<script>
const apiKey = '{API_KEY}';

fetch(`https://api.nasa.gov/planetary/apod?api_key=${apiKey}`)
  .then(response => response.json())
  .then(data => {
    console.log(`Title: ${data.title}`);
    console.log(`Explanation: ${data.explanation}`);
    console.log(`Image URL: ${data.url}`);
  })
  .catch(error => console.error('Error:', error));
</script>