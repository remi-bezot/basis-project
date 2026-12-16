<script>
const apiKey = '{API_KEY}';
const movieTitle = 'Inception';

fetch(`http://www.omdbapi.com/?t=${movieTitle}&apikey=${apiKey}`)
  .then(response => response.json())
  .then(data => {
    console.log(`Title: ${data.Title}`);
    console.log(`Year: ${data.Year}`);
    console.log(`Plot: ${data.Plot}`);
  })
  .catch(error => console.error('Error:', error));
</script>