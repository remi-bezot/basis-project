<script>
const appId = '{APP_ID}';
const appKey = '{APP_KEY}';
const ingredient = 'chicken';

fetch(`https://api.edamam.com/search?q=${ingredient}&app_id=${appId}&app_key=${appKey}`)
  .then(response => response.json())
  .then(data => {
    data.hits.forEach(hit => {
      console.log(`Recipe: ${hit.recipe.label}`);
      console.log(`URL: ${hit.recipe.url}`);
    });
  })
  .catch(error => console.error('Error:', error));



const apiKey = '{API_KEY}';

fetch('https://api.yelp.com/v3/businesses/search?location=San Francisco', {
  headers: {
    'Authorization': `Bearer ${apiKey}`
  }
})
  .then(response => response.json())
  .then(data => {
    data.businesses.forEach(business => {
      console.log(`Business Name: ${business.name}, Rating: ${business.rating}`);
    });
  })
  .catch(error => console.error('Error:', error));

</script>