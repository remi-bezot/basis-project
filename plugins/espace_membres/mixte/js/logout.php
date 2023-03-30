<script>
        $(document).ready(function (e) {
            //var post = $("#mailConfirmation").serialize();
$.ajax({
	type: 'POST',
		url: "plugins/espace_membres/mixte/ajax/logout.php",
		dataType: 'json', // JSON
		//data: post
}).done(function( arg ) {
$(".logout").html(arg); // affichage des résultats dans le bloc
});
});
</script>