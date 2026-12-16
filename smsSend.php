<script>
const accountSid = '{ACCOUNT_SID}';
const authToken = '{AUTH_TOKEN}';
const phoneNumber = '{RECIPIENT_PHONE_NUMBER}';
const message = 'Hello from Twilio!';

fetch(`https://api.twilio.com/2010-04-01/Accounts/${accountSid}/Messages.json`, {
  method: 'POST',
  headers: {
    'Authorization': 'Basic ' + btoa(`${accountSid}:${authToken}`),
    'Content-Type': 'application/x-www-form-urlencoded'
  },
  body: new URLSearchParams({
    To: phoneNumber,
    From: '{YOUR_TWILIO_PHONE_NUMBER}',
    Body: message
  })
})
  .then(response => response.json())
  .then(data => console.log('Message sent:', data))
  .catch(error => console.error('Error:', error));

</script>