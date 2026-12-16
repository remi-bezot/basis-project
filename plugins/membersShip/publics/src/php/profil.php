<?php

if ($userRights->isUser()) {
    if ($numberTitle == 1) {
        echo'profil<br>
        messagerie interne';
    } else {
        echo'on est bon';
    }
} else {
    echo'pas membre';
}