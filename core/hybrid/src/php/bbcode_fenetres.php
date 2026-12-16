<script>
    function ouvrir_lien_interne(langue_pays, racine)
    {
        champ = "message";
        formulaire = "formulaire_bbcode";

        //ma_palette=window.open("fonctions/palette.php","Palette_de_couleur","height=380,width=400,status=0, scrollbars=0,,menubar=0");
        ma_palette = window.open('core/hybrid/src/php/fenetre_lien_interne.php?langue_pays=' + langue_pays + '&racine=' + racine, "lien_interne", "height=380,width=400,status=0, scrollbars=0,,menubar=0");
        // on ouvre la palette

    }

    function valid_lien(couleur, texte_lien) //fonction appelée lorsqu'on valide la palette. On récupère la couleur.
    {

        var bbdebut = "[url=";
        var bbfin = "[/url]";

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
            range.text = bbdebut + couleur + bbfin + insText;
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

            input.value = input.value.substr(0, start) + bbdebut + couleur + "]" + texte_lien + bbfin + insText + input.value.substr(end);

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
        }
    }
</script>