<?php

if ($userRights->isUser()) {
    if ($numberTitle == 1) {
        echo'profil<br>
        messagerie interne';
    } else {
        echo'oui-';
    }
} else {
    echo'pas membre';
}