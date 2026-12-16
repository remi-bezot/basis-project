<script>
    fetch('https://restcountries.com/v3.1/all')
  .then(response => response.json())
  .then(data => {
    data.forEach(country => {
      console.log(`Country: ${country.name.common}`);
      console.log(`Capital: ${country.capital}`);
    });
  })
  .catch(error => console.error('Error:', error));
</script>