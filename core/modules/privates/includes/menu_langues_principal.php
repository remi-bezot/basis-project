<div id="pays_langues">
    <div class="langues"></div>
    <div class="pays"></div>
</div>
<script>
    var url_c = <?php echo json_encode($countryLanguageAbbreviated); ?>;

    $(document).ready(function (e) {
        $.ajax({

            type: 'POST',
            url: "modules/ajax/aj_langues_principal.php",
            dataType: 'json',
            data: 'url_c=' + url_c,

        }).done(function (arg) {

            $('.langues').html(arg);

            $("#langues").change(function (event) {

                var langues_ok = $(this).children("option:selected").val();

                $.ajax({

                    type: 'POST',
                    url: "modules/ajax/aj_pays_principal.php",
                    dataType: 'json',
                    data: 'url_c=' + url_c,

                }).done(function (arg) {

                    $('.pays').html(arg);

                    $("#pays").change(function (event) {

                        var pays_ok = $(this).children("option:selected").val();

                        var pays_langue = langues_ok.concat('-', pays_ok);

                        window.location.href = 'http://localhost/site_entreprise/' + pays_langue + '\/principal';

                    });

                });

            });
        });
    });

</script>