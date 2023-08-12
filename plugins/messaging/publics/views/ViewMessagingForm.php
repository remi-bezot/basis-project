<?php
declare(strict_types=1);

namespace Plugins\messaging\publics\views ;

class ViewMessagingForm
{
    public function __construct()
    {
    }
    
    public function newMessageForm()
    {
        $return = "<form method='POST' action'' name='formAdd' class='formAdd'>
            <p><label for'to'>A</label><input type='text' id='to' name='to' autocomplete='off' size='80' placeholder='Destinataires'><br/>
            <label for'cc'>CC</label><input type='text' id='cc' name='cc' autocomplete='off' size='80' placeholder='Destinataires'><br/>
            <label for'bcc'>CCI</label><input type='text' id='bcc' name='bcc' autocomplete='off' size='80' placeholder='Destinataires'><br/>
            <label for'object'></label><input type='text' id='object' name='object' placeholder='objet'><br/>
            <label for'message'></label><textarea cols='80' id='message' name='message'></textarea></p>
            <div id='autocomplete'></div>
            <input type='submit' name='newMessageSend' class='newMessageSend' value='Envoyer'>
            <input type='submit' name='draft' class='draft' value='Brouillon'>
            <input type='hidden' name='action' value='actionNewMessageSend'/>
            <input type='submit' name='cancel' class='cancel' value='Annuler'>
            </form>";
        return $return;
    }
}