<script>
var url_c = <?php echo json_encode($countryLanguageAbbreviated); ?>;

function forum(e,datas)
{
$(document).ready(function() {

  $('#adresse2_lab').val($('#adresse1_lab').val());
  
});


	var datas = $('form#contact').serialize();
$.ajax({
	

	
	type: 'POST',
		url: "plugins/contact/public/ajax/aj_contactjs.php",
		dataType: 'json',
		data: datas+'&url_c='+url_c,

}).done(function( arg ) {
	
$('.valid').html(arg);
e.preventDefault();

$('#contact').on('submit', function(e) {
	
e.preventDefault();

forum(e,datas);


});


});
}



$(document).ready(function(e) {

	$.ajax({
	type: 'POST',
		url: "plugins/contact/public/ajax/aj_contactjs.php",
		dataType: 'json',
		data: 'url_c='+url_c,

}).done(function( arg ) {
	
$('.valid').html(arg);
	
$('#contact').on('submit', function(e) {
	
var datas = '';
	
e.preventDefault();
	
forum(e,datas);


});
});
});

</script>