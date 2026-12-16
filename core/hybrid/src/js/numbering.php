<script>
    var plugin_id = <?php echo json_encode($pluginId); ?>;
    function clic_lien_num(url)
    {
        var langue_pays_abrege = <?php echo json_encode($countryLanguageAbbreviated); ?>;
        var titre_url = <?php echo json_encode($urlTitle); ?>;
        var nb_titre = <?php echo json_encode($numberTitle); ?>;
        $('.form_numeros_page').on("click", function (e)
        {
            e.preventDefault();
            var page_courante = $(this).children(".page_courante").val();
            $.ajax({
                type: 'POST',
                //url: "plugins/blog/privates/src/ajax/aj_recherche_lien_blog2.php",
                url: url,
                dataType: 'json', // JSON
                data: 'langue_pays_abrege=' + langue_pays_abrege + '&page_courante=' + page_courante + '&titre_url=' + titre_url + '&nb_titre=' + nb_titre + '&plugin_id=' + plugin_id,
            }).done(function (arg)
            {
                $('.affichage_message_blog').html(arg); // affichage des résultats dans le bloc
                clic_lien_num(url);
            });
        });
    }
</script>