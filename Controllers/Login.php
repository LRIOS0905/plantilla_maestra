<?php
class Login extends Controllers
{

    protected $model;
    protected $views;

public function __construct()
{
    parent::__construct();
    
    // ✅ No necesitamos session_start() porque Config.php ya lo maneja
    if (isset($_SESSION['login'])) {
        header('Location: ' . base_url() . '/dashboard');
        exit;
    }
}


    // Método por defecto
    public function index()
    {
        $this->login();
    }

    public function login()
    {
        $data = [
            'page_tag' => "Login",
            'page_title' => "Secury Tech Services",
            'page_name' => "login",
            'page_functions_js' => "functions_login.js"
        ];
        $this->views->getView($this, "login", $data);
    }

    public function loginUsser()
    {
        if ($_POST) {
            if (empty($_POST['txtEmail']) || empty($_POST['txtPassword'])) {
                $arrResponse = ['status' => false, 'msg' => 'Error de datos'];
            } else {
                $strUsuario = strtolower(strClean($_POST['txtEmail']));
                $strPassword = $_POST['txtPassword'];

                $requestUser = $this->model->loginUser($strUsuario, $strPassword);

                if (empty($requestUser)) {
                    $arrResponse = ['status' => false, 'msg' => 'Usuario o contraseña incorrecta'];
                } else {
                    $_SESSION['idUser'] = $requestUser['idpersona'];
                    $_SESSION['login'] = true;

                    $this->model->sessionLogin($_SESSION['idUser']);
                    sessionUser($_SESSION['idUser']);

                    $arrResponse = ['status' => true, 'msg' => 'Ok'];
                }
            }
            echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
        }
        die();
    }

    public function resetPass()
    {
        if ($_POST) {
            $strEmail = strtolower(strClean($_POST['txtEmailReset']));

            if (empty($strEmail)) {
                $arrResponse = ['status' => false, 'msg' => 'Error de datos'];
            } else {
                $arrData = $this->model->getUserEmail($strEmail);

                if (empty($arrData)) {
                    $arrResponse = ['status' => false, 'msg' => 'Usuario no existente.'];
                } else {
                    $idpersona = $arrData['idpersona'];
                    $token = token(); // Genera token seguro

                    // Construye la URL de recuperación
                    $url_recovery = base_url() . '/login/confirmUser/' . urlencode($strEmail) . '/' . $token;

                    // Guarda el token en la BD
                    $requestUpdate = $this->model->setTokenUser($idpersona, $token);

                    if ($requestUpdate) {
                        $arrResponse = [
                            'status' => true,
                            'msg' => 'Token generado correctamente.',
                            'recovery_url' => $url_recovery // Solo para pruebas
                        ];
                    } else {
                        $arrResponse = [
                            'status' => false,
                            'msg' => 'No es posible realizar el proceso, intenta más tarde.'
                        ];
                    }
                }
            }

            echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
        }
        die();
    }


public function confirmUser(string $email, string $token)
{
    $strEmail = strClean(urldecode($email));
    $strToken = strClean($token);

    $arrResponse = $this->model->getUsuario($strEmail, $strToken);

    if (empty($arrResponse)) {
        header("Location: " . base_url());
        die();
    }

    $data = [
        'page_tag' => "Cambiar contraseña",
        'page_name' => "cambiar_contrasenia",
        'email' => $strEmail,
        'token' => $strToken,
        'page_functions_js' => "functions_login.js",
        'page_title' => "Cambiar Contraseña",
        'idpersona' => $arrResponse['idpersona']
    ];

    $this->views->getView($this, "cambiar_password", $data);
    die();
}


    public function setPassword()
    {
        if (empty($_POST['idUsuario']) || empty($_POST['txtPassword']) || empty($_POST['txtPasswordConfirm'])) {
            $arrResponse = ['status' => false, 'msg' => 'Error de datos'];
        } else {
            $intIdpersona = intval($_POST['idUsuario']);
            $strPassword = $_POST['txtPassword'];
            $strPasswordConfirm = $_POST['txtPasswordConfirm'];

            if ($strPassword !== $strPasswordConfirm) {
                $arrResponse = ['status' => false, 'msg' => 'Las contraseñas no son iguales'];
            } else {
                $requestPass = $this->model->insertPassword($intIdpersona, $strPassword);

                if ($requestPass) {
                    $arrResponse = ['status' => true, 'msg' => 'Contraseña actualizada con éxito'];
                } else {
                    $arrResponse = ['status' => false, 'msg' => 'No es posible realizar el proceso, intente más tarde'];
                }
            }
        }
        echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
        die();
    }
}
