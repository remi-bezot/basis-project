<script>
    
var languageCountryAbbreviated = <?php echo json_encode($langageCountryAbbreviated); ?>;
var languageCountryId = <?php echo json_encode($langageCountryId); ?>;
var urlTitle = <?php echo json_encode($urlTitle); ?>;

function registerSubmit(url,submit,form,view)
{
    
    $(submit).on('click',function(e){
e.preventDefault();
    //var action = $('#inscription').val();
    var post = $(form).serialize();
    //alert(post);
    $.ajax({
	type: 'POST',
		url: url,
		dataType: 'json', // JSON
		//data: 'langue_pays_abrege='+langue_pays_abrege+'&langue_pays_id='+langue_pays_id+'&titre_url='+titre_url+'&action='+action+'&post='+post,
                data: post+'&langue_pays_abrege='+languageCountryAbbreviated+'&langue_pays_id='+languageCountryId+'&titre_url='+urlTitle,

}).done(function( arg ) {

$(view).html(arg); // affichage des résultats dans le bloc
//$('#adresse2_lab').val($('#adresse1_lab').val());
returnForm(url,submit,form,view);
//registerSubmit();
});
//window.location.replace(racine+'/'+langue_pays_abrege+'/'+racine_titre);
});

}

function returnForm(url,submit,form,view)
{
    $('.returnForm').on('click',function(e){
e.preventDefault();
var post = $('form.returnForm').serialize();
    //alert(post);
    $.ajax({
	type: 'POST',
		url: url,
		dataType: 'json', // JSON
		//data: 'langue_pays_abrege='+langue_pays_abrege+'&langue_pays_id='+langue_pays_id+'&titre_url='+titre_url+'&action='+action+'&post='+post,
                data: post+'&langue_pays_abrege='+languageCountryAbbreviated+'&langue_pays_id='+languageCountryId+'&titre_url='+urlTitle,

}).done(function( arg ) {

$(view).html(arg); // affichage des résultats dans le bloc

registerSubmit(url,submit,form,view);
});
    });
}

//$('#registerSubmit').on('click',function(e){
//e.preventDefault();

//});

function authentication(url,submit,form,view)
{
    $(document).ready(function (e) {

$.ajax({
	type: 'POST',
		url: url,
		dataType: 'json', // JSON
		data: 'langue_pays_abrege='+languageCountryAbbreviated+'&langue_pays_id='+languageCountryId+'&titre_url='+urlTitle,

}).done(function( arg ) {

$(view).html(arg); // affichage des résultats dans le bloc
$('#adresse2_lab').val($('#adresse1_lab').val());
registerSubmit(url,submit,form,view);
});
});
}

</script>