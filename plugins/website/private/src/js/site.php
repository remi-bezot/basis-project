<script>
var plugin_id = <?php echo json_encode($plugin_id); ?>;
function clic_lien_num(langue_pays_abrege)
{
    var langue_pays_abrege = <?php echo json_encode($langageCountryAbbreviated); ?>;
    $('.form_numeros_page').on("click", function (e)
    {
        e.preventDefault();
        var page_courante = $(this).children(".page_courante").val();
	$.ajax({
            type: 'POST',
            url: "plugins/partie_site/prive/ajax/aj_pages.php",
            dataType: 'json', // JSON
            data: 'langue_pays_abrege='+langue_pays_abrege+'&page_courante='+page_courante+'&plugin_id='+plugin_id,
	}).done(function (arg)
	{
            $('.affichage_message_pages').html(arg);
            clic_lien_num(langue_pays_abrege);
	});
    });
}

$(document).ready(function (e)
{
    var langue_pays_abrege = <?php echo json_encode($langageCountryAbbreviated); ?>;
    $.ajax({
	type: 'POST',
	url: "plugins/partie_site/prive/ajax/aj_pages.php",
	dataType: 'json', // JSON
        data: 'langue_pays_abrege='+langue_pays_abrege+'&plugin_id='+plugin_id,
    }).done(function (arg)
    {
	$(document).ready(function (e)
        {
            $('.affichage_message_pages').html(arg);
            clic_lien_num(langue_pays_abrege);
        });
    });
});
</script>