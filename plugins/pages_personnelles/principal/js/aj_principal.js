function pages_personnelles()
{
$(document).ready(function(e) {
$('.formulaire_gestion_pages_personnelles').on('click',function(e){

//var action = $('#message').val();
var action = $(this).children(".valeur_action").val();
//var action = $(this).serialize();

e.preventDefault();
	$.ajax({
	
	type: 'POST',
		url: "plugins/pages_personnelles/pages_perso_adm.php",
		dataType: 'json', // JSON
		data: 'action='+action,

}).done(function( arg ) {
	
$('.affichage_administration').html(arg); // affichage des résultats dans le bloc
pages_personnelles();
});
});
});
}
pages_personnelles();