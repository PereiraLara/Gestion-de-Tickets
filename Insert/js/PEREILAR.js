
function F_Visible(pSelect)
{
    var SelectedIndex = pSelect.selectedIndex;
    var pRowOptionnelle = document.getElementById('optionnel')
    pRowOptionnelle.hidden = SelectedIndex === 0;
}

function F_Bcol(pElement, colBack)
{
    var IniBackCol = pElement.style.backgroundColor;
    pElement.style.backgroundColor = colBack;
}

function F_CheckPswdC(pText)
{
    F_Bcol(pText, '');
    var pPswd = document.getElementById('Pswd')
    var pPswdC = document.getElementById('PswdC')
   if(pPswd.value != "" && pPswdC.value != "" && pPswd.value != pPswdC.value)
   {
       pPswd.focus();
       alert("ERRERUR - Les mots de passe ne correspondent pas");
       return false;    // annule l'envoi du formulaire
   }
   return true;
}