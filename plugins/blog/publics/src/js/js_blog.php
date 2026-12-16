<?php
$tableau_configuration_blog['formulaire_commentaires_activation'] = 1;
?>
<script>
    function clic_lien_num(titre_url)
    {
        var titre_url = <?php echo json_encode($urlTitle); ?>;
        var nb_titre = <?php echo json_encode($numberTitle); ?>;

        $('.form_numeros_page').on("click", function (e)
        {
            e.preventDefault();
            var page_courante = $(this).children(".page_courante").val();

            $.ajax({
                type: 'POST',
                url: "plugins/blog/publics/src/ajax/aj_recherche_lien_blog2.php",
                dataType: 'json', // JSON
                data: 'page_courante=' + page_courante + '&titre_url=' + titre_url + '&nb_titre=' + nb_titre,
            }).done(function (arg)
            {
                $('.affichage_message').html(arg); // affichage des résultats dans le bloc

                clic_lien_num(titre_url);
                clic_mot_categorie(titre_url);
                clic_lien_num_commentaires(titre_url);
            });
        });
    }

    function clic_mot_categorie(titre_url)
    {
        $(document).ready(function (e)
        {
            var titre_url = <?php echo json_encode($urlTitle); ?>;
            var nb_titre = <?php echo json_encode($numberTitle); ?>;

            $('.form_categorie').on('click', function (e)
            {
                e.preventDefault();
                var page_courante_categorie = $(this).children(".page_courante_categorie").val();

                $.ajax({
                    type: 'POST',
                    url: "plugins/blog/publics/src/ajax/aj_menu_blog.php",
                    dataType: 'json', // JSON
                    data: 'titre_url=' + titre_url + '&page_courante_categorie=' + page_courante_categorie + '&nb_titre=' + nb_titre,
                }).done(function (arg)
                {
                    $('.affichage_menu').html(arg); // affichage des résultats dans le bloc
                });

                $.ajax({
                    type: 'POST',
                    url: "plugins/blog/publics/src/ajax/aj_recherche_lien_blog2.php",
                    dataType: 'json', // JSON
                    data: 'page_courante_categorie=' + page_courante_categorie + '&nb_titre=' + nb_titre,
                }).done(function (arg)
                {
                    $(document).ready(function (e)
                    {
                        $('.affichage_message').html(arg); // affichage des résultats dans le bloc

                        clic_lien_num(titre_url);
                        clic_mot_categorie(titre_url);
                        clic_lien_num_commentaires(titre_url);
                    });
                });
            });

            $('.form_categorie').on('click', function (e)
            {
                e.preventDefault();
                var page_courante_categorie = $(this).children(".page_courante_categorie").val();

                $.ajax({
                    type: 'POST',
                    url: "plugins/blog/publics/ajax/src/aj_menu_blog.php",
                    dataType: 'json', // JSON
                    data: 'page_courante_categorie=' + page_courante_categorie + '&titre_url=' + titre_url + '&nb_titre=' + nb_titre,
                }).done(function (arg)
                {
                    $('.affichage_menu').html(arg); // affichage des résultats dans le bloc
                });

                $.ajax({
                    type: 'POST',
                    url: "plugins/blog/publics/src/ajax/aj_recherche_lien_blog2.php",
                    dataType: 'json', // JSON
                    data: 'page_courante_categorie=' + page_courante_categorie + '&titre_url=' + titre_url + '&nb_titre=' + nb_titre,

                }).done(function (arg)
                {
                    $(document).ready(function (e)
                    {
                        $('.affichage_message').html(arg); // affichage des résultats dans le bloc

                        clic_lien_num(titre_url);
                        clic_mot_categorie(titre_url);
                        clic_lien_num_commentaires(titre_url);
                    });
                });
            });

            $('.form_retour').on('click', function (e)
            {
                e.preventDefault();
                var page_retour = $(this).children(".page_retour").val();

                $.ajax({
                    type: 'POST',
                    url: "plugins/blog/publics/src/ajax/aj_menu_blog.php",
                    dataType: 'json', // JSON
                    data: 'page_retour=' + page_retour + '&titre_url=' + titre_url + '&nb_titre=' + nb_titre,
                }).done(function (arg)
                {
                    $('.affichage_menu').html(arg); // affichage des résultats dans le bloc
                    clic_lien_num(titre_url);
                    clic_mot_categorie(titre_url);
                });
            });
        });
    }

    function formulaire_commentaires(titre_url)
    {
        var langue_pays_id = <?php echo json_encode($countryLanguageId); ?>;
        var titre_url = <?php echo json_encode($urlTitle); ?>;
        var nb_titre = <?php echo json_encode($numberTitle); ?>;

        $(document).ready(function (e)
        {
            $('.soumission_formulaire_commentaire').on("click", function (e)
            {
                e.preventDefault();
                var datas = $('form.formulaire_commentaires').serialize();

                $.ajax({
                    type: 'POST',
                    url: "plugins/blog/publics/src/ajax/formulaire_gestion_commentaires.php",
                    dataType: 'json', // JSON
                    data: 'langue_pays_id=' + langue_pays_id + '&titre_url=' + titre_url + '&nb_titre=' + nb_titre + '&' + datas,
                }).done(function (arg)
                {
                    $('.class_formulaire').html(arg); // affichage des résultats dans le bloc
                    formulaire_commentaires(titre_url);
                });
            });
        });
    }

    function clic_lien_num_commentaires(titre_url)
    {
        var titre_url = <?php echo json_encode($urlTitle); ?>;
        var nb_titre = <?php echo json_encode($numberTitle); ?>;

        $('.form_numeros_page_commentaire').on("click", function (e)
        {
            e.preventDefault();
            var page_courante = $(this).children(".page_courante_commentaire").val();

            $.ajax({
                type: 'POST',
                url: "plugins/blog/publics/src/ajax/commentaires.php",
                dataType: 'json', // JSON
                data: 'page_courante=' + page_courante + '&titre_url=' + titre_url + '&nb_titre=' + nb_titre,
            }).done(function (arg)
            {
                $('.class_commentaires').html(arg); // affichage des résultats dans le bloc

                clic_lien_num(titre_url);
                clic_mot_categorie(titre_url);
                clic_lien_num_commentaires(titre_url);
            });
        });
    }

    function afficherCommentaires(titre_url)
    {
        var titre_url = <?php echo json_encode($urlTitle); ?>;
        var nb_titre = <?php echo json_encode($numberTitle); ?>;

        $.ajax({
            type: 'POST',
            url: "plugins/blog/publics/src/ajax/commentaires.php",
            dataType: 'json', // JSON
            data: 'titre_url=' + titre_url + '&nb_titre=' + nb_titre,
        }).done(function (arg)
        {
            $('.class_commentaires').html(arg); // affichage des résultats dans le bloc

            clic_lien_num(titre_url);
            clic_mot_categorie(titre_url);
            clic_lien_num_commentaires(titre_url);
        });
    }

    $(document).ready(function (e) {
        var langue_pays_abrege = <?php echo json_encode($countryLanguageAbbreviated); ?>;
        var langue_pays_id = <?php echo json_encode($countryLanguageId); ?>;
        var titre_url = <?php echo json_encode($urlTitle); ?>;
        var racine = <?php echo json_encode($root); ?>;
        var racine_titre = <?php echo json_encode($rootTitle); ?>;
        var nb_titre = <?php echo json_encode($numberTitle); ?>;

        $.ajax({
            type: 'POST',
            url: "plugins/blog/publics/src/ajax/aj_menu_blog.php",
            dataType: 'json', // JSON
            data: 'langue_pays_id=' + langue_pays_id + '&titre_url=' + titre_url + '&nb_titre=' + nb_titre,

        }).done(function (arg) {

            $('.affichage_menu').html(arg); // affichage des résultats dans le bloc

            $('.retour_deb').on('click', function (e) {
                e.preventDefault();

                window.location.replace(racine + '/' + langue_pays_abrege + '/' + racine_titre);
            });
        });

        $.ajax({

            type: 'POST',
            url: "plugins/blog/publics/src/ajax/aj_recherche_lien_blog2.php",
            dataType: 'json', // JSON
            data: 'titre_url=' + titre_url + '&nb_titre=' + nb_titre,

        }).done(function (arg)
        {

            $('.affichage_message').html(arg); // affichage des résultats dans le bloc

            clic_lien_num(titre_url);
            clic_mot_categorie(titre_url);

        });
        if (nb_titre > 1)
        {
            var formulaire_commentaires_activation = <?php echo json_encode($tableau_configuration_blog['formulaire_commentaires_activation']); ?>;
            afficherCommentaires(titre_url);
            clic_lien_num_commentaires(titre_url);

            if (formulaire_commentaires_activation == 1)
            {
                $(document).ready(function (e)
                {

                    $.ajax({

                        type: 'POST',
                        url: "plugins/blog/publics/src/ajax/formulaire_gestion_commentaires.php",
                        dataType: 'json', // JSON
                        data: 'titre_url=' + titre_url + '&nb_titre=' + nb_titre,
                    }).done(function (arg)
                    {
                        $('.class_formulaire').html(arg); // affichage des résultats dans le bloc
                        $('#adresse2_lab').val($('#adresse1_lab').val());

                        formulaire_commentaires(titre_url);
                    });
                });
            }
        }
    });
</script>