<div id="pays_langues">
<div class="langues"></div>
<div class="pays"></div>
</div>
<script>
var url_c = <?php echo json_encode($langageCountryAbbreviated); ?>;
recherche_langue_pays("plugins/multiLanguage/publics/src/ajax/aj_langues.php","plugins/multiLanguage/publics/src/ajax/aj_pays.php",".langues","#langues",".pays","#pays","");
</script>