<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelSendDatasController\interfaces\ArraysInterface;

class Arrays implements ArraysInterface
{
    function tabtostring($array)
    {
        if (!is_array($array)) {
            return false;
        }
        $string = "array";
        foreach ($array as $key => $content) {
            if (is_array($array[$key]) && gettype($key) != "object" && gettype($key) != "resource" && gettype($key) != "unknown") {
                $string .= "\n" . gettype($key) . "\n" . base64_encode($key) . "\n" . self::tabtostring($content); // Récursivité
            } else {
                if (gettype($key) != "object" && gettype($key) != "resource" && gettype($key) != "unknown" && gettype($content) != "object" && gettype($content) != "resource" && gettype($content) != "unknown") {
                    $string .= "\n" . gettype($key) . "\n" . base64_encode($key) . "\n" . gettype($content) . "\n" . base64_encode($content);
                }
            }
        }
        $string .= "\nendarray";
        return $string;
    }

    function stringtabtotab($stringtab, $begin)
    {
        if (!is_array($stringtab)) {
            return false;
        }
        $i = $begin;
        while ($i < (count($stringtab) - 1)) {
            if (@$stringtab[$i + 2] == "array") {
                $cle = base64_decode($stringtab[$i + 1]);
                settype($cle, $stringtab[$i]);
                $tab[$cle] = self::stringtabtotab($stringtab, $i + 3);
                while ($stringtab[$i] != "endarray") {
                    $i++;
                }
                $i++;
            } elseif ($stringtab[$i] == "endarray") {
                return $tab;
            } else {
                $cle = base64_decode($stringtab[$i + 1]);
                $valeur = base64_decode($stringtab[$i + 3]);
                settype($cle, $stringtab[$i]);
                settype($valeur, $stringtab[$i + 2]);
                $tab[$cle] = $valeur;
                $i += 4;
            }
        }
        return $tab;
    }

    function tabtofile($tab, $filename)
    {
        $donnees = self::tabtostring($tab);
        if (($fp = fopen($filename, 'w')) && $donnees) {
            fwrite($fp, $donnees);
            fclose($fp);
            return true;
        } else {
            return false;
        }
    }

    function filetotab($filename)
    {
        if (!file_exists($filename)) {
            return false;
        }
        $donnees = file($filename);
        foreach ($donnees as &$content) {
            $content = trim($content);
        }
        return self::stringtabtotab($donnees, 1);
    }
}