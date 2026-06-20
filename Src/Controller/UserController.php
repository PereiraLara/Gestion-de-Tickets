<?php

namespace PEREILAR\Controller;
use PEREILAR\Controller\BaseController;
use PEREILAR\Model\Entity\User as UserEntity;
use PEREILAR\Model\Service\Manager\UserM as UserManager;

class UserController extends BaseController
{
    private UserManager $UserM;
    public function __construct()
    {
        parent::__construct();
        $this->UserM = new UserManager();
    }

    public function create()
    {
        if(!$this->requireLogin()) return;
        $PkRecue = 0;
        $ErrorMess = "";
        if(isset($_POST['Login']))
        {
            $UserE = UserEntity::fromArray($_POST);
            $LoginExist = $this->UserM->loginExist($UserE->get_Login());
            if(!$LoginExist)
            {
                if($UserE->get_Pswd() === $_POST['PswdC'])
                {
                    $this->UserM->create($UserE);
                    $PkRecue = $UserE->get_Pk();
                }
                else $ErrorMess = "La confirmation du mot de passe n'est pas validée";
            }
            else $ErrorMess = "Ce login existe déjà - Veuillez le modifier";
        }
        echo $this->TemplateEngine->render("User/Create.twig",
                                                ['FokCreate' => $PkRecue,
                                                 'ErrorMess' => $ErrorMess,
                                                 'PgAct' => "createUser"]);
    }

    public function connect()
    {
        $FlagOKConnect = false;
        if(isset($_POST['Login']))
        {
            $Login = $_POST['Login'];
            $Pswd = $_POST['Pswd'];
            $UserE = $this->UserM->getByLoginAndPswd($Login, $Pswd);
            if($UserE != null)
            {
                $FlagOKConnect = true;
                $this->UserS->create($UserE);
            }
        }
        if($FlagOKConnect) header("Location:index.php");
        else echo $this->TemplateEngine->render("User/Connect.twig", ['PgAct' => "connectUser"]);
    }

    public function disconnect()
    {
        if(!$this->requireLogin()) return;
        $this->ConnectedUser = null;
        $this->UserS->delete(0);
        header("Location:connectUser");
    }

    public function list() : void
    {
        if(!$this->requireLogin()) return;
        $TUser = $this->UserM->list();
        echo $this->TemplateEngine->render("User/List.twig", ['TUserTwig' => $TUser, 'PgAct' => "listUser"]);
    }

    public function update()
    {
        if(!$this->requireLogin()) return;
        $Pk = (int) $_GET['Pk'];
        if(isset($_POST['Pswd']))
        {
            if($_POST['Pswd'] !== ($_POST['PswdC'] ?? null))
            {
                $UserE = $this->UserM->read($Pk);
                echo $this->TemplateEngine->render("User/Update.twig", [
                    'pUserTwig' => $UserE,
                    'ErrorMess' => "La confirmation du mot de passe n'est pas validée",
                    'PgAct' => "readUser"
                ]);
                return;
            }
            $UserE = new UserEntity();
            $UserE->set_Pk($Pk);
            $UserE->set_Pswd($_POST['Pswd']);
            $Fupdate = $this->UserM->update($UserE);
            $this->read($Fupdate);
        }
        else
        {
            $UserE = $this->UserM->read($Pk);
            echo $this->TemplateEngine->render("User/Update.twig", ['pUserTwig' => $UserE,
                'PgAct' => "readUser"]);
        }
    }

    public function read() : void
    {
        if(!$this->requireLogin()) return;
        if(isset($_GET['Pk']))
        {
            if(func_num_args()) $NbUpdat = func_get_arg(0);
            try
            {
                $Pk = (int) $_GET['Pk'];
                $UserE = $this->UserM->read($Pk);
                if(isset($NbUpdat)) echo $this->TemplateEngine->render("User/Read.twig",
                    ['pUserTwig' => $UserE,
                        'NbUpdate' => $NbUpdat,
                        'PgAct' => "readUser"]);
                else echo $this->TemplateEngine->render("User/Read.twig",
                    ['pUserTwig' => $UserE,
                        'PgAct' => "readUser"]);
            }
            catch (\Exception)
            {
                header("Location: ?Ctrl=Home&Act=page404");
            }
        }
        else
        {
            $TUser = $this->UserM->list();
            if(func_num_args())
            {
                $NbDelete = func_get_arg(0);
                echo $this->TemplateEngine->render("User/List.twig", ['TUserTwig' => $TUser,
                    'NbDelete' => $NbDelete,
                    'PgAct' => "readUser"]);
            }
            else echo $this->TemplateEngine->render("User/List.twig", ['TUserTwig' => $TUser,
                'PgAct' => "readUser"]) ;
        }

    }
}