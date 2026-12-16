<?php

//$oui = 'ok';
$ma_variable_que = 'install ok';

$sql = "CREATE TABLE Clients(
                        contact_id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                        contact_prenom VARCHAR(50) NOT NULL,
                        contact_email VARCHAR(50) NOT NULL,
                        contact_objet VARCHAR(100) NOT NULL,
                        contact_message VARCHAR(1000) NOT NULL,
                        contact_membres INT(11) UNSIGNED NOT NULL,
                        contact_date DATETIME,
                        UNIQUE(Mail))";
                
$dbco->exec($sql);
                echo 'Table bien créée !';

installation_plugin($ma_variable_que);