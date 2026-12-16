<script>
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
            $.ajax({
                type: 'POST',
                url: url_langues,
                dataType: 'json',h
                //data: 'url_c=' + url_c,
            }).done(function (arg)
            {
                $(langues_html).html(arg);
                $(langues_change).change(function (e)
                {
                    let langues_ok = $(this).children("option:selected").val();
                    $.ajax({
                        type: 'POST',
                        url: url_pays,
                        dataType: 'json',
                        //data: 'url_c=' + url_c,
                    }).done(function (arg)
                    {
                        $(pays_html).html(arg);
                        $(pays_change).change(function (e)
                        {
                            let pays_ok = $(this).children("option:selected").val();
                            let pays_langue = langues_ok.concat('-', pays_ok);
                        });
                    });
                });
            });
        });
    }
</script>