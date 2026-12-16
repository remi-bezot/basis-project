function recherche_langue_pays(url_langues,url_pays,langues_html,langues_change,pays_html,pays_change,url_location=false,group=false)
{
    $(document).ready(function(e)
    {
	$.ajax({
            type: 'POST',
            url: url_langues,
            dataType: 'json',
            data: 'url_c='+url_c+'&group='+group,
	}).done(function (arg)
	{
            $(langues_html).html(arg);
            $(langues_change).change(function (event)
            {
		var langues_ok = $(this).children("option:selected").val();
		$.ajax({
                    type: 'POST',
                    url: url_pays,
                    dataType: 'json',
                    data: 'url_c='+url_c+'&group='+group,
		}).done(function (arg)
                {
                    $(pays_html).html(arg);
                    $(pays_change).change(function (event)
                    {
                        var pays_ok = $(this).children("option:selected").val();
                        var pays_langue = langues_ok.concat('-', pays_ok);

                        if(url_location !== false)
                        {
                            window.location.href = 'http://cmsv2/'+pays_langue+'/'+url_location;
                        }
                        else
                        {
                            window.location.href = 'http://cmsv2/'+pays_langue+'/';
                        }
			});
                });
            });
	});
    });
}