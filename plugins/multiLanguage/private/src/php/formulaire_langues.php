<div id="pays_langues_formulaires">
<div class="langues_formulaires"></div>
<div class="pays_formulaires"></div>
</div>
<script>
var url_c = <?php echo json_encode($langageCountryAbbreviated); ?>;
recherche_langue_pays("plugins/multiLanguage/private/src/ajax/aj_langues_formulaires.php", "plugins/multiLanguage/private/src/ajax/aj_pays_formulaires.php", ".langues_formulaires", "#langues_formulaires", ".pays_formulaires", "#pays_formulaires");
</script>