<script>
    function desactivationPlugin(url)
    {
        $('.desactivationPluginSubmit').on("click", function (e)
        {
            e.preventDefault();
            //let classShow = $(this).siblings('.returnPlugin');

            let parentClassForm = $(this).parent('.desactivationPluginForm');
            let classShow = $(parentClassForm).siblings('.returnPlugin');
            let parentClassShow = $(parentClassForm).parent('.content');

            $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json', // JSON
                data: $(this).parent().serialize(),
                //data: 'managementPluginId=' + pluginId,

            }).done(function (arg)
            {
                $(classShow).html(arg);
                //$('.returnPlugin').html(arg);
                //$('.returnPlugin').html.(arg);
                $('.validateDesactivationSubmit').on("click", function (e)
                {
                    e.preventDefault();
                    let formSerialize = $(this).parent().serialize();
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
            });
        });
    }

    function reactivationPlugin(url)
    {
        $('.reactivationPluginSubmit').on("click", function (e)
        {
            e.preventDefault();
            let parentClassForm = $(this).parent('.reactivationPluginForm');
            let classShow = $(parentClassForm).siblings('.returnPlugin');
            let parentClassShow = $(parentClassForm).parent('.content');
            $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json', // JSON
                data: $(this).parent().serialize(),
                //data: 'managementPluginId=' + pluginId,

            }).done(function (arg)
            {
                $(classShow).html(arg);
                $('.validateReactivationSubmit').on("click", function (e)
                {
                    e.preventDefault();
                    let formSerialize = $(this).parent().serialize();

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
                $('.cancelReactivationSubmit').on("click", function (e)
                {
                    e.preventDefault();
                    classShow.empty();
                });
            });
        });
    }

    function showPlugins(url, formSerialize, parentClassShow)
    {
        $.ajax({
            type: 'POST',
            url: url,
            dataType: 'json', // JSON
            //data: formSerialize,
            data: formSerialize,

        }).done(function (arg)
        {
            $(parentClassShow).html(arg);
            desactivationPlugin("core/ajax/pluginDesactivation.php");
            reactivationPlugin("core/ajax/pluginReactivation.php");
        });
    }

    function addPlugins(url)
    {
        $('.submitAddPluginSubmit').on("click", function (e)
        {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json', // JSON
                data: $(this).parent().serialize(),

            }).done(function (arg)
            {
                $('#contentPlugins').html(arg);
                $('.returnAddPluginSubmit').on("click", function (e)
                {
                    e.preventDefault();
                    $.ajax({
                        type: 'POST',
                        url: url,
                        dataType: 'json', // JSON
                        data: $(this).parent().serialize(),

                    }).done(function (arg)
                    {
                        $('#contentPlugins').html(arg);
                        addPlugins(url);
                    });
                });

            });

        });
        /*
         $('.more').on("click", function (e)
         {
         let cloned = $('.contentMore').clone();
         //let copieCloned = $(cloned).find('.pluginName');
         //let finalCloned = copieCloned.empty();
         //console.log(finalCloned.find('.contentMore'));
         e.preventDefault();
         $('.showMore').html(cloned);
         
         });
         */
    }

    $(document).ready(function ()
    {
        addPlugins("core/ajax/pluginAdd.php");
        desactivationPlugin("core/ajax/pluginDesactivation.php");
        reactivationPlugin("core/ajax/pluginReactivation.php");
    });
</script>