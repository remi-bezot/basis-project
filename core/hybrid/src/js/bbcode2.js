function bbcode(bbdebut, bbfin)
{
    var formulaire1 = $('#message').val();
    alert(formulaire1);
    var input = window.document.formulaire.message;

input.focus();
var alignementok = 0;
var start = input.selectionStart;
var end = input.selectionEnd;
var insText = input.value.substring(start, end);

if(typeof input.selectionStart != 'undefined')
{
if(alignementok == 0)
{
input.value = input.value.substr(0, start) + bbdebut + insText + bbfin + input.value.substr(end);
}
}
}
$('.alignement').on("click", function (e) {
    e.preventDefault();

    var valeur = $(this).val();

    if (valeur == 'Aligner à gauche') {
        var bbdebut = '[align=leftY]';
    }
    if (valeur == 'Aligner au centre') {
        var bbdebut = '[align=centerY]';
    }
    if (valeur == 'Aligner à droite') {
        var bbdebut = '[align=rightY]';
    }

    var bbfin = '[/align]';
    var input = window.document.formulaire.message;
    input.focus();
    var start = input.selectionStart;
    var end = input.selectionEnd;
    var insText = input.value.substring(start, end);



    if (insText.indexOf("[align=") != -1) {

        var regdeb = new RegExp("\[align=(.*)\](.*)\[\/align\]", "ig");
        resalign = insText.split(regdeb);

        if (resalign[1] !== undefined) {

            var regbonalign = new RegExp("\\S\\[align=[A-Za-z0-9_]+\\]", "ig");
            var regbon2align = new RegExp("\\[\\/align\\]\\S", "ig");

            var reg3align = new RegExp("\\[align=[a-zA-Z]+\\]", "ig");
            var reg2align = new RegExp("\\[\\/align\\]", "ig");

            var baalign = insText.match(regbonalign);
            var ba2align = insText.match(regbon2align);

            if (baalign == null) {
                res2align = insText.replace(reg3align, '');
            }
            else {
                res2align = insText.replace(reg3align, ' ');
            }

            if (ba2align == null) {
                res3align = res2align.replace(reg2align, '');
            }
            else {
                res3align = res2align.replace(reg2align, ' ');
            }

            input.value = input.value.substr(0, start) + bbdebut + res3align + bbfin + input.value.substr(end);
        }
        else {

            var donnees = insText.match(/\[align=(.*?)\]/ig); // tu remarques les parenthèses et le g

            var insText = insText.replace(donnees[0], bbdebut);

            input.value = input.value.substr(0, start) + insText + input.value.substr(end);
        }
    }
    else if (insText.indexOf("leftY") != -1 || insText.indexOf("centerY") != -1 || insText.indexOf("rightY") != -1) {

        var donnees = bbdebut.match(/\[align=(.*?)\]/ig); // tu remarques les parenthèses et le g
        var insText = bbdebut.replace('[align=', '');
        var insText = insText.replace(']', '');

        input.value = input.value.substr(0, start) + insText + input.value.substr(end);
    }
    else {

        input.value = input.value.substr(0, start) + bbdebut + insText + bbfin + input.value.substr(end);
    }


});