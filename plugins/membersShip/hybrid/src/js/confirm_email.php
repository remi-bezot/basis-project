<script>
    $(document).ready(function (e) {
        var post = $("#mailConfirmation").serialize();
        $.ajax({
            type: 'POST',
            url: "plugins/membersShip/publics/src/ajax/confirm_email.php",
            dataType: 'json', // JSON
            data: post
        }).done(function (arg) {
            $(".confirmEmail").html(arg); // affichage des résultats dans le bloc
        });
    });
</script>