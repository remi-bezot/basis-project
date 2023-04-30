<?php
declare(strict_types=1);
namespace StructureBase\mixte\classes ;

class GestionBbCode implements GestionBbCodeInterface
{
    function bbcode_include($countryLangageAbbreviated,$formulaire,$champsReception,$racine)
    {
        $bbcode='
        <fieldset><legend>Mise en forme</legend>
        <input type="button" id="gras" name="gras" value="Gras" onClick="policeStyle(\'#message\', \'b\');return(false)" />
        <input type="button" id="italic" name="italic" value="Italic" onClick="policeStyle(\'#message\', \'i\');return(false)" />
        <input type="button" id="souligne" name="souligne" value="Souligné" onClick="policeStyle(\'#message\',\'u\');return(false)" />
        <input type="button" id="barre" name="barre" value="Barré" onClick="policeStyle(\'#message\',\'s\');return(false)" />
        <input type="button" id="aligner_gauche" class="alignement" name="aligner_gauche" value="Gauche" onClick="addBbcode(\'\',\'[align=left]\', \'[/align]\',\'left\');return(false)" />
        <input type="button" id="aligner_centre" class="alignement" name="aligner_centre" value="Centre" onClick="addBbcode(\'\',\'[align=center]\', \'[/align]\',\'center\');return(false)"/>
        <input type="button" id="aligner_droite" class="alignement" name="aligner_droite" value="Droite" onClick="addBbcode(\'\',\'[align=right]\', \'[/align]\',\'right\');return(false)"/>
        <input type="button" id="couleur" name="couleur" value="Ouvrir la palette" onclick="ouvrir_palette(\''.$formulaire.'\',\''.$champsReception.'\')" />
        <input type="button" id="lien_externe" name="lien_externe" value="Lien externe" onClick="addBalises(\'#message\',\'[url ext=]\', \'[/url]\');return(false)" />
        <input type="button" id="lien_interne" name="lien_interne" value="Lien interne" onClick="addBalises(\'#message\',\'[url=]\', \'[/url]\');return(false)" />
        <select id="bbcode1">
	    <option value="">Taille</option>
	    <option value="10">10px</option>
	    <option value="11">11px</option>
	    <option value="12">12px</option>
	    <option value="14">14px</option>
	    <option value="16">16px</option>
	    <option value="18">18px</option>
	    <option value="20">20px</option>
	    <option value="24">24px</option>
        </select>
        </fieldset>
        ';
        unset($countryLangageAbbreviated);
        return $bbcode;
    }

    function code($texte)
    {
        if(!empty($texte))
        {
        $texte=preg_replace("/(\[url\]http)(.[^\"\'\(\)\<\>\]\[]*?)(\[\/url\])/i", "<a href=\"http\\2\">http\\2</a>", $texte);
        $texte=preg_replace("/(\[url=(.[^\"\'\(\)\<\>\]\[]*?)\])(.*?)(\[\/url\])/i", "<a href=\"\\2/\">\\3</a>", $texte);
        $texte=preg_replace("/(\[url ext=(.[^\"\'\(\)\<\>\]\[]*?)\])(.*?)(\[\/url\])/i", "<a href=\"\\2\" target=\"_blank\">\\3</a>", $texte);

        //$texte=preg_replace('#(\[color=(.*)\](.*)\[/color\])#ui','$2',$texte);

        $texte=preg_replace('#\[color=(.*)\](.*)\[/color\]#Us','<font color="$1">$2</font>',$texte);

        /*
        $texte=preg_replace("/(\[color=([#a-zA-Z0-9]*)\])/i", "<span style=\"color:\\$2\">", $texte);
        $texte=str_replace("[/color]", "</span>", $texte);
        */

        $texte = str_replace('[quote]','<br><br>Citation:<br><br><table border="1" cellspacing="3" cellpadding="1" bgcolor="#FDCA00" width="300" height="100%" align="center" bordercolor="#000000" style="border-collapse:collapse"><tr><td><font class="texte">',$texte);
        $texte = str_replace('[/quote]','</font></td></tr></table>',$texte);
		//$texte = preg_replace('#\[(b|u|s|i)\](.+?)\[/(b|u|s|i)\]#s', '<$1>$2</$3> ', $texte);
        $texte = preg_replace('/\[b\](.*)\[\/b\]/Us', '<strong>$1</strong>', $texte);
        $texte = preg_replace('/\[u\](.*)\[\/u\]/Us', '<u>$1</u>', $texte);
        $texte = preg_replace('/\[s\](.*)\[\/s\]/Us', '<s>$1</s>', $texte);
        $texte = preg_replace('/\[i\](.*)\[\/i\]/Us', '<em>$1</em>', $texte);
        $texte = preg_replace('/\[sub\](.*)\[\/sub\]/Us', '<sub>$1</sub>', $texte);
        $texte = preg_replace('/\[sup\](.*)\[\/sup\]/Us', '<sup>$1</sup>', $texte);
        //$texte = preg_replace('`\[h1\](.+)\[/h1\]`isU', '<h1>$1</h1>', $texte);
        $texte = preg_replace('`\[h2\](.+)\[/h2\]`isU', '<h2 class = "titre2">$1</h2>', $texte);
        $texte = preg_replace('`\[h3\](.+)\[/h3\]`isU', '<h3>$1</h3>', $texte);

        $texte = str_replace('[glow]','<div style="width:100%;filter:glow(color=#000000,strength=1);">',$texte) ;
        $texte = str_replace('[/glow]','</div>',$texte) ;
        $texte = str_replace('[code]','<br><br>Code:<br><br><table><tr id="code"><td><font class="codebox">',$texte);
        $texte = str_replace('<?php', "111",$texte);
        $texte = str_replace('[/code]','</font></td></tr></table>',$texte);

        // Bloc des balises [strike]-[/strike]
        $texte = preg_replace('#\[strike](.+?)\[/strike]#si','<span style="texte-decoration:line-through;">$1</span>',$texte);

        // Bloc des balises [overline]-[/overline]
        $texte = preg_replace('#\[overline](.+?)\[/overline]#si','<span style="texte-decoration:overline;">$1</span>',$texte);

        $texte = preg_replace('#\[img=(.+?)](.+?)\[/img]#si','<img src="$1" alt="$2"/>',$texte);

        // Bloc des balises [mail]-[/mail]
        $texte = preg_replace('#\[mail=(.+?)](.+?)\[/mail]#si','<a href="mailto:$1">$2</a>',$texte);

        $texte = preg_replace('#\[tel=(.+?)](.+?)\[/tel]#si','<a href="tel:$1">$2</a>',$texte);





        /*
        $texte = preg_replace('#\n{0,}\[p\]#','<p>',$texte);
        $texte = preg_replace('#\[/p\]\n{0,}#','</p>',$texte);
        */
        // Bloc des balises [size]-[/size]
        $texte = preg_replace('#\[size=([0-9]{1,2})](.+?)\[/size]#Usi','<font size="$1px">$2</font>',$texte);
        $texte = preg_replace('#\[font=(.+?)](.+?)\[/font]#si','<font face="$1">$2</font>',$texte);

        // Bloc des balises [thick]-[/thick]
        $texte = preg_replace('#\[thick=([0-9]{1,3})](.+?)\[/thick]#si','<span style="font-weight:$1px;">$2</span>',$texte);

        // Bloc des balises [style]-[/style]
        $texte = preg_replace('#\[style=(normal|italique|oblique)](.+?)\[/style]#si','<span style="font-style:$1;">$2</span>',$texte);

        // Bloc des balises [weight]-[/weight]
        $texte = preg_replace('#\[weight=(lighter|bold|bolder)](.+?)\[/weight]#si','<span style="font-weight:$1;">$2</span>',$texte);
        // Bloc des balises [font]-[/font]
        

        // Bloc des balises [decoration]-[/decoration]
        $texte = preg_replace('#\[decoration=(underline|line-through|overline|blink)](.+?)\[/decoration]#si','<span style="font-weight:$1;">$2</span>',$texte);

        // Bloc des balises [list]-[/list]
        $texte = preg_replace('`\[list=(circle|disc|square|i)](.+?)\[/list]`si','<ul type="$1">$2</ul>',$texte);
        $texte = preg_replace('`\[list](.+?)\|/list]`si','<ul>$1</ul>',$texte);

        // Bloc des balises [*]
        $texte = preg_replace('`\[\*=(circle|disc|square|i)](.+?)`si','<li type="$1">$2',$texte);
        $texte = preg_replace('`\[\*](.+?)`si','<li>$1',$texte);

        $texte = preg_replace('`\[spoil\](.+)\[/spoil\]`isU', '<span class="spoilertexte">texte caché : cliquez sur le cadre pour l\'afficher</span>
        <div class="spoiler" onclick="switch_spoiler(this)"><div class="spoiler3">$1</div></div>', $texte);

        $texte = preg_replace('`\[ul\](.+)\[/ul\]`isU', '<ul>$1</ul>', $texte);
        $texte = preg_replace('`\[li\](.+)\[/li\]`isU', '<li>$1</li>', $texte);
        $texte = preg_replace('`\[table\](.+)\[/table\]`isU', '<table>$1</table>', $texte);

        //video youtube 2
        $texte = str_replace('http://dai.ly/', '', $texte);

        $texte = preg_replace("`\[dy](.+)\[/dy\]`isU", "<object>
        <param name=\"movie\" value=\"http://www.dailymotion.com/swf/\\$1\"</param><param name=\"allowFullScreen\" value=\"true\"></param><param name=\"allowscriptAccess\" value=\"always\"></param><embed src=\"http://www.dailymotion.com/swf/$1\" type=\"application/x-shockwave-flash\" allowFullScreen=\"true\" width='480' height ='360' allowscriptAccess=\"always\"></embed></object>", $texte);

        //video youtube 2
        $pattern = preg_quote('https://www.youtube.com/watch?v=', '`');
        $texte = preg_replace("`{$pattern}`i",'https://www.youtube.com/v/', $texte);
        $texte = preg_replace('`\[youtube\](.+)\[/youtube\]`isU', '
        <object width="80%" height="400"><param name="movie" value="$1&amp;hl=fr_FR&amp;fs=1"></param><param name="allowFullScreen" value="true"></param><param name="allowscriptaccess" value="always"></param><embed src="$1&amp;hl=fr_FR&amp;fs=1"type="application/x-shockwave-flash" allowscriptaccess="always" allowfullscreen="true" width="80%" height="400"></embed></object>', $texte);

        preg_replace("#\[html\](.*?)\[/html\]#si", "<span class=\"html\">\\1</span>", $texte);
        //$texte = preg_replace('#\[/p\]\n\[p\]#s', '[/p][p]', $texte);
        //$texte = preg_replace('#\[p\]\[align=(left|center|right|justify)\](.+?)\[/align\]\[/p\]\n{1,2}#s', '<p class="bbcode$1">$2</p> ', $texte);
        //$texte = preg_replace('#\[p\](.*)\[/p\]\n{1,2}#s', '<p>$1</p>', $texte);


        $texte = preg_replace('#\[(left|center|right|justify)\](.+?)\[/(left|center|right|justify)\]#s', '<div align="$1">$2</div> ', $texte);
        //$texte = preg_replace('#\[p\](.*)\[/p\]#s', '<p>$1</p>', $texte);

        //$texte = preg_replace('#\n{1,}#','<br/>',$texte);
        //unset($pattern);
        
            return nl2br($texte);
        }
    }

    function code_apercu($texte)
    {
        $texte=preg_replace("/(\[url\]http)(.[^\"\'\(\)\<\>\]\[]*?)(\[\/url\])/i", "$3", $texte);
        $texte=preg_replace("/(\[url=(.[^\"\'\(\)\<\>\]\[]*?)\])(.*?)(\[\/url\])/i", "$3", $texte);
        $texte=preg_replace("/(\[url ext=(.[^\"\'\(\)\<\>\]\[]*?)\])(.*?)(\[\/url\])/i", "$3", $texte);

        $texte=preg_replace("/(\[color=([#a-zA-Z0-9]*)\])/i", "", $texte);
        $texte=str_replace("[/color]", "", $texte);

        $texte = str_replace('[quote]','<br><br>Citation:<br><br><table border="1" cellspacing="3" cellpadding="1" bgcolor="#FDCA00" width="300" height="100%" align="center" bordercolor="#000000" style="border-collapse:collapse"><tr><td><font class="texte">',$texte);
        $texte = str_replace('[/quote]','</font></td></tr></table>',$texte);
        $texte = preg_replace('/\[u\](.*)\[\/u\]/', '$1', $texte);
	    $texte = preg_replace('/\[b\](.*)\[\/b\]/', '$1', $texte);
	    $texte = preg_replace('/\[s\](.*)\[\/s\]/', '$1', $texte);
	    $texte = preg_replace('/\[i\](.*)\[\/i\]/', '$1', $texte);
	    $texte = preg_replace('`\[h1\](.+)\[/h1\]`isU', '$1', $texte);
	    $texte = preg_replace('`\[h2\](.+)\[/h2\]`isU', '$1', $texte);
	    $texte = preg_replace('`\[h3\](.+)\[/h3\]`isU', '$1', $texte);

        $texte = str_replace('[glow]','<div style="width:100%;filter:glow(color=#000000,strength=1);">',$texte) ;
        $texte = str_replace('[/glow]','</div>',$texte) ;
        $texte = str_replace('[code]','<br><br>Code:<br><br><table><tr id="code"><td><font class="codebox">',$texte);
	    $texte = str_replace('<?php', "",$texte);
        $texte = str_replace('[/code]','</font></td></tr></table>',$texte);

        // Bloc des balises [strike]-[/strike]
        $texte = preg_replace('#\[strike](.+?)\[/strike]#si','<span style="texte-decoration:line-through;">$1</span>',$texte);

        // Bloc des balises [overline]-[/overline]
        $texte = preg_replace('#\[overline](.+?)\[/overline]#si','<span style="texte-decoration:overline;">$1</span>',$texte);

	    $texte = preg_replace('#\[img=(.+?)](.+?)\[/img]#si','',$texte);

        // Bloc des balises [mail]-[/mail]
        $texte = preg_replace('#\[mail=([mailto:].+?)](.+?)\[/mail]#si','$1',$texte);
        $texte = preg_replace('#\[mail=(.+?)](.+?)\[/mail]#si','<a href="mailto:$1">$2</a>',$texte);
        $texte = preg_replace('#\[mail]([mailto:].+?)\[/mail]#si','<a href="$1">$1</a>',$texte);
        $texte = preg_replace('#\[mail](.+?)\[/mail]#si','<a href="mailto:$1">$1</a>',$texte);

	    //$texte = preg_replace('#\[align=(left|center|right)\](.+?)\[/align\]#Usg', '<div class="bbcode$1">$2</div> ', $texte);
        $texte = preg_replace('#\[align=(left|center|right|justify)\]#Usg','<div class="bbcode$1">',$texte);
        $texte = preg_replace('\[/align\]#Usg','</div>',$texte);

        // Bloc des balises [size]-[/size]
        $texte = preg_replace('#\[size=([0-9]{1,2})](.+?)\[/size]#si','$2',$texte);

        // Bloc des balises [thick]-[/thick]
        $texte = preg_replace('#\[thick=([0-9]{1,3})](.+?)\[/thick]#si','<span style="font-weight:$1px;">$2</span>',$texte);

        // Bloc des balises [style]-[/style]
        $texte = preg_replace('#\[style=(normal|italique|oblique)](.+?)\[/style]#si','$2',$texte);

        // Bloc des balises [weight]-[/weight]
        $texte = preg_replace('#\[weight=(lighter|bold|bolder)](.+?)\[/weight]#si','<span style="font-weight:$1;">$2</span>',$texte);

        // Bloc des balises [decoration]-[/decoration]
        $texte = preg_replace('#\[decoration=(underline|line-through|overline|blink)](.+?)\[/decoration]#si','<span style="font-weight:$1;">$2</span>',$texte);

        // Bloc des balises [font]-[/font]
        $texte = preg_replace('#\[font=(.+?)](.+?)\[/font]#si','$2',$texte);

        // Bloc des balises [list]-[/list]
        $texte = preg_replace('`\[list=(circle|disc|square|i)](.+?)\[/list]`si','<ul type="$1">$2</ul>',$texte);
        $texte = preg_replace('`\[list](.+?)\|/list]`si','<ul>$1</ul>',$texte);

        // Bloc des balises [*]
        $texte = preg_replace('`\[\*=(circle|disc|square|i)](.+?)`si','<li type="$1">$2',$texte);
        $texte = preg_replace('`\[\*](.+?)`si','<li>$1',$texte);

        $texte = preg_replace('`\[spoil\](.+)\[/spoil\]`isU', '<span class="spoilertexte">texte caché : cliquez sur le cadre pour l\'afficher</span>
        <div class="spoiler" onclick="switch_spoiler(this)"><div class="spoiler3">$1</div></div>', $texte);

	    $texte = preg_replace('`\[ul\](.+)\[/ul\]`isU', '<ul>$1</ul>', $texte);
        $texte = preg_replace('`\[li\](.+)\[/li\]`isU', '<li>$1</li>', $texte);

        //video youtube 2
        $texte = str_replace('http://dai.ly/', '', $texte);

        $texte = preg_replace("`\[dy](.+)\[/dy\]`isU", "<object>
        <param name=\"movie\" value=\"http://www.dailymotion.com/swf/\\$1\"</param><param name=\"allowFullScreen\" value=\"true\"></param><param name=\"allowscriptAccess\" value=\"always\"></param><embed src=\"http://www.dailymotion.com/swf/$1\" type=\"application/x-shockwave-flash\" allowFullScreen=\"true\" width='480' height ='360' allowscriptAccess=\"always\"></embed></object>", $texte);

        //video youtube 2
        $pattern = preg_quote('https://www.youtube.com/watch?v=', '`');
        $texte = preg_replace("`{$pattern}`i",'https://www.youtube.com/v/', $texte);
        $texte = preg_replace('`\[youtube\](.+)\[/youtube\]`isU','', $texte);

        preg_replace("#\[html\](.*?)\[/html\]#si", "<span class=\"html\">\\1</span>", $texte);
        $texte = preg_replace('#\[p\](.*)\[/p\]#is', '<p>$1</p>', $texte);

        unset($pattern);
        return nl2br($texte);
    }
}