<script>
function gestion_pages()
{
$(document).ready(function(e) {
//$('.bouton_suivant').on('click',function(e){
	
//$('.affichage_administration').empty();

//e.preventDefault();

//var action = $(".valeur_action").val();
//var variable2 = $('.formulaire_gestion_general').serialize();
	var variable2 = <?php echo json_encode($_POST);?>;
	alert(variable2);
	$.ajax({
	
	type: 'POST',
		url: "plugins/partie_site/principal/php/recherche_menu.php",
		dataType: 'json', // JSON
		//data: variable2+'&action='+action,
		data: variable2,

}).done(function( arg ) {
	
$('.affichage_administration_pages').html(arg); // affichage des résultats dans le bloc
//pages_personnelles();
});

//});
});
}
gestion_pages();
</script>