<script>
    function clicPublish()
    {
        $('.publish').on("click", function (e)
        {
            e.preventDefault();
            var datas = $(this).serialize();

            $.ajax({
                type: 'POST',
                url: "plugins/blog/privates/src/ajax/commentsManagement.php",
                dataType: 'json', // JSON
                data: datas
            }).done(function (arg)
            {
                $('.comments').html(arg); // affichage des résultats dans le bloc
                functionscallBack();
            });
        });
    }

    function clicDelete()
    {
        $('.delete').on("click", function (e)
        {
            e.preventDefault();
            var datas = $(this).serialize();

            $.ajax({
                type: 'POST',
                url: "plugins/blog/privates/src/ajax/commentsManagement.php",
                dataType: 'json', // JSON
                data: datas
            }).done(function (arg)
            {
                $('.comments').html(arg); // affichage des résultats dans le bloc
                functionscallBack();
            });
        });
    }

    function clicReport()
    {
        $('.report').on("click", function (e)
        {
            e.preventDefault();
            var datas = $(this).serialize();

            $.ajax({
                type: 'POST',
                url: "plugins/blog/privates/src/ajax/commentsManagement.php",
                dataType: 'json', // JSON
                data: datas
            }).done(function (arg)
            {
                $('.comments').html(arg); // affichage des résultats dans le bloc
                functionscallBack();
            });
        });
    }

    function clicDisable()
    {
        $('.disable').on("click", function (e)
        {
            e.preventDefault();
            var datas = $(this).serialize();

            $.ajax({
                type: 'POST',
                url: "plugins/blog/privates/src/ajax/commentsManagement.php",
                dataType: 'json', // JSON
                data: datas
            }).done(function (arg)
            {
                $('.comments').html(arg); // affichage des résultats dans le bloc
                functionscallBack();
            });
        });
    }

    function clicReactivate()
    {
        $('.reactivate').on("click", function (e)
        {
            e.preventDefault();
            var datas = $(this).serialize();

            $.ajax({
                type: 'POST',
                url: "plugins/blog/privates/src/ajax/commentsManagement.php",
                dataType: 'json', // JSON
                data: datas
            }).done(function (arg)
            {
                $('.comments').html(arg); // affichage des résultats dans le bloc
                functionscallBack();
            });
        });
    }

    function functionscallBack()
    {
        clicPublish();
        clicDelete();
        clicReport();
        clicDisable();
        clicReactivate();
        clic_lien_num("plugins/blog/privates/src/ajax/commentsManagement.php");
    }

    $(document).ready(function (e)
    {
        $.ajax({
            type: 'POST',
            url: "plugins/blog/privates/src/ajax/commentsManagement.php",
            dataType: 'json', // JSON
        }).done(function (arg)
        {
            $('.comments').html(arg); // affichage des résultats dans le bloc
            functionscallBack();
        });
    });
</script>