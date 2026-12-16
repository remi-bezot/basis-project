<script>
    fetch('https://deckofcardsapi.com/api/deck/new/shuffle/?deck_count=1')
  .then(response => response.json())
  .then(data => {
    const deckId = data.deck_id;
    console.log(`New Deck ID: ${deckId}`);
    return fetch(`https://deckofcardsapi.com/api/deck/${deckId}/draw/?count=2`);
  })
  .then(response => response.json())
  .then(data => {
    data.cards.forEach(card => {
      console.log(`Card: ${card.value} of ${card.suit}`);
    });
  })
  .catch(error => console.error('Error:', error));
</script>