<?php

declare(strict_types=1);

namespace Plugins\membersShip\hybrid\src\model\classes;

use \Plugins\membersShip\hybrid\src\modelManager\interfaces\UserManagerInterface;
use \Plugins\membersShip\hybrid\src\modelManager\classes\UserManager;
use \Plugins\membersShip\hybrid\src\modelManager\interfaces\AuthentificationManagerInterface;
use \Plugins\membersShip\hybrid\src\modelManager\classes\AuthentificationManager;
use \Plugins\membersShip\hybrid\src\model\interfaces\ValidatorUserInterface;

class ValidatorUser implements ValidatorUserInterface
{
    private $userManager;
    private $authentificationManager;
    private $firstName;
    private $lastName;
    private $email;
    private $password;
    private $passwordConfirm;
    private $nickname;
    private $countryLanguageAbbreviated;
    private static $errorsEmail;
    private static $showErrorsEmail;
    private static $errorsPseudo;
    private static $showErrorsPseudo;
    private static $errorsPassword;
    private static $showErrorsPassword;
    private static $errorsFirstName;
    private static $showErrorsFirstName;
    private static $errorsLastName;
    private static $showErrorsLastName;
    private static $errorsSecurity;
    private static $showErrorsSecurity;
    private static $errorsValidationEmail;
    private static $showErrorsValidationEmail;
    private static $errorsPseudoLogin;
    private static $showErrorsPseudoLogin;

    //debut setters
    public function setFirstName($firstName)
    {
        $this->firstName = $firstName;
    }

    public function setLastName($lastName)
    {
        $this->lastName = $lastName;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function setPassword($password)
    {
        $this->password = $password;
    }

    public function setPasswordConfirm($passwordConfirm)
    {
        $this->passwordConfirm = $passwordConfirm;
    }

    public function setNickname($nickname)
    {
        $this->nickname = $nickname;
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

    public function setKey($key)
    {
        $this->key = $key;
    }

    public function setCountryLanguageAbbreviated($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated = $countryLanguageAbbreviated;
    }

    //fin setters

    private function userManager(UserManagerInterface $userManager)
    {
        $this->userManager = $userManager;
        return $this->userManager;
    }

    protected function userManagerAffectation()
    {
        return self::userManager(new UserManager);
    }

    private function authentificationManager(AuthentificationManagerInterface $authentificationManager)
    {
        $this->authentificationManager = $authentificationManager;
        return $this->authentificationManager;
    }

    protected function authentificationManagerAffectation()
    {
        return self::authentificationManager(new AuthentificationManager);
    }

    private function confirmEmailExecute()
    {
        return self::authentificationManagerAffectation()->confirmEmailExecute($this->nickname, $this->key);
    }

    private function checkLoginExecute()
    {
        return self::authentificationManagerAffectation()->checkLoginExecute($this->nickname, $this->password);
    }

    private function emailCount()
    {
        $nb = self::userManagerAffectation()->emailManager($this->email);
        return $nb;
    }

    private function pseudoManager()
    {
        $pseudoManager = self::userManagerAffectation()->pseudoManager($this->nickname);
        return $pseudoManager;
    }

    private function pseudoCount()
    {
        $pseudoManager = self::pseudoManager();
        foreach ($pseudoManager as $datas) {
            $nb = $datas->count;
        }
        return $nb;
    }

    private function checkEmail($email)
    {
        if (empty(self::$errorsEmail) && empty(self::$showErrorsEmail)) {
            $showErrorsEmail = '';
            $errorsEmail = 0;

            if (!empty($this->email)) {
                $email = $this->email;
            } elseif (!empty($email)) {
                $email = $email;
            } else {
                $email = null;
            }
            if (empty($email)) {
                $errorsEmail++;
                $showErrorsEmail = 'E-mail vide<br>';
            }
            self::$errorsEmail = $errorsEmail;
            self::$showErrorsEmail = $showErrorsEmail;
        }
        return [self::$errorsEmail, self::$showErrorsEmail];
    }

    private function emailErrors($email)
    {
        [$errors, $showError] = self::checkEmail($email);
        unset($showError);
        return $errors;
    }

    private function emailShowErrors($email)
    {
        [$errors, $showError] = self::checkEmail($email);
        unset($errors);
        return $showError;
    }

    private function checkPseudo($nickname)
    {
        if (empty(self::$errorsPseudo) && empty(self::$showErrorsPseudo)) {
            $showErrorsPseudo = '';
            $errorsPseudo = 0;
            if (!empty($this->nickname)) {
                $nickname = $this->nickname;
            } elseif (!empty($nickname)) {
                $nickname = $nickname;
            } else {
                $nickname = null;
            }
            if (empty($nickname)) {
                $errorsPseudo++;
                $showErrorsPseudo = 'Pseudo Vide<br>';
            } elseif (self::pseudoCount() > 0) {
                $errorsPseudo++;
                $showErrorsPseudo .= 'Pseudo déjà utilisé<br>';
            }
            self::$errorsPseudo = $errorsPseudo;
            self::$showErrorsPseudo = $showErrorsPseudo;
        }
        return [self::$errorsPseudo, self::$showErrorsPseudo];
    }

    private function pseudoErrors($nickname)
    {
        [$errors, $showError] = self::checkPseudo($nickname);
        return $errors;
    }

    private function pseudoShowErrors($nickname)
    {
        [$errors, $showError] = self::checkPseudo($nickname);
        return $showError;
    }

    private function checkFirstName($firstName)
    {
        if (empty(self::$errorsFirstName) && empty(self::$showErrorsFirstName)) {
            $showErrorsFirstName = '';
            $errorsFirstName = 0;

            if (!empty($this->firstName)) {
                $firstName = $this->firstName;
            } elseif (!empty($firstName)) {
                $firstName = $firstName;
            } else {
                $firstName = null;
            }
            if (empty($firstName)) {
                $errorsFirstName++;
                $showErrorsFirstName = 'Prénom Vide<br>';
            }

            self::$errorsFirstName = $errorsFirstName;
            self::$showErrorsFirstName = $showErrorsFirstName;
        }
        return [self::$errorsFirstName, self::$showErrorsFirstName];
    }

    private function firstNameErrors($firstName)
    {
        [$errors, $showError] = self::checkFirstName($firstName);
        return $errors;
    }

    private function firstNameShowErrors($firstName)
    {
        [$errors, $showError] = self::checkFirstName($firstName);
        return $showError;
    }

    private function checkLastName($lastName)
    {
        if (empty(self::$errorsLastName) && empty(self::$showErrorsLastName)) {
            $showErrorsLastName = '';
            $errorsLastName = 0;

            if (!empty($this->lastName)) {
                $lastName = $this->lastName;
            } elseif (!empty($lastName)) {
                $lastName = $lastName;
            } else {
                $lastName = null;
            }

            if (empty($lastName)) {
                $errorsLastName++;
                $showErrorsLastName = 'Nom Vide<br>';
            }

            self::$errorsLastName = $errorsLastName;
            self::$showErrorsLastName = $showErrorsLastName;
        }
        return [self::$errorsLastName, self::$showErrorsLastName];
    }

    private function lastNameErrors($lastName)
    {
        [$errors, $showError] = self::checkLastName($lastName);
        return $errors;
    }

    private function lastNameShowErrors($lastName)
    {
        [$errors, $showError] = self::checkLastName($lastName);
        return $showError;
    }

    private function checkPassword($password, $passwordConfirm)
    {
        if (empty(self::$errorsPassword) && empty(self::$showErrorsPassword)) {
            $showErrorsPassword = '';
            $errorsPassword = 0;

            if (!empty($this->password)) {
                $password = $this->password;
            } elseif (!empty($password)) {
                $password = $password;
            } else {
                $password = null;
            }

            if (!empty($this->passwordConfirm)) {
                $passwordConfirm = $this->passwordConfirm;
            } elseif (!empty($passwordConfirm)) {
                $passwordConfirm = $passwordConfirm;
            } else {
                $passwordConfirm = null;
            }

            if (empty($password)) {
                $errorsPassword++;
                $showErrorsPassword = 'Mot de passe Vide<br>';
            } elseif (empty($passwordConfirm)) {
                $errorsPassword++;
                $showErrorsPassword = 'Confirmation du mot de passe Vide<br>';
            } else {
                if ($password != $passwordConfirm) {
                    $errorsPassword++;
                    $showErrorsPassword = 'Les deux mots de passe ne correspondent pas<br>';
                }
            }

            self::$errorsPassword = $errorsPassword;
            self::$showErrorsPassword = $showErrorsPassword;
        }
        return [self::$errorsPassword, self::$showErrorsPassword];
    }

    private function passwordErrors($password, $passwordConfirm)
    {
        [$errors, $showError] = self::checkPassword($password, $passwordConfirm);
        return $errors;
    }

    private function passwordShowErrors($password, $passwordConfirm)
    {
        [$errors, $showError] = self::checkPassword($password, $passwordConfirm);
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

    private function securityErrors($adresse1, $adresse2, $adresse3)
    {
        [$errors, $showError] = self::checkSecurity($adresse1, $adresse2, $adresse3);
        return $errors;
    }

    private function securityShowErrors($adresse1, $adresse2, $adresse3)
    {
        [$errors, $showError] = self::checkSecurity($adresse1, $adresse2, $adresse3);
        return $showError;
    }

    public function nbErrors($firstName = null, $lastName = null, $email = null, $nickname = null, $password = null, $passwordConfirm = null, $adresse1 = null, $adresse2 = null, $adresse3 = null)
    {
        $nbError[] = self::firstNameErrors($firstName);
        $nbError[] = self::lastNameErrors($lastName);
        $nbError[] = self::emailErrors($email);
        $nbError[] = self::pseudoErrors($nickname);
        $nbError[] = self::passwordErrors($password, $passwordConfirm);
        $nbError[] = self::securityErrors($adresse1, $adresse2, $adresse3);
        $nbErrors = array_sum($nbError);
        return $nbErrors;
    }

    public function errorsListing($firstName = null, $lastName = null, $email = null, $nickname = null, $password = null, $passwordConfirm = null, $adresse1 = null, $adresse2 = null, $adresse3 = null)
    {
        $errors[] = self::firstNameShowErrors($firstName);
        $errors[] = self::lastNameShowErrors($lastName);
        $errors[] = self::emailShowErrors($email);
        $errors[] = self::pseudoShowErrors($nickname);
        $errors[] = self::passwordShowErrors($password, $passwordConfirm);
        $errors[] = self::securityShowErrors($adresse1, $adresse2, $adresse3);
        return $errors;
    }

    public function mailConfirm()
    {
        $header = "MIME-Version: 1.0\r\n";
        $header .= 'From:"[AMACVPA]"<noreply@amacvpa.com>' . "\n";
        $header .= 'Content-Type:text/html; charset="uft-8"' . "\n";
        $header .= 'Content-Transfer-Encoding: 8bit';
        $message = '<html>
        <head>
        <title>Confirmation de votre mail</title>
        </head>
	<body>
	<div align="center">
        <form name="mailConfirmation" method="post" action="' . $languePays . '/espace-membres/authentification/confirmation-email" class="mailConfirmation" id="mailConfirmation">
        <input type="hidden" name="action" value="mailConfirm" class="valeur_action"/>
        <input type="hidden" name="nickname" value="' . $nickname . '" class="valeur_action"/>
        <input type="hidden" name="key" value="' . $key . '" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="' . $languePays . '" class="valeur_action"/>
        <input type="submit" name="mailConfirm" value="Valider l\'adresse email" />
        </form>
	</div>
	</body>
	</html>';
        $sendMail = mail($mail, "Confirmation de compte", $message, $header);

        return $sendMail;
    }

    private function checkValidationEmail($nickname, $key)
    {
        if (empty(self::$errorsValidationEmail) && empty(self::$showErrorsValidationEmail)) {
            $showErrorsValidationEmail = '';
            $errorsValidationEmail = 0;

            if (!empty($this->nickname)) {
                $nickname = $this->nickname;
            } elseif (!empty($nickname)) {
                $nickname = $nickname;
            } else {
                $nickname = null;
            }

            if (!empty($this->key)) {
                $key = $this->key;
            } elseif (!empty($key)) {
                $key = $key;
            } else {
                $key = null;
            }

            if (empty($nickname)) {
                $errorsValidationEmail++;
                $showErrorsValidationEmail = 'Pseudo vide<br>';
            } elseif (empty($key)) {
                $errorsValidationEmail++;
                $showErrorsValidationEmail = 'Pas de clé de confirmation<br>';
            } else {
                $confirmEmail = self::confirmEmailExecute();

                foreach ($confirmEmail as $datas) {
                    if ($datas->members_state_email == 2) {
                        $errorsValidationEmail++;
                        $showErrorsValidationEmail = 'L\'adresse email a déjà été confirmée<br>';
                    } elseif (($datas->count == 0) OR ($datas->members_username != $nickname && $datas->members_confirm_key != $key)) {
                        $errorsValidationEmail++;
                        $showErrorsValidationEmail = 'Aucune correspondance<br>';
                    }
                }
            }

            self::$errorsValidationEmail = $errorsValidationEmail;
            self::$showErrorsValidationEmail = $showErrorsValidationEmail;
        }
        return [self::$errorsValidationEmail, self::$showErrorsValidationEmail];
    }

    private function validationEmailErrors($nickname, $key)
    {
        [$errors, $showError] = self::checkValidationEmail($nickname, $key);
        return $errors;
    }

    private function validationEmailShowErrors($nickname, $key)
    {
        [$errors, $showError] = self::checkValidationEmail($nickname, $key);
        return $showError;
    }

    public function nbErrorsValidationEmail($nickname = null, $key = null)
    {
        $nbError[] = self::validationEmailErrors($nickname, $key);
        $nbErrors = array_sum($nbError);
        return $nbErrors;
    }

    public function errorsListingValidationEmail($nickname = null, $key = null)
    {
        $errors[] = self::validationEmailShowErrors($nickname, $key);
        return $errors;
    }

    private function checkPseudoLogin($nickname, $password)
    {
        if (empty(self::$errorsPseudoLogin) && empty(self::$showErrorsPseudoLogin)) {
            $showErrorsPseudoLogin = '';
            $errorsPseudoLogin = 0;

            if (!empty($this->nickname)) {
                $nickname = $this->nickname;
            } elseif (!empty($nickname)) {
                $nickname = $nickname;
            } else {
                $nickname = null;
            }

            if (!empty($this->password)) {
                $password = $this->password;
            } elseif (!empty($password)) {
                $password = $password;
            } else {
                $password = null;
            }

            if (empty($nickname)) {
                $errorsPseudoLogin++;
                $showErrorsPseudoLogin = 'Pseudo Vide<br>';
            } elseif (empty($password)) {
                $errorsPseudoLogin++;
                $showErrorsPseudoLogin = 'Mot de passe Vide<br>';
            } else {
                foreach (self::checkLoginExecute() as $datas) {
                    if (($datas->count == 0) OR (password_verify($password, $datas->members_pass) == false)) {
                        $errorsPseudoLogin++;
                        $showErrorsPseudoLogin = 'Aucune correspondance<br>';
                    }
                }
            }

            self::$errorsPseudoLogin = $errorsPseudoLogin;
            self::$showErrorsPseudoLogin = $showErrorsPseudoLogin;
        }
        return [self::$errorsPseudoLogin, self::$showErrorsPseudoLogin];
    }

    private function errorsPseudoLogin($nickname, $password)
    {
        [$errors, $showError] = self::checkPseudoLogin($nickname, $password);
        return $errors;
    }

    private function showErrorsPseudoLogin($nickname, $password)
    {
        [$errors, $showError] = self::checkPseudoLogin($nickname, $password);
        return $showError;
    }

    public function nbErrorsPseudoLogin($nickname = null, $password = null)
    {
        $nbError[] = self::errorsPseudoLogin($nickname, $password);
        $nbErrors = array_sum($nbError);
        return $nbErrors;
    }

    public function showErrorsListingPseudoLogin($nickname = null, $password = null)
    {
        $errors[] = self::showErrorsPseudoLogin($nickname, $password);
        return $errors;
    }

    public function emailCreateKey()
    {
        $longueurKey = 15;
        $key = "";
        for ($i = 1; $i < $longueurKey; $i++) {
            $key .= mt_rand(0, 9);
        }
        return $key;
    }
}