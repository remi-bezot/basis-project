<?php

declare(strict_types=1);

namespace Plugins\blog\model\modelSendDatasController\classes;

class CommentsFormControl implements \Plugins\blog\model\modelSendDatasController\interfaces\CommentsFormControlInterface
{
    private $username;
    private $message;
    private $adress1;
    private $adress2;
    private $adress3;
    private static $errorsUsername;
    private static $showErrorUsername;
    private static $errorsMessage;
    private static $showErrorMessage;
    private static $errorsSecurity;
    private static $showErrorsSecurity;

    //begin setters
    public function setUsername($username)
    {
        $this->username = $username;
    }

    public function setMessage($message)
    {
        $this->message = $message;
    }

    public function setAdress1($adress1)
    {
        $this->adress1 = $adress1;
    }

    public function setAdress2($adress2)
    {
        $this->adress2 = $adress2;
    }

    public function setAdress3($adress3)
    {
        $this->adress3 = $adress3;
    }

    //fin setters

    private function checkUsername($username)
    {
        if (empty(self::$errorsUsername) && empty(self::$showErrorUsername)) {
            $showErrorUsername = '';
            $errorsUsername = 0;

            if (!empty($this->username)) {
                $username = $this->username;
            } elseif (!empty($username)) {
                $username = $username;
            } else {
                $username = null;
            }
            if (empty($username)) {
                $errorsUsername++;
                $showErrorUsername = 'Pseudo vide<br>';
            } else {
                $lengthUsername = strlen($username);
                if (($lengthUsername < 3) OR ($lengthUsername > 100)) {
                    $errorsUsername++;
                    $showErrorUsername = 'Taille du pseudo incorrecte<br>';
                }
            }
            self::$errorsUsername = $errorsUsername;
            self::$showErrorUsername = $showErrorUsername;
        }
        return [self::$errorsUsername, self::$showErrorUsername];
    }

    private function ErrorsUsername($username)
    {
        [$errors, $showError] = self::checkUsername($username);
        unset($showError);
        return $errors;
    }

    private function ShowErrorsUsername($username)
    {
        [$errors, $showError] = self::checkUsername($username);
        unset($errors);
        return $showError;
    }

    private function checkMessage($message)
    {
        if (empty(self::$errorsMessage) && empty(self::$showErrorMessage)) {
            $showErrorMessage = '';
            $errorsMessage = 0;
            if (!empty($this->message)) {
                $message = $this->message;
            } elseif (!empty($message)) {
                $message = $message;
            } else {
                $message = null;
            }
            if (empty($message)) {
                $errorsMessage++;
                $showErrorMessage = 'Message vide<br>';
            } else {
                $lengthMessage = strlen($message);
                if ($lengthMessage > 300) {
                    $errorsMessage++;
                    $showErrorMessage = 'Taille du message incorrecte<br>';
                }
            }
            self::$errorsMessage = $errorsMessage;
            self::$showErrorMessage = $showErrorMessage;
        }
        return [self::$errorsMessage, self::$showErrorMessage];
    }

    private function ErrorsMessage($message)
    {
        [$errors, $showError] = self::checkMessage($message);
        unset($showError);
        return $errors;
    }

    private function ShowErrorsMessage($message)
    {
        [$errors, $showError] = self::checkMessage($message);
        unset($errors);
        return $showError;
    }

    private function checkSecurity($adresse1, $adresse2, $adresse3)
    {
        if (empty(self::$errorsSecurity) && empty(self::$showErrorsSecurity)) {
            $showErrorsSecurity = '';
            $errorsSecurity = 0;
            if (!empty($this->adresse1)) {
                $adresse1 = $this->adresse1;
            } elseif (!empty($adresse1)) {
                $adresse1 = $adresse1;
            } else {
                $adresse1 = null;
            }
            if (!empty($this->adresse2)) {
                $adresse2 = $this->adresse2;
            } elseif (!empty($adresse2)) {
                $adresse2 = $adresse2;
            } else {
                $adresse2 = null;
            }
            if (!empty($this->adresse3)) {
                $adresse3 = $this->adresse3;
            } elseif (!empty($adresse3)) {
                $adresse3 = $adresse3;
            } else {
                $adresse3 = null;
            }
            if ($adresse1 != $adresse2 OR !empty($adresse3)) {
                $errorsSecurity++;
                $showErrorsSecurity = 'Erreur de sécurité<br>';
            }
            self::$errorsSecurity = $errorsSecurity;
            self::$showErrorsSecurity = $showErrorsSecurity;
        }
        return [self::$errorsSecurity, self::$showErrorsSecurity];
    }

    private function ErrorsSecurity($adresse1, $adresse2, $adresse3)
    {
        [$errors, $showError] = self::checkSecurity($adresse1, $adresse2, $adresse3);
        return $errors;
    }

    private function ShowErrorsSecurity($adresse1, $adresse2, $adresse3)
    {
        [$errors, $showError] = self::checkSecurity($adresse1, $adresse2, $adresse3);
        return $showError;
    }

    public function nbErrors($username = null, $message = null, $adresse1 = null, $adresse2 = null, $adresse3 = null)
    {
        $nbError[] = self::ErrorsUsername($username);
        $nbError[] = self::ErrorsMessage($message);
        $nbError[] = self::ErrorsSecurity($adresse1, $adresse2, $adresse3);
        $nbErrors = array_sum($nbError);
        return $nbErrors;
    }

    public function noErrorsValidation()
    {
        if (self::nbErrors() == 0) {
            return true;
        } else {
            return false;
        }
    }

    public function errorsListing($username = null, $message = null, $adresse1 = null, $adresse2 = null, $adresse3 = null)
    {
        $errors[] = self::ShowErrorsUsername($username);
        $errors[] = self::ShowErrorsMessage($message);
        $errors[] = self::ShowErrorsSecurity($adresse1, $adresse2, $adresse3);
        return $errors;
    }
}