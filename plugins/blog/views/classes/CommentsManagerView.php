<?php

declare(strict_types=1);

namespace Plugins\blog\views\classes;

use Plugins\blog\model\modelManager\interfaces\CommentsManagerInterface;
use Plugins\blog\model\modelManager\classes\CommentsManager;

class CommentsManagerView
{
    private $commentsManager;
    private $username;
    private $message;
    private $urlTitle;

    public function setUsername($username)
    {
        $this->username = $username;
    }

    public function setMessage($message)
    {
        $this->message = $message;
    }

    public function setUrlTitle($urlTitle)
    {
        $this->urlTitle = $urlTitle;
    }

    public function commentsManagerInterface(CommentsManagerInterface $commentsManager)
    {
        return $this->commentsManager = $commentsManager;
    }

    public function commentsManager()
    {
        return self::commentsManagerInterface(new CommentsManager);
    }

    private function insertCommentsManager()
    {
        $commentsManager = self::commentsManager();
        $commentsManager->setUsername($this->username);
        $commentsManager->setMessage($this->message);
        $commentsManager->setUrlTitle($this->urlTitle);
        return $commentsManager->insertCommentsManager();
    }

    public function showInsertComments()
    {
        $count = self::insertCommentsManager();

        if ($count > 0) {
            $return = 'Ajout effectué avec succès';
        } else {
            $return = 'Erreur dans l\'ajout';
        }

        return $return;
    }

    public function showErrorsAddComments()
    {
        echo '<p>Il existe ' . self::checkErrorsAddComments() . ' erreurs';

        foreach (self::errorsListingAddComments() as $errorsEcho) {
            echo "<p>$errorsEcho</p>";
        }
    }
}