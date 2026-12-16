<script>
    fetch('https://api.jikan.moe/v3/anime/1')
  .then(response => response.json())
  .then(data => console.log(data));
  
  
  
  
  const subject = 'science';

fetch(`https://openlibrary.org/subjects/${subject}.json`)
  .then(response => response.json())
  .then(data => {
    data.works.forEach(book => {
      console.log(`Title: ${book.title}`);
      console.log(`Author: ${book.authors.map(author => author.name).join(', ')}`);
    });
  })
  .catch(error => console.error('Error:', error));


const apiKey = '{API_KEY}';
const movieId = '550';

fetch(`https://api.themoviedb.org/3/movie/${movieId}?api_key=${apiKey}`)
  .then(response => response.json())
  .then(data => {
    console.log(`Title: ${data.title}`);
    console.log(`Overview: ${data.overview}`);
  })
  .catch(error => console.error('Error:', error));


const apiKey = '{API_KEY}';

fetch('https://api.spotify.com/v1/albums/{album_id}', {
  headers: {
    'Authorization': `Bearer ${apiKey}`
  }
})
  .then(response => response.json())
  .then(data => {
    console.log(`Album Name: ${data.name}, Artist: ${data.artists[0].name}`);
  })
  .catch(error => console.error('Error:', error));

</script>