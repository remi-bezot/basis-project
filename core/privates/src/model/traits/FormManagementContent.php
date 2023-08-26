<?php
declare(strict_types=1);

namespace Core\privates\src\model\traits ;

trait FormManagementContent
{
    protected function formMetaDatasFiles($fichiersFormulaires)
    {
        $return ='<p><label for="fichiers">Fichier spécifique à inclure (Maximum 200 caractères) : </label><br/>
                  <textarea id="fichiers" name="fichiers" rows="1" cols="30" maxlength="200">'.$fichiersFormulaires.'</textarea></p>';
        return $return;
    }
    
    protected function formMetaDatasMetaUrl($urlFormulaires,$donneesStructureHome=null)
    {
        $readonly='';
        if($donneesStructureHome==1)
        {
            $readonly='readonly';
        }
        $return='<p><label for="url">Url (Maximum 250 caractères) * (sauf accueil) : </label><br/>
                    <textarea id="url" name="url" rows="4" cols="50" maxlength="250" '.$readonly.'>'.$urlFormulaires.'</textarea></p>';
        return $return;
    }
    
    protected function formMetaDatasMetaTitle($titreMetaFormulaires)
    {
        $return ='<p><label for="metaTitle">Méta titre * (recommandation maximum 70 caractères, maximum 80 caractères) : </label><br/>
                <textarea id="metaTitle" name="metaTitle" rows="1" cols="50" maxlength="70" required>'.$titreMetaFormulaires.'</textarea></p>';
        return $return;
    }
    
    protected function formMetaDatasMetaDescription($descriptionMetaFormulaires)
    {
        $return ='<p><label for="metaDescription">Meta description * (recommandation entre 70 et 155 caractèresn maximum 300 caractères) : </label><br/>
                <textarea id="metaDescription" name="metaDescription" rows="4" cols="50" maxlength="300" required>'.$descriptionMetaFormulaires.'</textarea></p>';
        return $return;
    }
    
    protected function formMetaDatasIndexationStatus($donneesStructureEtatIndexation)
    {
        $return ='<p>Indexation * :';

        if($donneesStructureEtatIndexation == 1)
        {
            $return.='<input type="radio" id="yes" name="indexationStatus" value="1" checked>
            <label for="yes">Oui</label>
            <input type="radio" id="no" name="indexationStatus" value="2">
            <label for="no">Non</label>';
        }
        elseif($donneesStructureEtatIndexation == 2)
        {
            $return.='<input type="radio" id="yes" name="indexationStatus" value="1">
            <label for="yes">Oui</label>
            <input type="radio" id="no" name="indexationStatus" value="2" checked>
            <label for="no">Non</label>';
        }
        else
        {
            $return.='<input type="radio" id="yes" name="indexationStatus" value="1" checked>
            <label for="yes">Oui</label>
            <input type="radio" id="no" name="indexationStatus" value="2">
            <label for="no">Non</label>';
        }
        $return.='</p>';
        return $return;
    }
    
    protected function formMetaDatasPublicationStatus($publicationStatus)
    {
        $return ='<p>Visible * :';

        if($publicationStatus == 2)
        {
            $return.='<input type="radio" id="etat_publication_yes" name="publicationStatus" value="2" checked>
            <label for="etat_publication_yes">Oui</label>
            <input type="radio" id="etat_publication_no" name="publicationStatus" value="3">
            <label for="etat_publication_no">Non</label>';
        }
        elseif($publicationStatus == 3)
        {
            $return.='<input type="radio" id="etat_publication_yes" name="publicationStatus" value="2">
            <label for="etat_publication_yes">Oui</label>
            <input type="radio" id="etat_publication_no" name="publicationStatus" value="3" checked>
            <label for="etat_publication_no">Non</label>';
        }
        else
        {
            $return.='<input type="radio" id="etat_publication_yes" name="publicationStatus" value="2" checked>
            <label for="etat_publication_yes">Oui</label>
            <input type="radio" id="etat_publication_no" name="publicationStatus" value="3">
            <label for="etat_publication_no">Non</label>';
        }
        $return.='</p>';
        return $return;
    }
}