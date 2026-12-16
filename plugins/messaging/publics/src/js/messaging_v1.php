<script>

    var languageCountryAbbreviated = <?php echo json_encode($countryLanguageAbbreviated); ?>;
    var languageCountryId = <?php echo json_encode($langue_pays_id); ?>;
    var urlTitle = <?php echo json_encode($var_titre_url); ?>;
    var loggedUser = <?php echo json_encode($loggedUser); ?>;

    function registerSubmit(url, submit, form, view)
    {

        $(submit).on('click', function (e) {
            e.preventDefault();
            //var action = $('#inscription').val();
            var post = $(form).serialize();
            //alert(post);
            $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json', // JSON
                //data: 'langue_pays_abrege='+langue_pays_abrege+'&langue_pays_id='+langue_pays_id+'&titre_url='+titre_url+'&action='+action+'&post='+post,
                data: post + '&langue_pays_abrege=' + languageCountryAbbreviated + '&langue_pays_id=' + languageCountryId + '&titre_url=' + urlTitle,

            }).done(function (arg) {

                $(view).html(arg); // affichage des résultats dans le bloc
//$('#adresse2_lab').val($('#adresse1_lab').val());
                returnForm(url, submit, form, view);
//registerSubmit();
            });
//window.location.replace(racine+'/'+langue_pays_abrege+'/'+racine_titre);
        });

    }

    function returnForm(url, submit, form, view)
    {
        $('.returnForm').on('click', function (e) {
            e.preventDefault();
            var post = $('form.returnForm').serialize();
            //alert(post);
            $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json', // JSON
                //data: 'langue_pays_abrege='+langue_pays_abrege+'&langue_pays_id='+langue_pays_id+'&titre_url='+titre_url+'&action='+action+'&post='+post,
                data: post + '&langue_pays_abrege=' + languageCountryAbbreviated + '&langue_pays_id=' + languageCountryId + '&titre_url=' + urlTitle,

            }).done(function (arg) {

                $(view).html(arg); // affichage des résultats dans le bloc

                registerSubmit(url, submit, form, view);
            });
        });
    }

//$('#registerSubmit').on('click',function(e){
//e.preventDefault();

//});

    function authentication(url, submit, form, view)
    {
        $(document).ready(function (e) {

            $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json', // JSON
                data: 'langue_pays_abrege=' + languageCountryAbbreviated + '&langue_pays_id=' + languageCountryId + '&titre_url=' + urlTitle,

            }).done(function (arg) {

                $(view).html(arg); // affichage des résultats dans le bloc
                $('#adresse2_lab').val($('#adresse1_lab').val());
                registerSubmit(url, submit, form, view);
            });
        });
    }

    function menuStatic()
    {
        $(document).ready(function (e) {

            $.ajax({
                type: 'POST',
                url: "plugins/messaging/public/ajax/menu_static.php",
                dataType: 'json', // JSON
                //data: 'langue_pays_abrege='+languageCountryAbbreviated+'&langue_pays_id='+languageCountryId+'&titre_url='+urlTitle,

            }).done(function (arg) {

                $(".emailStatic").html(arg); // affichage des résultats dans le bloc
            });
        });
    }

    function folders()
    {
        $(document).ready(function (e) {

            $.ajax({
                type: 'POST',
                url: "plugins/messaging/public/ajax/folders.php",
                dataType: 'json', // JSON
                data: 'langue_pays_abrege=' + languageCountryAbbreviated + '&langue_pays_id=' + languageCountryId + '&titre_url=' + urlTitle + '&loggedUser=' + loggedUser,

            }).done(function (arg) {

                $(".emailFolder").html(arg); // affichage des résultats dans le bloc
            });
        });
    }

    function clicDelete()
    {
        $(".delete").on('click', function (e) {
            e.preventDefault();
            //var action = $('#inscription').val();
            var post = $(".formShowEmail").serialize();
            //alert(post);
            $.ajax({
                type: 'POST',
                url: "plugins/messaging/public/ajax/email_show.php",
                dataType: 'json', // JSON
                //data: 'langue_pays_abrege='+langue_pays_abrege+'&langue_pays_id='+langue_pays_id+'&titre_url='+titre_url+'&action='+action+'&post='+post,
                data: post + '&langue_pays_abrege=' + languageCountryAbbreviated + '&langue_pays_id=' + languageCountryId + '&titre_url=' + urlTitle + '&loggedUser=' + loggedUser,

            }).done(function (arg) {

                $("#emailShow").html(arg); // affichage des résultats dans le bloc
                clicDelete();
                clicAdd();
            });
        });
    }

    function clicAdd()
    {
        $(".add").on('click', function (e) {
            e.preventDefault();
            //var action = $('#inscription').val();
            var post = $(".formAdd").serialize();
            //alert(post);
            $.ajax({
                type: 'POST',
                url: "plugins/messaging/public/ajax/email_show.php",
                dataType: 'json', // JSON
                //data: 'langue_pays_abrege='+langue_pays_abrege+'&langue_pays_id='+langue_pays_id+'&titre_url='+titre_url+'&action='+action+'&post='+post,
                data: post + '&langue_pays_abrege=' + languageCountryAbbreviated + '&langue_pays_id=' + languageCountryId + '&titre_url=' + urlTitle + '&loggedUser=' + loggedUser,

            }).done(function (arg) {

                $("#emailShow").html(arg); // affichage des résultats dans le bloc

                clicDelete();
                clicAdd();
                autocompletion();
            });
        });
    }

    function emailShow()
    {
        $(document).ready(function (e) {

            $.ajax({
                type: 'POST',
                url: "plugins/messaging/public/ajax/email_show.php",
                dataType: 'json', // JSON
                data: 'langue_pays_abrege=' + languageCountryAbbreviated + '&langue_pays_id=' + languageCountryId + '&titre_url=' + urlTitle + '&loggedUser=' + loggedUser,

            }).done(function (arg) {
                $("#emailShow").html(arg); // affichage des résultats dans le bloc
                clicDelete();
                clicAdd();
            });
        });
    }






    function autocompletion()
    {
        // Single Select
        $(".to").autocomplete({
            minLength: 1, // on indique qu'il faut taper au moins 3 caractères pour afficher l'autocomplétion
            source: function (request, response) {
                // Fetch data
                $.ajax({
                    url: "plugins/messaging/public/ajax/autocomplete_nickname.php",
                    type: 'post',
                    dataType: "json",
                    data: {
                        search: request.term
                    },
                    success: function (data) {
                        response(data);
                    }
                });
            },
            select: function (event, ui) {
                var menu = $("<input></input>");
                menu.append(
                        $("<input></input>")
                        // .html("texte")
                        .attr("value", "valeur")
                        );
                // Set selection
                //ui.item.value ou ui.item.label element selectionne dans liste
                var textInput = $('.to').val();
                var result = textInput.split(',');
                var nb = result.length;

                $('#autocomplete').val(ui.item.label); // display the selected text
                if (nb == 1)
                {
                    $('.to').val(ui.item.value + ','); // save selected id to input
                } else
                {
                    var last = result[result.length - 1];
                    var lastLength = last.length;
                    var resultNew = textInput.substr(0, textInput.length - lastLength);
                    $('.to').val(resultNew + ui.item.value + ','); // save selected id to input
                }
                // $('#villes_lab').replaceWith(menu);
                //$('#villes_lab').attr("value", "valeur");
                //var uuu = $("input").val();

                //alert(uuu);
                // alert(item);
                return false;
            }
        });
    }

    menuStatic();
    folders();
    emailShow();
</script>