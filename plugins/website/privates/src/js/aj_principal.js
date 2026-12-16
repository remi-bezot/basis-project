function gestion_pages()
{
    $(document).ready(function (e)
    {
        $('.bouton_suivant').on('click', function (e)
        {
            e.preventDefault();
            var variable2 = $('.formulaire_gestion_general').serialize();
            $.ajax({
                type: 'POST',
                url: "plugins/website/privates/src/php/recherche_menu2.php",
                dataType: 'json', // JSON
                data: variable2,
            }).done(function (arg)
            {
                $('.affichage_administration').html(arg);
                pages_personnelles();
            });
        });
    });
}
gestion_pages();