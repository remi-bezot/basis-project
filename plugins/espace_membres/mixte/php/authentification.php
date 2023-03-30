<?php
    
    //connecté
    if($userRights->isUser()==true)
    {
        echo'<a href="fr-FR/espace-membres/deconnexion">deconnexion</a>';
    }
    //non connecté
    else
    {
        echo'<a href="fr-FR/espace-membres/inscription">inscription</a><br/>';
        /*
        echo'<form action="fr-FR/authentification/inscription" method="post">
        <input type="submit" name="inscription" value="Inscription">
        <input type="hidden" name="action" value="inscription_transmission">
        </form>';
         */
        echo'<a href="fr-FR/espace-membres/connexion">connexion</a>';
    }