<script>
    var countryLanguageAbbreviated = <?php echo json_encode($countryLanguageAbbreviated); ?>;
    var countryLanguageId = <?php echo json_encode($countryLanguageId); ?>;
    var urlTitle = <?php echo json_encode($urlTitle); ?>;

    function registerSubmit(url, submit, form, view)
    {
        $(submit).on('click', function (e) {
            e.preventDefault();

            var post = $(form).serialize();

            $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json', // JSON
                data: post + '&langue_pays_abrege=' + countryLanguageAbbreviated + '&langue_pays_id=' + countryLanguageId + '&titre_url=' + urlTitle,

            }).done(function (arg) {

                $(view).html(arg);

                returnForm(url, submit, form, view);

            });

        });

    }

    function returnForm(url, submit, form, view)
    {
        $('.returnForm').on('click', function (e) {
            e.preventDefault();
            var post = $('form.returnForm').serialize();

            $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json', // JSON
                data: post + '&langue_pays_abrege=' + countryLanguageAbbreviated + '&langue_pays_id=' + countryLanguageId + '&titre_url=' + urlTitle,

            }).done(function (arg) {

                $(view).html(arg);

                registerSubmit(url, submit, form, view);
            });
        });
    }

    function authentication(url, submit, form, view)
    {
        $(document).ready(function (e) {

            $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json', // JSON
                data: 'langue_pays_abrege=' + countryLanguageAbbreviated + '&langue_pays_id=' + countryLanguageId + '&titre_url=' + urlTitle,

            }).done(function (arg) {

                $(view).html(arg);
                $('#adresse2_lab').val($('#adresse1_lab').val());
                registerSubmit(url, submit, form, view);
            });
        });
    }

</script>