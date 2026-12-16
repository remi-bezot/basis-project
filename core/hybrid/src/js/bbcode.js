(function ($, exports, window) {

	if (!exports) {
		exports = {};
		if (!$) {
			window.fieldSelection = exports;
		}
	}

	if ($) {
		/**
		 * Extend jQuery's prototype
		 * @param {String} [text]
		 * @return {Object|jQuery}
		 */
		$.fn.fieldSelection = function (text) {
			var ret;

			this.each(function () {
				this.focus();
				ret = text == null ? exports.get(this) : exports.replace(this, text);
			});

			return ret || this;
		};
	}

	/**
	 * Get selection.
	 *
	 * @param {Object} elem
	 * @return {Object}
	 */
	exports.get = function (elem) {
		var data = { start: 0, end: elem.value.length, length: 0 },
			range, textRange, dTextRange;

		// DOM 3
		if (elem.selectionStart >= 0) {
			data.start = elem.selectionStart;
			data.end = elem.selectionEnd;
			data.length = data.end - data.start;
			data.text = elem.value.substr(data.start, data.length);
			// IE
		} else if (elem.ownerDocument.selection) {
			range = elem.ownerDocument.selection.createRange();
			if (!range) return data;
			textRange = elem.createTextRange(),
				dTextRange = textRange.duplicate();
			textRange.moveToBookmark(range.getBookmark());
			dTextRange.setEndPoint('EndToStart', textRange);
			data.start = dTextRange.text.length;
			data.end = dTextRange.text.length + range.text.length;
			data.text = range.text;
			data.length = range.text.length;
		}

		return data;
	}

	/**
	 * Replace selection.
	 *
	 * @param {Object} elem
	 * @param {String} text
	 */
	exports.replace = function (elem, text) {
		var start, end,
			pos, scrollTop, scrollLeft,
			range;

		// DOM 3
		if (elem.selectionStart >= 0) {
			start = elem.selectionStart;
			end = elem.selectionEnd;
			scrollTop = elem.scrollTop;
			scrollLeft = elem.scrollLeft;
			elem.value = elem.value.substr(0, start) + text + elem.value.substr(end);
			pos = start + text.length;
			elem.selectionStart = pos;
			elem.selectionEnd = pos;

			// Restore scroll position in FF after replacement.
			elem.scrollTop = scrollTop;
			elem.scrollLeft = scrollLeft;
			// IE
		} else if (elem.ownerDocument.selection) {
			range = elem.ownerDocument.selection.createRange();
			range.text = text;
			range.move('character', 0);
			range.select();
		} else {

			// Browser not supported - set at the end.
			elem.value += text;

			// Scroll to the end of textarea to show inserted.
			elem.scrollTop = 100000;
		}
	};

}(typeof jQuery != 'undefined' ? jQuery : null,
	typeof exports != 'undefined' ? exports : null,
	window));




/**
 * Ajoute les balises BBCode au contenu
 *
 * @param <string> ID de l'élément comprenant le contenu
 * @param <string> Balise ouvrante BBCode
 * @param <string> Balise fermante BBCode
 */
function addBalises(idTextarea, baliseOpen, baliseClose)
{
 	// Si il y a deux balises BBCode (ouvrante et fermante)
  	if (baliseClose != null) {
		// Si il n'y a aucune sélection dans le texte
 		if ($(idTextarea).prop('selectionStart') == $(idTextarea).prop('selectionEnd')) {
			var textBefore = getTextBeforeCursor($(idTextarea).val(), $(idTextarea).prop('selectionStart'));
			var textAfter = getTextAfterCursor($(idTextarea).val(), $(idTextarea).prop('selectionStart'), $(idTextarea).val().length);
			$(idTextarea).val(textBefore+baliseOpen+baliseClose+textAfter);
		// Si un du texte a été sélectionné
		} else {
			var textBefore = getTextBeforeCursor($(idTextarea).val(), $(idTextarea).prop('selectionStart'));
			var textAfter = getTextAfterCursor($(idTextarea).val(), $(idTextarea).prop('selectionEnd'), $(idTextarea).val().length);
			var textSelection = getTextSelectionCursor($(idTextarea).val(), $(idTextarea).prop('selectionStart'), $(idTextarea).prop('selectionEnd'));
			$(idTextarea).val(textBefore+baliseOpen+textSelection+baliseClose+textAfter);
		}
	// Si il n'y a qu'une balise BBCode (ouvrante ou fermante)
	} else {
		var textBefore = getTextBeforeCursor($(idTextarea).val(), $(idTextarea).prop('selectionStart'));
		var textAfter = getTextAfterCursor($(idTextarea).val(), $(idTextarea).prop('selectionStart'), $(idTextarea).val().length);		
		$(idTextarea).val(textBefore+baliseOpen+textAfter);
	}
}

/**
 * Sélection du texte présent avant la sélection du curseur
 *
 * @param <string> Texte
 * @param <integer> Position du curseur
 */
function getTextBeforeCursor(text, value)
{
	var textBefore = '';
	for (var i = 0 ; i < value ; i++) {
		textBefore += text[i];
	}
	return textBefore;
}

/**
 * Sélection du texte présent après la sélection du curseur
 *
 * @param <string> Texte
 * @param <integer> Position du curseur
 * @param <integer> Nombre de caractères du texte
 */
function getTextAfterCursor(text, value, textSize)
{
	var textAfter = '';
	for (var i = value ; i < textSize ; i++) {
		textAfter += text[i];
	}
	return textAfter;
}

/**
 * Sélection du texte présent dans la sélection du curseur
 *
 * @param <string> Texte
 * @param <integer> Position du curseur au début de la sélection
 * @param <integer> Position du curseur à la fin de la sélection
 */
function getTextSelectionCursor(text, startValue, endValue)
{
	var textSelection = '';
	for (var i = startValue ; i < endValue ; i++) {
		textSelection += text[i];
	}
	return textSelection;
}
var textavant = '[p]fjdklfjdl[/p]skdjslkd[p]kdkdk[b]kkd[/b][b]1';
var texteok = 'pp[b]jdfhdkjfhdjkfhd[/b]jjj[b]gfgf[/b][/p]     [p]kjsdhfjdkfh dks ggggg[/p][p]fjdlkfdk';

var replacement = texteok;

var regexSelectionbalise = new RegExp('\\[b\\](.*?)\\[\\/b\\]', 'gius');
var textselectionbalises = texteok.match(regexSelectionbalise);
if (textselectionbalises != null) {
	replacement = texteok.replace(textselectionbalises, '');
}

var regexSelectionbalise1 = new RegExp('(.*)\\[\\/b\\]', 'gius');
var textselectionbalises1 = replacement.match(regexSelectionbalise1);
if (textselectionbalises1 != null) {
	replacement = replacement.replace(textselectionbalises1, '');
	//alert(replacement);
}

var regexSelectionbalise2 = new RegExp('\\[b\\](.*?)', 'gius');
var textselectionbalises2 = replacement.match(regexSelectionbalise2);
if (textselectionbalises2 != null) {
	replacement = replacement.replace(textselectionbalises2, '');
}

var regexCaractereBlanc = new RegExp('\\s*', 'gius');
var textselectionbalises3 = replacement.match(regexCaractereBlanc);
//alert(textselectionbalises3);
if (textselectionbalises3 != null) {
	replacement = replacement.replace(textselectionbalises3, '');
}

var regexTest = new RegExp('\\[(.*)\\]', 'gius');
var textselectionbalises4 = replacement.match(regexTest);
//alert(textselectionbalises3);
if (textselectionbalises4 != null) {
	replacement = replacement.replace(textselectionbalises4, '');
}

if (replacement != '') {
	var expParagrapheDebut = new RegExp('\\[\\/p\\]', 'gius');

	var splitTest = texteok.split(expParagrapheDebut);

	//var lastItem = splitTest[splitTest.length - 1];
	var nb_tableau = splitTest.length - 1;

	$.each(splitTest, function (index, datasSize) {

		if (nb_tableau != index) {
			var regexFin = new RegExp('$', 'gius');
			datasSize = datasSize.replace(regexFin, '[/p]');
		}

		if (index == 0) {
			var baliseOuvrante = new RegExp('\\[\\/b\\]', 'gius');
			var splitBaliseOuvrante = datasSize.split(baliseOuvrante);

			var regexSelectionbalise2 = new RegExp('\\[b\\]', 'gius');
			var textselectionbalises2 = splitBaliseOuvrante[0].split(regexSelectionbalise2);

			//alert(textselectionbalises2.length);
			if (textselectionbalises2.length - 1 == 0) {
				var transformation = datasSize.replaceAll('[b]', '');
				transformation = transformation.replaceAll('[/b]', '');
				transformation = transformation.replace('[/p]', '[/b][/p]');
				//alert(transformation);
			}
			else {
				alert(textselectionbalises2[0]);
				if (textselectionbalises2[0] == '') {
					var transformation = datasSize.replaceAll('[b]', '');
					transformation = transformation.replaceAll('[/b]', '');
					var regexDebutChaine = new RegExp('^')
					transformation = transformation.replace(regexDebutChaine, '[b]');
					transformation = transformation.replace('[/p]', '[/b][/p]');
					//alert(transformation);
				}
				else {
					var transformation = datasSize.replaceAll('[b]', '');
					transformation = transformation.replaceAll('[/b]', '');
					var regexDebutChaine = new RegExp('^')
					transformation = transformation.replace(regexDebutChaine, '[b]');
					transformation = transformation.replace('[/p]', '[/b][/p]');
					alert(transformation);
                }
            }
		}

		if (index == 0) {
		}


		
		/*
		var regexSelectionbalise3 = new RegExp('(.*?)\\[\\/b\\]', 'gius');
		var textselectionbalises3 = splitBaliseOuvrante[0].match(regexSelectionbalise3);

		//alert(textselectionbalises3);
		if (textselectionbalises2 == null) {
			var transformation = datasSize.replaceAll('[b]', ' ');
			transformation = transformation.replaceAll('[/b]', ' ');
			transformation = transformation.replace('[/p]', '[/b][/p]');
		}
		*/
		//alert(transformation);
	});
	//alert(replacement);
}




var expParagraphe = new RegExp('\\[p\\](.*?)\\[\\/p\\]', 'gius');

var expParagraphe2 = new RegExp('\\[\\/p\\]', 'gius');

var splitChaine = texteok.match(expParagraphe);


var splitTest2 = texteok.split(expParagraphe2);
//alert(splitTest2.length);


var replacement = texteok.replace(splitChaine, '');
//alert(replacement);
if (replacement != '') {
	var nb_tableau = splitTest2.length-1;
	$.each(splitTest2, function (index, datasSize) {
		var regexDebut = new RegExp('^');
		var regexFin = new RegExp('$');
		if (nb_tableau != index) {
			dataSize1 = datasSize.replace(regexFin, '[/p]');
			var regexSelectionbalise = new RegExp('\\[b\\](.*?)\\[\\/b\\]', 'gius');
			var textselectionbalises = datasSize.match(regexSelectionbalise);
			if (textselectionbalises != null) {
				//replace
				dataSize2 = datasSize.replace(regexFin, '[/p]');
			}
			else {
				//recherche [/b]
				var regexSelectionbaliseFin = new RegExp('(.*?)\\[\\/b\\](.*)', 'ius');
				//var regexSelectionbaliseFin = new RegExp('(.*?)\\[\\/b\\]', 'gius');
				var textselectionbaliseFin = datasSize.match(regexSelectionbaliseFin);
				//alert(textselectionbaliseFin);
				if (textselectionbaliseFin != null) {
					dataSize1 = datasSize.replace(regexDebut, '[/b][b]');
                }
            }
			//alert(dataSize1);
		}
		else {
			dataSize1 = datasSize;
        }
		//alert(dataSize1);
	});

	var expParagrapheDebut = new RegExp('\\[p\\]', 'gius');

	var splitTest = textavant.split(expParagrapheDebut);

	var lastItem = splitTest[splitTest.length - 1];

	//alert(lastItem);
	if (lastItem == '') {
		var debutchaine = '[p]';
	}
	else {
		var debutchaine = '[p]' + lastItem;
		var regexFinBalise = new RegExp('\\[\\/b\\]', 'gius');

		var splitFinBalise = debutchaine.split(regexFinBalise);

		if (splitFinBalise.length > 1) {
			var finBaliseDernier = splitFinBalise[splitFinBalise.length - 1];
			if (finBaliseDernier != '[b]') {
				var regexSelectionIncomplet3 = new RegExp('\\[b\\](.*)', 'i');
				var TexteAvantFin = finBaliseDernier.match(regexSelectionIncomplet3);

				if (TexteAvantFin != null) {
					var regexMiseFormeFin = new RegExp('$');
					var textSelection3 = textavant.replace(regexMiseFormeFin, '[/b]');
					//alert(textSelection3);
				}

				if (TexteAvantFin != null) {
					//alert(TexteAvantFin);
				}
			}
			else {
				var regexMiseFormeFinAvant = new RegExp('\\[b\\]$');
				var textAvant1 = textavant.replace(regexMiseFormeFinAvant, '');
				//alert(textAvant1);
            }
			
			//if()
		}
		/*
		var lastItemFinBalise = splitFinBalise[splitFinBalise.length - 1];

		if (lastItemFinBalise == '') {

        }
		*/
    }
	//alert(lastItemFinBalise);
}