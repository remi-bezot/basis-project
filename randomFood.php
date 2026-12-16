<script>
    fetch('https://foodish-api.herokuapp.com/api')
  .then(response => response.json())
  .then(data => console.log(data.image));
</script>