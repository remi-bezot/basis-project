<div id="LanguagesCountryInterface">
<div class="classLanguagesTranslationInterface"></div>
<div class="classPaysTranslationInterface"></div>
</div>
<script>
var url_c = <?php echo json_encode($langageCountryAbbreviated); ?>;
recherche_langue_pays("plugins/multiLanguage/privates/src/ajax/languagesTranslationInterface.php", "plugins/multiLanguage/privates/src/ajax/countriesTranslationInterface.php", ".classLanguagesTranslationInterface", "#languagesTranslationInterface", ".classPaysTranslationInterface", "#countriesTranslationInterface","partition");
</script>