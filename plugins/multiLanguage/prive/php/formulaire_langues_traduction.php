<div id="pays_langues_formulaires">
<div class="languesFormulaireTraduction"></div>
<div class="paysFormulaireTraduction"></div>
</div>
<script>
var url_c = <?php echo json_encode($langageCountryAbbreviated); ?>;
//var group = <?php echo json_encode($group); ?>;
recherche_langue_pays("plugins/multi_lingues/prive/ajax/aj_langues_formulaires_traduction.php", "plugins/multi_lingues/prive/ajax/aj_pays_formulaires_traduction.php", ".languesFormulaireTraduction", "#languesFormulaireTraduction", ".paysFormulaireTraduction", "#paysFormulaireTraduction", "",<?php echo json_encode($group); ?>);
</script>