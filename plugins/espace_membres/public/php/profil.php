<?php
if($userRights->isUser())
{
    if($nb_titre == 1)
    {
        echo'profil<br/>
        messagerie interne';
    }
    else
    {
        echo'on est bon';
    }
}
else
{
    echo'pas membre';
}