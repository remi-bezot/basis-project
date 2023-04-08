<div id="pays_langues">
<div class="langues"></div>
<div class="pays"></div>
</div>
<script>
var url_c = <?php echo json_encode($langageCountryAbbreviated); ?>;
recherche_langue_pays("plugins/multi_lingues/prive/ajax/aj_langues_principal.php","plugins/multi_lingues/prive/ajax/aj_pays_principal.php",".langues","#langues",".pays","#pays","partition");
</script>