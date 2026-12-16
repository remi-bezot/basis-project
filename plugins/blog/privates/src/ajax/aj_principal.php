<script>
    function gestion_pages()
    {
        $(document).ready(function (e)
        {
            var variable2 = <?php echo json_encode($_POST); ?>;
            $.ajax({
                type: 'POST',
                url: "plugins/partie_blog/prive/php/recherche_menu.php",
                dataType: 'json',
                data: variable2,
            }).done(function (arg)
            {
                $('.affichage_administration_pages').html(arg);
            });
        });
    }
    gestion_pages();
</script>