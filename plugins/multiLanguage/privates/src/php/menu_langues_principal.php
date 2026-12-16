<div id="pays_langues">
<div class="langues"></div>
<div class="pays"></div>
</div>
<script>
var url_c = <?php echo json_encode($countryLanguageAbbreviated); ?>;
recherche_langue_pays("plugins/multiLanguage/privates/src/ajax/aj_langues_principal.php","plugins/multiLanguage/privates/src/ajax/aj_pays_principal.php",".langues","#langues",".pays","#pays","partition");
</script>