<script>
$(document).ready(function (e)
{
    clic_lien_num();
    
    $('.publish').on("click", function (e)
    {
	e.preventDefault();
        var commentId = $(this).children(".commentId").val();
    });
    
    $('.delete').on("click", function (e)
    {
	e.preventDefault();
        var commentId = $(this).children(".commentId").val();
    });
    
    $('.report').on("click", function (e)
    {
	e.preventDefault();
        var commentId = $(this).children(".commentId").val();
    });
    
    $('.disable').on("click", function (e)
    {
	e.preventDefault();
        var commentId = $(this).children(".commentId").val();
    });
    
    $('.reactivate').on("click", function (e)
    {
	e.preventDefault();
        var commentId = $(this).children(".commentId").val();
    });
});
</script>