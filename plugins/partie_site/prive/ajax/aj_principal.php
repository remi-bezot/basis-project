<script>
function gestion_pages()
{
    $(document).ready(function(e)
    {
	var variable2 = <?php echo json_encode($_POST);?>;
	alert(variable2);
	$.ajax({
            type: 'POST',
            url: "plugins/partie_site/principal/php/recherche_menu.php",
            dataType: 'json', // JSON
            data: variable2,
        }).done(function(arg)
        {
            $('.affichage_administration_pages').html(arg);
        });
    });
}
gestion_pages();
</script>