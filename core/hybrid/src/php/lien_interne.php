<script>
    function valid_couleur(couleur) //fonction appelée lorsqu'on valide la palette. On récupère la couleur.
    {

        var bbdebut = "[couleur=";
        var bbfin = "[couleur]";

        /*
         function couleur($texte) {
         return preg_replace("#\[color\](.*?)\[/color\]#si", "<col>\\1</col>", $texte);
         }
         */
        var input = window.document.formulaire.message;
        input.focus();
        if (typeof document.selection != 'undefined')
        {
            var range = document.selection.createRange();
            var insText = range.text;
            range.text = bbdebut + couleur + insText + bbfin;
            range = document.selection.createRange();
            if (insText.length == 0)
            {
                range.move('character', -bbfin.length);
            } else
            {
                range.moveStart('character', bbdebut.length + insText.length + bbfin.length);
            }
            range.select();
        } else if (typeof input.selectionStart != 'undefined')
        {
            var start = input.selectionStart;
            var end = input.selectionEnd;
            var insText = input.value.substring(start, end);

            var donnees = insText.match(/\[couleur=(.*?)\]/ig); // tu remarques les parenthèses et le g

            if (insText.indexOf("couleur") != -1)
            {
                var insText = insText.replace(donnees[0], bbdebut + couleur + "XYZ" + "]");
                input.value = input.value.substr(0, start) + insText + input.value.substr(end);

            } else if (insText.indexOf("XYZ") != -1)
            {
//var donnees = insText.match(/\[couleur=#(.*?)\]/ig); // tu remarques les parenthèses et le g
//alert(donnees[0]);
                var couleur = couleur.replace('#', '');
                var insText = insText.replace(insText, couleur + "XYZ");

                input.value = input.value.substr(0, start) + insText + input.value.substr(end);

//var donnees = bbdebut.match(/\[couleur=(.*?)\]/ig); // tu remarques les parenthèses et le g
                /*
                 var insText = bbdebut.replace('[couleur=#', '');
                 var insText = insText.replace(']', '');
                 input.value = input.value.substr(0, start) + insText + input.value.substr(end);
                 */
            } else
            {
                input.value = input.value.substr(0, start) + bbdebut + couleur + "XYZ" + "]" + insText + bbfin + input.value.substr(end);
            }

            var pos;

            if (insText.length == 0)
            {
                pos = start + bbdebut.length;
            } else
            {
                pos = start + bbdebut.length + insText.length + bbfin.length;
            }
            input.selectionStart = pos;
            input.selectionEnd = pos;
        } else
        {
            var pos;
            var re = new RegExp('^[0-9]{0,3}$');
            while (!re.test(pos))
            {
                pos = prompt("insertion (0.." + input.value.length + "):", "0");
            }
            if (pos > input.value.length)
            {
                pos = input.value.length;
            }
            var insText = prompt("Veuillez taper le texte");
            if (insText.indexOf("couleur") != -1)
            {
//var chn = insText;
                var insText = insText.replace(donnees[0], bbdebut);
                input.value = input.value.substr(0, start) + insText + input.value.substr(end);

            } else
            {
                input.value = input.value.substr(0, pos) + bbdebut + insText + bbfin + input.value.substr(pos);
            }
        }

//bbcode("col","/col");

//alert(text+document.forms[formulaire].elements[champ].value);



        //document.forms[formulaire].elements[champ].value=text+couleur;

    }

</script>