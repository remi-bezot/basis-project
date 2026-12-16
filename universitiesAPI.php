<script>
    const country = 'France';

fetch(`http://universities.hipolabs.com/search?country=${country}`)
  .then(response => response.json())
  .then(data => {
    data.forEach(university => {
      console.log(`Name: ${university.name}`);
      console.log(`Website: ${university.web_pages[0]}`);
    });
  })
  .catch(error => console.error('Error:', error));
</script>