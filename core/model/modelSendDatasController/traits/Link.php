<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\traits;

trait Link
{
    public function filterEmail($email)
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {

            return true;
        }
    }

    public function isEmailLink($email)
    {
        if (stristr($email, 'mailto:') !== false) {
            $emailExplode = explode('mailto:', $email);
            if (self::filterEmail($emailExplode[1]) === true) {
                return $email;
            }
        } elseif (stristr($email, ':') !== false) {
            $emailExplode = explode(':', $email);
            if (self::filterEmail($emailExplode[1]) === true) {
                return "mailto:$emailExplode[1]";
            }
        } elseif (stristr($email, 'mailto') !== false) {

            $emailExplode = explode('mailto', $email);
            if (self::filterEmail($emailExplode[1]) === true) {

                return "mailto:$emailExplode[1]";
            }
        } elseif (self::filterEmail($email) === true) {
            return "mailto:$email";
        } else {
            return "#";
        }
    }

    public function isUrl($url)
    {
        if (filter_var($url, FILTER_VALIDATE_URL) !== false) {
            return $url;
        } else {
            return "#";
        }
    }

    public function isUrlInternal()
    {
        
    }

    public function mail($mail, $text)
    {
        
    }

    public function searchSkell($href, $var)
    {
        foreach ($var as $val) {
            if (stristr($href, $val) !== false) {
                return true;
            }
        }
    }

    public function searchMail($href)
    {
        $array = [
            "@"
        ];
        if (self::searchSkell($href, $array)) {

            return true;
        }
    }

    public function searchInternet($href)
    {
        $array = [
            "https:",
            "http:",
            "https",
            "http"
        ];
        if (self::searchSkell($href, $array)) {

            return true;
        }
    }

    function check_connect($host, $path)
//verifie la validite de l'adresse, c'est a dire on regarde si le site existe
// bien...
//on rend dans un tableau :
// "statut" : 0 si KO, 1 si redirect ou bien pour faire passer en local, 2 si OK
// "code" : code HTTP
// "message" : message
    {

        $connect = 0;
        $no_code = 0;
        //connexion par socket
        if ($fp = fsockopen($host, 80)) {
            //traitement du path
            if (substr($path, strlen($path) - 1) != '/') {
                if (!preg_match("#\.#", $path))
                    $path .= "/";
            }
            //envoi de la requete HTTP
            fputs($fp, "GET " . $path . " HTTP/1.1\r\n");
            fputs($fp, "Host: " . $host . "\r\n");
            fputs($fp, "Connection: close\r\n\r\n");
            //on lit le fichier
            $line = fread($fp, 255);
            $en_tete = $line;
            //on lit tant qu'on n'est pas la fin du fichier ou
            // qu'on trouve le debut du code html...
            while (!feof($fp) && !preg_match("#<#", $line)) {
                $en_tete .= $line;
                $line = fread($fp, 255);
            }
            fclose($fp);
            //on switch sur le code HTTP renvoye
            $no_code = substr($en_tete, 9, 3);
            switch ($no_code) {
                // 2** la page a été trouvée
                case 200 : $message = "OK";
                    $color = "#33cc00";
                    $connect = 2;
                    break;
                case 204 : $message = "Cette page ne contient rien! (204)";
                    $color = "#ff9966";
                    break;
                case 206 : $message = "Contenu partiel de la page! (206)";
                    $color = "#ff9966";
                    break;
                // 3** il y a une redirection
                case 301 : $message = "La page a été déplacéé définitivement!(301)";

                    $color = "#ff9966";
                    $connect = 1;
                    break;
                case 302 : $message = "La page a été déplacéé momentanément!(302)";

                    $color = "#ff9966";
                    $connect = 1;
                    break;
                // 4** erreur du coté du client
                case 400 : $message = "Erreur dans la requête HTTP! (400)";
                    $color = "#ff0000";
                    break;
                case 401 : $message = "Authentification requise! (401)";
                    $color = "#ff0000";
                    break;
                case 402 : $message = "L'accès à la page est payant! (402)";
                    $color = "#ff0000";
                    break;
                case 403 : $message = "Accès à la page refusé! (403)";
                    $color = "#ff0000";
                    break;
                case 404 : $message = "Page inexistante! (404)";
                    $color = "#ff0000";
                    break;
                // 5** erreur du coté du serveur
                case 500 : $message = "Erreur interne au serveur! (500)";
                    $color = "#ff0000";
                    $connect = 1;
                    break;
                case 502 : $message = "Erreur cause passerelle du serveur! (502)";
                    $color = "#ff0000";
                    break;
                // cas restant
                default : $message = "Erreur non traitée -> numéro est : $no_code!";
                    $color = "#000000";
                    break;
            }
        } else {
            $message = "Impossible de se connecter par socket";
            $color = "#ff0000";
        }
        //creation du tableau avec les valeurs a rendre
        $data_return["statut"] = $connect; //la page est OK ou KO (200 => OK sinon KO)
        $data_return["code"] = $no_code; //code HTTP renvoye
        $data_return["message"] = "<font color=\"" . $color . "\">" . $message . "</font>\n";
        return $data_return;
    }

    public function findHref($href)
    {
        if (self::searchMail($href)) {

            if (self::isEmailLink($href)) {

                return self::isEmailLink($href);
            }
        } elseif (self::searchInternet($href)) {

            if (self::isUrl($href)) {

                return self::isUrl($href);
            }
        } else {
            return $href;
        }
    }

    public function href()
    {
        return $href;
    }

    public function link($href, $text=null)
    {
        if(empty($text))
        {
            $text = $href;
        }
        return '<a href="' . self::findHref($href) . '">' . $text . '</a>';
    }
}