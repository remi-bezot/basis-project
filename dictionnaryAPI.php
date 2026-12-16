<script>
    const word = 'example';

fetch(`https://api.dictionaryapi.dev/api/v2/entries/en/${word}`)
  .then(response => response.json())
  .then(data => {
    console.log(`Word: ${data[0].word}`);
    console.log(`Definition: ${data[0].meanings[0].definitions[0].definition}`);
  })
  .catch(error => console.error('Error:', error));
</script>