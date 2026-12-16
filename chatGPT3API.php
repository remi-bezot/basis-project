<script>
    const apiKey = '{API_KEY}';
const prompt = 'What is the meaning of life?';

fetch('https://api.openai.com/v1/engines/davinci/completions', {
  method: 'POST',
  headers: {
    'Authorization': `Bearer ${apiKey}`,
    'Content-Type': 'application/json'
  },
  body: JSON.stringify({
    prompt: prompt,
    max_tokens: 50
  })
})
  .then(response => response.json())
  .then(data => {
    console.log(`Response: ${data.choices[0].text}`);
  })
  .catch(error => console.error('Error:', error));
  
  
  
  
  
  
  const apiKey = '{API_KEY}';
const prompt = 'Tell me a story about a brave knight.';

fetch('https://api.openai.com/v1/engines/davinci/completions', {
  method: 'POST',
  headers: {
    'Authorization': `Bearer ${apiKey}`,
    'Content-Type': 'application/json'
  },
  body: JSON.stringify({
    prompt: prompt,
    max_tokens: 100
  })
})
  .then(response => response.json())
  .then(data => {
    console.log(`Response: ${data.choices[0].text}`);
  })
  .catch(error => console.error('Error:', error));







const apiKey = '{API_KEY}';

fetch('https://api.openai.com/v1/chat/completions', {
  method: 'POST',
  headers: {
    'Authorization': `Bearer ${apiKey}`,
    'Content-Type': 'application/json'
  },
  body: JSON.stringify({
    model: 'gpt-3.5-turbo',
    messages: [{role: 'user', content: 'Hello, how can I assist you?'}]
  })
})
  .then(response => response.json())
  .then(data => {
    console.log(`AI Response: ${data.choices[0].message.content}`);
  })
  .catch(error => console.error('Error:', error));

</script>