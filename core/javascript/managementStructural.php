<script>
    function insertInterfacesClasses(url)
    {
        $('.insertInterfacesClassesSubmit').on("click", function (e)
        {
            e.preventDefault();
            //let classShow = $(this).siblings('.returnPlugin');

            //let parentClassForm = $(this).parent('.desactivationPluginForm');
            //let classShow = $(parentClassForm).siblings('.returnPlugin');
            //let parentClassShow = $(parentClassForm).parent('.content');

            $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json', // JSON
                data: $(this).parent().serialize(),

            }).done(function (arg)
            {
                $("#content").html(arg);
                $('.validateDesactivationSubmit').on("click", function (e)
                {
                    e.preventDefault();
                    var formSerialize = $(this).parent().serialize();
                    $.ajax({
                        type: 'POST',
                        url: url,
                        dataType: 'json', // JSON
                        data: formSerialize,

                    }).done(function (arg)
                    {
                        $(classShow).html(arg['return']);
                        if (arg['status'] === 1)
                        {
                            showPlugins("core/ajax/showPlugins.php", formSerialize, parentClassShow);
                        }
                    });

                });
                $('.cancelDesactivationSubmit').on("click", function (e)
                {
                    e.preventDefault();
                    classShow.empty();
                });
                //desactivationPlugin(url);
            });
        });
    }

    function checkAll()
    {
        $(document).ready(function () {
            $('#cocherTout').click(function () { // clic sur la case cocher/decocher

                var cases = $("#casesGroup").find(':checkbox'); // on cherche les checkbox qui dépendent de la liste 'cases'
                if (this.checked) { // si 'cocheTout' est coché
                    cases.prop('checked', true); // on coche les cases
                    //$('#cocheText').html('Tout decocher'); // mise à jour du texte de cocheText
                } else { // si on décoche 'cocheTout'
                    cases.prop('checked', false);// on coche les cases
                    //$('#cocheText').html('Cocher tout');// mise à jour du texte de cocheText
                }

            });

        });
    }

    function automateMethodShow(url)
    {
        $('#automateButtonShow').on("click", function (e) {
            $('#showAutomate').show();
            var status = 1;
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json', // JSON
                data: "status=" + status,

            }).done(function (arg)
            {
                $("#automateButtonShow").replaceWith(arg);
                automateMethodHidde(url);
            });
        });
    }

    function automateMethodHidde(url)
    {
        $('#automateButtonHidde').on("click", function (e) {
            $('#showAutomate').hide();
            var status = 2;
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json', // JSON
                data: "status=" + status,

            }).done(function (arg)
            {
                $("#automateButtonHidde").replaceWith(arg);
                automateMethodShow(url);
            });
        });
    }

    function showMethod(url)
    {
        $('.buttonReturnAnalyzisMethod').on("click", function (e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json', // JSON
                data: $(this).parent().serialize(),

            }).done(function (arg)
            {
                $('#contentMethod').replaceWith(arg);
                insertMethod(url);
                automateMethodShow("core/ajax/automateMethod.php");
                automateMethodHidde("core/ajax/automateMethod.php");
                checkAll();
                //automateMethodShow(url);
            });
        });
    }

    function insertMethod(url)
    {
        //let form = $(this).parent();
        $('.submitInsertMethod').on("click", function (e)
        {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json', // JSON
                data: $(this).parent().serialize(),

            }).done(function (arg)
            {
                $('#contentMethod').replaceWith(arg);
                showMethod("core/ajax/insertMethod.php");
            });
        });
    }

    function countriesLanguagesCreateInformations(
            url_langues,
            url_pays,
            langues_html,
            langues_change,
            pays_html,
            pays_change)
    {
        $(document).ready(function (e)
        {
            $(langues_change).change(function (e)
            {
                $('.pluginsForm').empty();
                var langues_ok = $(this).children("option:selected").val();
                $.ajax({
                    type: 'POST',
                    url: url_pays,
                    dataType: 'json',
                    data: 'countryAbbreviatedSelected=' + langues_ok,
                }).done(function (arg)
                {
                    $(pays_html).html(arg);
                    $(pays_change).change(function (e)
                    {
                        var pays_ok = $(this).children("option:selected").val();
                        if (pays_ok !== "" && langues_ok !== "")
                        {
                            managementPlugins("core/ajax/pluginsSelected.php", pays_ok, langues_ok);
                        } else
                        {
                            $('.pluginsForm').empty();
                        }
                    });
                });
            });

        });
    }

    function managementPlugins(
            url, country, language
            )
    {
        $.ajax({
            type: 'POST',
            url: url,
            dataType: 'json',
            data: 'countryAbbreviatedSelected=' + country + '&languageAbbreviatedSelected=' + language,
        }).done(function (arg)
        {
            $('.pluginsForm').html(arg);
        });
    }

    function managementTypesSlugsGroups(url)
    {
        $.ajax({
            type: 'POST',
            url: url,
            dataType: 'json',
            //data: 'countryAbbreviatedSelected=' + country + '&languageAbbreviatedSelected=' + language,
        }).done(function (arg)
        {
            $('.selectionTypesSlugGroup').html(arg);
        });
    }

    function managementSlugGroups()
    {
        countriesLanguagesCreateInformations(
                "plugins/multiLanguage/privates/src/ajax/aj_langues_formulaires_traduction.php",
                "core/ajax/countrySelected.php",
                ".languagesTranslationForm",
                "#languagesForm",
                ".selectionCountries",
                "#countriesForm"
                );
        managementTypesSlugsGroups("core/ajax/showTypesSlugGroup.php");
    }

    $(document).ready(function ()
    {
        insertInterfacesClasses("core/ajax/insertInterfacesClasses.php");
        checkAll();
        $('#showAutomate').hide();
        automateMethodShow("core/ajax/automateMethod.php");
        automateMethodHidde("core/ajax/automateMethod.php");
        insertMethod("core/ajax/insertMethod.php");
        managementSlugGroups();
    });
</script>