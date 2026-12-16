function bbcode4(texte, previousActiveElement)
{
    document.getElementById("message").value += texte;

}

function bbcode3(texte)
{

    var bbdebut = '[url=';
    var bbfin = '[\/url]';

    //    document.getElementById("message").value+=texte;
    form_message = $('#message');

//alert($('#message').val());
    /*
     let previousActiveElement = document.activeElement; 
     // Open and close the modal 
     if (document.body.contains(previousActiveElement)) { 
     previousActiveElement.focus(); 
     } 
     */
    var input = window.document.formulaire.message;

    input.focus();

    alert(input.val());

    if (typeof document.selection != 'undefined')
    {
        var range = document.selection.createRange();
        var insText = range.text;
        range.text = bbdebut + insText + bbfin;
        range = document.selection.createRange();
        if (insText.length == 0)
        {
            range.move('character', -bbfin.length);
        } else
        {
            range.moveStart('character', bbdebut.length + insText.length + bbfin.length);
        }
        range.select();
    }

}

$(function () {

    var dialog, form,
            dialog = $("#dialog-form").dialog({
        autoOpen: false,
        height: 400,
        width: 350,
        modal: true,
        close: function () {
            //form[ 0 ].reset();
            //allFields.removeClass( "ui-state-error" );
            //alert(allFields);
            console.log(dialog.find('.validation'));
            //alert(form[1]);
        }
    });
    /*
     dialog.find( "form" ).on( "submit", function( event ) {
     event.preventDefault();
     addUser();
     });
     */

    var elemok = document.getElementById("message").focus();

    alert(elemok);

    $("#create-user").button().on("click", function (event) {
        let previousActiveElement = document.activeElement;
        //	alert(previousActiveElement);
        event.preventDefault();

        dialog.dialog("open");
    });

    $(".validation").button().on("click", function () {

        dialog.dialog("close");

        var texte = $("#texte_lien").val();
        var url_ok = $("#url").val();
//texte= (texte==null ? "" : texte);
        var insertion = "[url=" + url_ok + "]" + texte + "[/url]";
        bbcode4(insertion, previousActiveElement);
        //var input = window.document.formulaire.message;

        //var form_message = $('#message').val();
        //var form_message = $('#message');
    });

});

//  });