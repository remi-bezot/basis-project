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
                url: url,
                dataType: 'json', // JSON
                data: 'langue_pays_abrege=' + langue_pays_abrege + '&page_courante=' + page_courante + '&titre_url=' + titre_url + '&nb_titre=' + nb_titre + '&plugin_id=' + plugin_id,
            }).done(function (arg)
            {
                $('.affichage_message_blog').html(arg); // affichage des résultats dans le bloc

                functionsCallBack();
            });
        });
    }

    function clic_mot_categorie()
    {
        $(document).ready(function (e)
        {
            var langue_pays_abrege = <?php echo json_encode($countryLanguageAbbreviated); ?>;
            var titre_url = <?php echo json_encode($urlTitle); ?>;
            var nb_titre = <?php echo json_encode($numberTitle); ?>;

            $('.form_categorie').on('click', function (e)
            {
                e.preventDefault();

                var page_courante_categorie = $(this).children(".page_courante_categorie").val();

                $.ajax({
                    type: 'POST',
                    url: "plugins/blog/privates/src/ajax/aj_menu_blog.php",
                    dataType: 'json', // JSON
                    data: 'langue_pays_abrege=' + langue_pays_abrege + '&titre_url=' + titre_url + '&page_courante_categorie=' + page_courante_categorie + '&nb_titre=' + nb_titre,
                }).done(function (arg)
                {
                    $('.affichage_menu_blog').html(arg); // affichage des résultats dans le bloc
                });

                $.ajax({
                    type: 'POST',
                    url: "plugins/blog/privates/src/ajax/aj_recherche_lien_blog2.php",
                    dataType: 'json', // JSON
                    data: 'langue_pays_abrege=' + langue_pays_abrege + '&page_courante_categorie=' + page_courante_categorie + '&nb_titre=' + nb_titre + '&plugin_id=' + plugin_id,
                }).done(function (arg)
                {
                    $(document).ready(function (e)
                    {
                        $('.affichage_message_blog').html(arg); // affichage des résultats dans le bloc

                        functionsCallBack();
                    });
                });
            });

            $('.form_categorie').on('click', function (e)
            {
                e.preventDefault();
                var page_courante_categorie = $(this).children(".page_courante_categorie").val();

                $.ajax({
                    type: 'POST',
                    url: "plugins/blog/privates/src/ajax/aj_menu_blog.php",
                    dataType: 'json', // JSON
                    data: 'page_courante_categorie=' + page_courante_categorie + '&langue_pays_abrege=' + langue_pays_abrege + '&titre_url=' + titre_url + '&nb_titre=' + nb_titre,
                }).done(function (arg)
                {
                    $('.affichage_menu_blog').html(arg); // affichage des résultats dans le bloc
                });

                $.ajax({
                    type: 'POST',
                    url: "plugins/blog/privates/src/ajax/aj_recherche_lien_blog2.php",
                    dataType: 'json', // JSON
                    data: 'langue_pays_abrege=' + langue_pays_abrege + '&page_courante_categorie=' + page_courante_categorie + '&titre_url=' + titre_url + '&nb_titre=' + nb_titre + '&plugin_id=' + plugin_id,
                }).done(function (arg)
                {
                    $(document).ready(function (e)
                    {
                        $('.affichage_message_blog').html(arg); // affichage des résultats dans le bloc

                        cfunctionsCallBack();
                    });
                });
            });

            $('.form_retour').on('click', function (e)
            {
                e.preventDefault();
                var page_retour = $(this).children(".page_retour").val();

                $.ajax({
                    type: 'POST',
                    url: "plugins/blog/privates/src/ajax/aj_menu_blog.php",
                    dataType: 'json', // JSON
                    data: 'page_retour=' + page_retour + '&langue_pays_abrege=' + langue_pays_abrege + '&titre_url=' + titre_url + '&nb_titre=' + nb_titre,
                }).done(function (arg)
                {
                    $('.affichage_menu').html(arg); // affichage des résultats dans le bloc
                    functionsCallBack();
                });
            });
        });
    }

    function clic_lien_num_commentaires()
    {
        var langue_pays_abrege = <?php echo json_encode($countryLanguageAbbreviated); ?>;
        var titre_url = <?php echo json_encode($urlTitle); ?>;
        var nb_titre = <?php echo json_encode($numberTitle); ?>;

        $('.form_numeros_page_commentaire').on("click", function (e)
        {
            e.preventDefault();
            var page_courante = $(this).children(".page_courante_commentaire").val();

            $.ajax({
                type: 'POST',
                url: "plugins/blog/privates/src/ajax/commentaires.php",
                dataType: 'json', // JSON
                data: 'langue_pays_abrege=' + langue_pays_abrege + '&page_courante=' + page_courante + '&titre_url=' + titre_url + '&nb_titre=' + nb_titre,
            }).done(function (arg)
            {
                $('.class_commentaires').html(arg); // affichage des résultats dans le bloc

                functionsCallBack();
            });
        });
    }

    function afficherCommentaires()
    {
        var langue_pays_abrege = <?php echo json_encode($countryLanguageAbbreviated); ?>;
        var titre_url = <?php echo json_encode($urlTitle); ?>;
        var nb_titre = <?php echo json_encode($numberTitle); ?>;

        $.ajax({
            type: 'POST',
            url: "plugins/blog/privates/src/ajax/commentaires.php",
            dataType: 'json', // JSON
            data: 'langue_pays_abrege=' + langue_pays_abrege + '&titre_url=' + titre_url + '&nb_titre=' + nb_titre,
        }).done(function (arg)
        {
            $('.class_commentaires').html(arg); // affichage des résultats dans le bloc

            functionsCallBack();
        });
    }

    $(document).ready(function (e)
    {
        var langue_pays_abrege = <?php echo json_encode($countryLanguageAbbreviated); ?>;
        var langue_pays_id = <?php echo json_encode($countryLanguageId); ?>;
        var titre_url = <?php echo json_encode($urlTitle); ?>;
        var racine = <?php echo json_encode($root); ?>;
        var racine_titre = <?php echo json_encode($rootTitle); ?>;
        var nb_titre = <?php echo json_encode($numberTitle); ?>;

        $.ajax({
            type: 'POST',
            url: "plugins/blog/privates/src/ajax/aj_menu_blog.php",
            dataType: 'json', // JSON
            data: 'langue_pays_abrege=' + langue_pays_abrege + '&langue_pays_id=' + langue_pays_id + '&titre_url=' + titre_url + '&nb_titre=' + nb_titre,

        }).done(function (arg)
        {

            $('.affichage_menu_blog').html(arg); // affichage des résultats dans le bloc
            $('.retour_deb').on('click', function (e)
            {
                e.preventDefault();
                window.location.replace(racine + '/' + langue_pays_abrege + '/' + racine_titre);
            });
        });

        $.ajax({
            type: 'POST',
            url: "plugins/blog/privates/src/ajax/aj_recherche_lien_blog2.php",
            dataType: 'json', // JSON
            data: 'langue_pays_abrege=' + langue_pays_abrege + '&titre_url=' + titre_url + '&nb_titre=' + nb_titre + '&plugin_id=' + plugin_id,

        }).done(function (arg)
        {
            $(document).ready(function (e)
            {
                $('.affichage_message_blog').html(arg); // affichage des résultats dans le bloc

                functionsCallBackAll();
                var session = 1;

                if (nb_titre > 1)
                {
                    functionsCallBackComments();

                    if (session == 1)
                    {
                        $(document).ready(function (e)
                        {
                            $.ajax({

                                type: 'POST',
                                url: "plugins/blog/privates/src/ajax/formulaire_gestion_commentaires.php",
                                dataType: 'json', // JSON
                                data: 'langue_pays_abrege=' + langue_pays_abrege + '&titre_url=' + titre_url + '&nb_titre=' + nb_titre,
                            }).done(function (arg)
                            {
                                $('.class_formulaire').html(arg); // affichage des résultats dans le bloc
                                $('#adresse2_lab').val($('#adresse1_lab').val());
                            });
                        });
                    }
                }
            });
        });
    });

    function functionsCallBackAll()
    {
        clic_lien_num("plugins/blog/privates/src/ajax/aj_recherche_lien_blog2.php");
        clic_mot_categorie();
    }

    function functionsCallBack()
    {
        functionsCallBackAll();
        clic_lien_num_commentaires();
    }

    function functionsCallBackComments()
    {
        afficherCommentaires();
        clic_lien_num_commentaires();
    }
</script>