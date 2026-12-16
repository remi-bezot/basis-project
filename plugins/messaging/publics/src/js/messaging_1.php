<?php
if (!empty($_SESSION['action'])) {
    $action = $_SESSION['action'];
} else {
    $action = '';
}
?>

<script>

    var languageCountryAbbreviated = <?php echo json_encode($countryLanguageAbbreviated); ?>;
    var languageCountryId = <?php echo json_encode($langue_pays_id); ?>;
    var urlTitle = <?php echo json_encode($var_titre_url); ?>;
    var loggedUser = <?php echo json_encode($loggedUser); ?>;
    var sess = <?php echo json_encode($action); ?>;

//var sess = "actionNewMessage";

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
        //var action = $('#inscription').val();
        var post = $(".formAdd").serialize();
        //alert(post);
        $.ajax({
            type: 'POST',
            url: "plugins/messaging/public/ajax/new_message.php",
            dataType: 'json', // JSON
            //data: 'langue_pays_abrege='+langue_pays_abrege+'&langue_pays_id='+langue_pays_id+'&titre_url='+titre_url+'&action='+action+'&post='+post,
            data: post + '&langue_pays_abrege=' + languageCountryAbbreviated + '&langue_pays_id=' + languageCountryId + '&titre_url=' + urlTitle + '&loggedUser=' + loggedUser,

        }).done(function (arg) {

            $("#emailShow").html(arg); // affichage des résultats dans le bloc

            clicDelete();
//showAdd();
            newMessageSend();
            var array = ["#to", "#cc", "#bcc"];
            autocompletion('#to', array);
            autocompletion('#cc', array);
            autocompletion('#bcc', array);
        });
    }

    function sessionAdd(sess)
    {
        //var action = $('#inscription').val();
        var post = sess;
        //alert(post);
        $.ajax({
            type: 'POST',
            url: "plugins/messaging/public/ajax/new_message.php",
            dataType: 'json', // JSON
            //data: 'langue_pays_abrege='+langue_pays_abrege+'&langue_pays_id='+langue_pays_id+'&titre_url='+titre_url+'&action='+action+'&post='+post,
            data: 'action=' + post + '&langue_pays_abrege=' + languageCountryAbbreviated + '&langue_pays_id=' + languageCountryId + '&titre_url=' + urlTitle + '&loggedUser=' + loggedUser,

        }).done(function (arg) {

            $("#emailShow").html(arg); // affichage des résultats dans le bloc

            clicDelete();
//showAdd();
            newMessageSend();
            var array = ["#to", "#cc", "#bcc"];
            autocompletion('#to', array);
            autocompletion('#cc', array);
            autocompletion('#bcc', array);
        });
    }

    function showAdd()
    {
        if (sess != '')
        {
            if (sess == "actionNewMessage" || sess == "actionNewMessageSend")
            {
                e.preventDefault();
                sessionAdd(sess);
            } else
            {
                $(".newMessage").on('click', function (e)
                {
                    e.preventDefault();
                    clicAdd();
                });
            }
        } else
        {
            $(".newMessage").on('click', function (e)
            {
                e.preventDefault();
                clicAdd();
            });
        }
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
                showAdd();
            });
        });
    }

    function newMessageSend()
    {
        $(".newMessageSend").on('click', function (e) {
            e.preventDefault();
            //var action = $('#inscription').val();
            var post = $('.formAdd').serialize();
            //alert(post);
            $.ajax({
                type: 'POST',
                url: "plugins/messaging/public/ajax/new_message.php",
                dataType: 'json', // JSON
                //data: 'langue_pays_abrege='+langue_pays_abrege+'&langue_pays_id='+langue_pays_id+'&titre_url='+titre_url+'&action='+action+'&post='+post,
                data: post + '&langue_pays_abrege=' + languageCountryAbbreviated + '&langue_pays_id=' + languageCountryId + '&titre_url=' + urlTitle,

            }).done(function (arg) {

                $("#emailShow").html(arg); // affichage des résultats dans le bloc
//$('#adresse2_lab').val($('#adresse1_lab').val());
//returnForm(url,submit,form,view);
//registerSubmit();
            });
        });

    }


    function showEmailPage()
    {
        var action = $('.action').val();

        if (sess != '' && action !== undefined)
        {
            if (sess == "actionNewMessage" || sess == "actionNewMessageSend")
            {
                showAdd();
            } else
            {
                $(".newMessage").on('click', function (e)
                {
                    e.preventDefault();
                    showAdd();
                });
            }
        } else if (action === undefined)
        {
            emailShow();
        } else
        {
            emailShow();
        }
    }

    function autocompletion(classAutocomplete, array)
    {
        /*
         var inputTo = $('.to').val();
         var inputCc = $('.cc').val();
         alert(inputTo);
         alert(inputCc);
         */
        // Single Select
        $(classAutocomplete).autocomplete({
            minLength: 1, // on indique qu'il faut taper au moins 1 caractère pour afficher l'autocomplétion
            source: function (request, response) {
                // Fetch data
                //var inputTo = $('.to').val();
                //alert(inputTo);
                var i = 1;
                for (let passenger of array) {
                    if (classAutocomplete == passenger)
                    {
                        var search = $(passenger).val();
                    } else
                    {
                        //var test = "search"+i;
                        if (i == 1)
                        {
                            var search1 = $(passenger).val();
                        } else if (i == 2)
                        {
                            var search2 = $(passenger).val();
                        }
                        i++;
                    }
                }
                $.ajax({
                    url: "plugins/messaging/public/ajax/autocomplete_nickname.php",
                    type: 'post',
                    dataType: "json",
                    data: 'search=' + search + '&search1=' + search1 + '&search2=' + search2,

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
                var textInput = $(classAutocomplete).val();
                var result = textInput.split(',');
                var nb = result.length;


                $('#autocomplete').val(ui.item.label); // display the selected text

                if (nb == 1)
                {
                    $(classAutocomplete).val(ui.item.value + ','); // save selected id to input
                } else
                {
                    var last = result[result.length - 1];
                    var lastLength = last.length;
                    var resultNew = textInput.substr(0, textInput.length - lastLength);
                    $(classAutocomplete).val(resultNew + ui.item.value + ','); // save selected id to input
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
    showEmailPage();
</script>