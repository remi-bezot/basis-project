<script>
$(document).ready(function (e)
{
    clic_lien_num();
    
    $('.publish').on("click", function (e)
    {
	e.preventDefault();
        var commentId = $(this).children(".commentId").val();
        
        $.ajax({
            type: 'POST',
            url: "plugins/blog/privates/src/ajax/aj_recherche_lien_blog2.php",
            dataType: 'json', // JSON
            data: 'langue_pays_abrege='+langue_pays_abrege+'&page_courante='+page_courante+'&titre_url='+titre_url+'&nb_titre='+nb_titre+'&plugin_id='+plugin_id,
	}).done(function (arg)
	{
            $('.affichage_message_blog').html(arg); // affichage des résultats dans le bloc

	});

    });
    
    $('.delete').on("click", function (e)
    {
	e.preventDefault();
        var commentId = $(this).children(".commentId").val();
    });
    
    $('.report').on("click", function (e)
    {
	e.preventDefault();
        var commentId = $(this).children(".commentId").val();
    });
    
    $('.disable').on("click", function (e)
    {
	e.preventDefault();
        var commentId = $(this).children(".commentId").val();
    });
    
    $('.reactivate').on("click", function (e)
    {
	e.preventDefault();
        var commentId = $(this).children(".commentId").val();
    });
});
</script>