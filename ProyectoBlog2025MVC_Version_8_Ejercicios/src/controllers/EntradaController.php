<?php
namespace Mgj\ProyectoBlog2025\Controllers;
use Mgj\ProyectoBlog2025\Config\Parameters;
use Mgj\ProyectoBlog2025\Models\EntradaModel;
use Mgj\ProyectoBlog2025\Models\UsuarioModel;
use Mgj\ProyectoBlog2025\Models\CategoriaModel;
use Zebra_Pagination;
use Mgj\ProyectoBlog2025\Helpers\LogFactory;
use Psr\Log\LoggerInterface;
use Mgj\ProyectoBlog2025\Controllers\PDFController;
use Mgj\ProyectoBlog2025\Helpers\Authentication;
use Mgj\ProyectoBlog2025\Entities\EntradaEntity;
use Mgj\ProyectoBlog2025\Helpers\GoRoute;
use Mgj\ProyectoBlog2025\Helpers\Validations;

class EntradaController{
    
    private LoggerInterface $log;

    public function __construct(){
        $this->log = LogFactory::getLogger("EntradaController");
    }

    public function print(){
        // ¿Se ha solicitado GENERAR UN PDF DE ENTRADAS?
        
        
        

    }
    public function getAll(){

        $entradaModel = new EntradaModel();
        $search = $_GET["search"]??NULL;
        $page = $_GET["page"]??$_GET["pagePrint"]??"1";        

        // Paginación:
        $pagination = new Zebra_Pagination();
        $pagination->base_url(Parameters::$BASE_URL."Entrada/getAll?search=".$search, false);                
        $numEntradas = $entradaModel->countSearch($search);
        $pagination->records($numEntradas);
        $pagination->records_per_page(Parameters::$PAGINATION_NUM_RECORDS);

        $regOrigen = ($page - 1) * Parameters::$PAGINATION_NUM_RECORDS;

        $entradas = $entradaModel->getAll($regOrigen, Parameters::$PAGINATION_NUM_RECORDS, $search);


        // QUÉ SE ESTÁ SOLICITANDO, getAll para GENERAR UN PDF o para Visualizarlo mediante una VISTA?  
        // -----------------------------------------------------------------------------------------------      
        

        if (isset($_GET["btnGenerarPDF"])){
            
            $titulo = "Entradas (página $page) ";
            if ($search) $titulo .= " Búsqueda: $search";

            (new PdfController())->print(["titulo" => $titulo, "entradas" => $entradas], "views/pdfs/entradas.php");
            exit();
        }

        if (isset($_GET["btnGenerarPDFAll"])){

            $titulo = "Todas las Entradas";
            if ($search) $titulo .= ". Búsqueda: $search";

            $entradasPDF = $entradaModel->getAll(NULL, NULL, $search);
            (new PdfController())->print(["titulo" => $titulo, "entradas" => $entradasPDF], "views/pdfs/entradas.php");
            exit();
        }

        // Vista:            
        ViewController::show('views/entradas/showAll.php', ["entradas" => $entradas,
                                                                            "search" => $search, 
                                                                            "pagination" => $pagination]);
                                                                            
    }


    public function getLast(){
            $entradaModel = new EntradaModel();
            $entradas = $entradaModel->getLast();
            $totalEntradas = $entradaModel->count();

            $usuarioModel = new UsuarioModel();
            $totalUsuarios = $usuarioModel->count();

            // Vista:       
            ViewController::show('views/entradas/showLast.php', [   "entradas" => $entradas, 
                                                                                    "totalEntradas" => $totalEntradas,
                                                                                    "totalUsuarios" => $totalUsuarios
                                                                                ]);       
            // Guardar Ruta (para poder ir posteriormente al mismo sitio)
            GoRoute::save("Entrada", "getLast");
            
    }

    
    public function getDetail(){
         $idEntrada = $_GET["id"]??null;

        if ($idEntrada){
            $entradaModel = new EntradaModel();
            $entrada = $entradaModel->getOne($idEntrada);

            // Vista:
            ViewController::show('views/entradas/showDetail.php', ["entrada" => $entrada]);
        }else{
            // Mostrar una vista de error:
            ViewController::showError(404);
        }               
    }

    public function category(){
         $idCategoria = $_GET["id"]??null;

        if ($idCategoria){
            $categoriaModel = new CategoriaModel();
            $categoria = $categoriaModel->getOne($idCategoria);
            if ($categoria){
                $entradaModel = new EntradaModel();
                $entradas = $entradaModel->getEntradasCategoria($idCategoria);

                // Vista:
                ViewController::show('views/entradas/showCategory.php', [   "entradas" => $entradas, 
                                                                                        "categoria" => $categoria
                                                                                    ]);

            // Guardar Ruta (para poder ir posteriormente al mismo sitio)
            GoRoute::save("Entrada", "category", ["id" => $idCategoria]);

            }else{
                ViewController::showError(404);    
            }
            
        }else{
            // Mostrar una vista de error:
            ViewController::showError(404);
        }   
    }


    public function showAdminGestionar(){   
        
    // SOLO PUEDEN GESTIONAR TODAS LAS ENTRADAS LOS USUARIOS QUE SEAN ADMINISTRADORES
    
        if (Authentication::isUserAdminLogged()){
            
            $entradaModel = new EntradaModel();
            $search = $_GET["search"]??NULL;
            $page = $_GET["page"]??$_GET["pagePrint"]??"1";        

            // Paginación:
            $pagination = new Zebra_Pagination();
            $pagination->base_url(Parameters::$BASE_URL."Entrada/showAdminGestionar?search=".$search, false);                
            $numEntradas = $entradaModel->countSearch($search);
            $pagination->records($numEntradas);
            $pagination->records_per_page(Parameters::$PAGINATION_NUM_RECORDS);

            $regOrigen = ($page - 1) * Parameters::$PAGINATION_NUM_RECORDS;

            $entradas = $entradaModel->getAll($regOrigen, Parameters::$PAGINATION_NUM_RECORDS, $search);


            // QUÉ SE ESTÁ SOLICITANDO, getAll para GENERAR UN PDF o para Visualizarlo mediante una VISTA?  
            // -----------------------------------------------------------------------------------------------      

            if (isset($_GET["btnGenerarPDF"])){
                
                $titulo = "Administrador. Entradas (página $page) ";
                if ($search) $titulo .= " Búsqueda: $search";

                (new PdfController())->print(["titulo" => $titulo, "entradas" => $entradas], "views/pdfs/entradas.php");
                exit();
            }

            if (isset($_GET["btnGenerarPDFAll"])){

                $titulo = "Administrador. Todas las Entradas";
                if ($search) $titulo .= ". Búsqueda: $search";

                $entradasPDF = $entradaModel->getAll(NULL, NULL, $search);
                (new PdfController())->print(["titulo" => $titulo, "entradas" => $entradasPDF], "views/pdfs/entradas.php");
                exit();
            }

            // Guardar Ruta (para poder ir posteriormente al mismo sitio)
            GoRoute::save("Entrada", "showAdminGestionar", ["page" => $page, "search" => $search]);

            ViewController::show('views/entradas/adminShowAll.php', ["entradas" => $entradas,
                                                                                           "search" => $search, 
                                                                                            "pagination" => $pagination]);

            


        }else{
            ViewController::showError(403);
        }
        

    }

    public function showUserGestionar(){   
        
    // EL USUARIO PUEDE GESTIONAR SUS PROPIAS ENTRADAS/PUBLICACIONES
    
        if (Authentication::isUserLogged()){
            
            $entradaModel = new EntradaModel();
            $search = $_GET["search"]??NULL;
            $page = $_GET["page"]??$_GET["pagePrint"]??"1";        

            // Paginación:
            $pagination = new Zebra_Pagination();
            $pagination->base_url(Parameters::$BASE_URL."Entrada/showUserGestionar?search=".$search, false);                
            $numEntradas = $entradaModel->countSearch($search, $_SESSION["user"]->id);
            $pagination->records($numEntradas);
            $pagination->records_per_page(Parameters::$PAGINATION_NUM_RECORDS);

            $regOrigen = ($page - 1) * Parameters::$PAGINATION_NUM_RECORDS;

            $entradas = $entradaModel->getAll($regOrigen, Parameters::$PAGINATION_NUM_RECORDS, $search, $_SESSION["user"]->id);


            // QUÉ SE ESTÁ SOLICITANDO, getAll para GENERAR UN PDF o para Visualizarlo mediante una VISTA?  
            // -----------------------------------------------------------------------------------------------      

            if (isset($_GET["btnGenerarPDF"])){
                
                $titulo = "Administrador. Entradas (página $page) ";
                if ($search) $titulo .= " Búsqueda: $search";

                (new PdfController())->print(["titulo" => $titulo, "entradas" => $entradas], "views/pdfs/entradas.php");
                exit();
            }

            if (isset($_GET["btnGenerarPDFAll"])){

                $titulo = "Administrador. Todas las Entradas";
                if ($search) $titulo .= ". Búsqueda: $search";

                $entradasPDF = $entradaModel->getAll(NULL, NULL, $search, $_SESSION["user"]->id);
                (new PdfController())->print(["titulo" => $titulo, "entradas" => $entradasPDF], "views/pdfs/entradas.php");
                exit();
            }

            // Guardar Ruta (para poder ir posteriormente al mismo sitio)
            GoRoute::save("Entrada", "showUserGestionar", ["page" => $page, "search" => $search]);

            ViewController::show('views/entradas/userShowAll.php', ["entradas" => $entradas,
                                                                                           "search" => $search, 
                                                                                            "pagination" => $pagination]);

            


        }else{
            ViewController::showError(403);
        }
        

    }

    public function showCrear(){

        if (Authentication::isUserLogged()){
        
            $categoriaModel = new CategoriaModel();
            $categorias = $categoriaModel->getAll();
            ViewController::show('views/entradas/showCrear.php', ["categorias" => $categorias]);

        }else{
            ViewController::showError(403);
        }
    }


    public function showEditar($errores = NULL, $statusUpdateEntrada = NULL){

        $idEntrada = $_GET["id"]??null;

        if ($idEntrada){
            $entradaModel = new EntradaModel();
            $entrada = $entradaModel->getOne($idEntrada);
        
            /*  SOLO PUEDEN EDITAR UNA ENTRADA:
              -- Los usuarios Administradores
              -- O si la entrada es del mismo usuario que la ha creado
            */

            if (Authentication::isUserAdminLogged() || 
                    (Authentication::isUserLogged() && $entrada->idUsuario == $_SESSION["user"]->id)){
                        
                $categoriaModel = new CategoriaModel();
                $categorias = $categoriaModel->getAll();

                ViewController::show('views/entradas/showEditar.php', ["entrada" => $entrada,
                                                                                        "categorias" => $categorias,
                                                                                        "errores" => $errores,
                                                                                        "statusUpdateEntrada" => $statusUpdateEntrada]);

            }else{
                ViewController::showError(403);
            }

        }else{
            ViewController::showError(404);
        }      

        
    }

    public function showEliminar(){

        $idEntrada = $_GET["id"]??null;

        if ($idEntrada){
            $entradaModel = new EntradaModel();
            $entrada = $entradaModel->getOne($idEntrada);
        
            /*  SOLO PUEDEN ELIMINAR UNA ENTRADA:
              -- Los usuarios Administradores
              -- O si la entrada es del mismo usuario que la ha creado
            */

            if (Authentication::isUserAdminLogged() || 
                    (Authentication::isUserLogged() && $entrada->idUsuario == $_SESSION["user"]->id)){
        
                    $categoriaModel = new CategoriaModel();
                    $categorias = $categoriaModel->getAll();

                    ViewController::show('views/entradas/showEliminar.php', ["entrada" => $entrada, 
                                                                                                "categorias" => $categorias]);                                                                                             
                        
            }else{
                ViewController::showError(403);
            }

        }else{
            ViewController::showError(404);
        }      
    }

    public function crear(){

        if (Authentication::isUserLogged() && isset($_POST['titulo'])){
            $categoriaModel = new CategoriaModel();
            $categorias = $categoriaModel->getAll();

                // Sanitizar y Validar los datos de la entrada
                $errores = [];
                    $titulo = $_POST['titulo'];
                    $descripcion = $_POST['descripcion'];
                    $categoria = $_POST['categoria'];

                    $errorTitulo = Validations::validarTituloEntrada($titulo);
                    if($errorTitulo) $errores[] = $errorTitulo;

                    $errorDescripcion = Validations::validarDescripcion($descripcion);
                    if($errorDescripcion) $errores[] = $errorDescripcion;

                    $categoriaModel = new CategoriaModel();
                    $errorCategoria = Validations::validarCategoriaEntrada($categoria, $categoriaModel);
                    if($errorCategoria) $errores[] = $errorCategoria;
                    
                    if (!empty($errores)) {
                        $this->showEditar($errores);
                        return;
                    }
                    
                
                 // Si no hay errores de validación:
                if (empty($errores)){
                    $entrada = new EntradaEntity();
                    $entrada->setTitulo($_POST['titulo'])
                            ->setDescripcion($_POST['descripcion'])
                            ->setCategoriaId($_POST['categoria'])
                            ->setUsuarioId($_SESSION['user']->id);
                    
                    $entradaModel = new EntradaModel();
                    $resultado = $entradaModel->create($entrada);

                    if ($resultado){
                            $_SESSION["statusLastAction"] = [
                                "tipo" => "exito",
                                "mensaje" => "La entrada se creó correctamente."
                            ];                
                    }else{
                            $_SESSION["statusLastAction"] = [
                                "tipo" => "error",
                                "mensaje" => "No se ha podido crear la entrada."
                            ];                
                    }   



                    ViewController::show('views/entradas/showCrear.php', ['dataPOST' => $_POST, 'categorias' => $categorias]);
                }else{
                     ViewController::show('views/entradas/showCrear.php', ['dataPOST' => $_POST, 'validationsError' => $errores, 'categorias' => $categorias]);
                }
                
            }else{
                ViewController::showError(403);
            }

    }

    public function editar(){

        if (isset($_POST['id'])){
                
                $entradaModel = new EntradaModel();
                $entrada = $entradaModel->getOne($_POST['id']);
                                
            /*  SOLO PUEDEN EDITAR UNA ENTRADA:
              -- Los usuarios Administradores
              -- O si la entrada es del mismo usuario que la ha creado
            */

            if (Authentication::isUserAdminLogged() || 
                    (Authentication::isUserLogged() && $entrada->idUsuario == $_SESSION["user"]->id)){
                
                    // Sanitizar y Validar los datos de la entrada
                    $errores = [];
                    $titulo = $_POST['titulo'];
                    $descripcion = $_POST['descripcion'];
                    $categoria = $_POST['categoria'];

                    $errorTitulo = Validations::validarTituloEntrada($titulo);
                    if($errorTitulo) $errores[] = $errorTitulo;

                    $errorDescripcion = Validations::validarDescripcion($descripcion);
                    if($errorDescripcion) $errores[] = $errorDescripcion;

                    $categoriaModel = new CategoriaModel();
                    $errorCategoria = Validations::validarCategoriaEntrada($categoria, $categoriaModel);
                    if($errorCategoria) $errores[] = $errorCategoria;
                    
                    if (!empty($errores)) {
                        $this->showEditar($errores);
                        return;
                    }
                    
                    // Si no hay errores de validación:
                    if (empty($errores)){
                        $entrada = new EntradaEntity();
                        $entrada->setId($_POST['id'])
                            ->setTitulo($_POST['titulo'])
                            ->setDescripcion($_POST['descripcion'])
                            ->setCategoriaId($_POST['categoria']);
                    
                        $entradaModel = new EntradaModel();
                        $resultado = $entradaModel->update($entrada);

                        if ($resultado){
                            $_SESSION["statusLastAction"] = [
                                "tipo" => "exito",
                                "mensaje" => "La entrada se editó correctamente."
                            ];                
                        }else{
                            $_SESSION["statusLastAction"] = [
                                "tipo" => "error",
                                "mensaje" => "No se ha podido editar la entrada."
                            ];                
                        }   


                        // Ir a la ruta guardada previamente.
                        GoRoute::go();                        


                    }else{
                        // Vista:
                        $this->showEditar($errores);
                    }
                }else{
                    ViewController::showError(403);
                }
        }else{
            ViewController::showError(404);
        }
    }

    public function eliminar(){
        if (isset($_POST['id'])){
                
            $entradaModel = new EntradaModel();
            $entrada = $entradaModel->getOne($_POST['id']);
            
            /*  SOLO PUEDEN ELIMINAR ENTRADAS:
              -- Los usuarios Administradores
              -- O si la entrada es del mismo usuario que la ha creado
            */

            if (Authentication::isUserAdminLogged() || 
                    (Authentication::isUserLogged() && $entrada->idUsuario == $_SESSION["user"]->id)){

                $resultado = $entradaModel->delete($_POST['id']);                
                if ($resultado){
                    $_SESSION["statusLastAction"] = [
                        "tipo" => "exito",
                        "mensaje" => "La entrada se eliminó correctamente."
                    ];                
                }else{
                    $_SESSION["statusLastAction"] = [
                        "tipo" => "error",
                        "mensaje" => "No se ha podido eliminar la entrada."
                    ];                
                }                    

                // Ir a la ruta guardada previamente.
                GoRoute::go();        

                
            }else{
                ViewController::showError(403);    
            }                                            
            
        }else{
            ViewController::showError(404);
        }
    }

    public function random(){
        $usuarioModel = new UsuarioModel();
        $usuarios = $usuarioModel->getAll();
        $idUsuario = "";
        $usuario = "";

        if(!Authentication::isUserLogged()){
            $idUsuario = $usuarios[rand(0,count($usuarios) -1)]->id;
            $usuario = $usuarioModel->getOne($idUsuario);
        }else{
            $idLogged = $_SESSION['user']->id;
            do{
                $idUsuario = $usuarios[rand(0,count($usuarios) -1)]->id;
                $usuario = $usuarioModel->getOne($idUsuario);
            }while($idUsuario == $idLogged);
        }

    
        if ($idUsuario){
            
            $entradaModel = new EntradaModel(); 
            $entradas = $entradaModel->getEntradasUsuario($idUsuario);
            
            $usuario = $usuarioModel->getOne($idUsuario);
                // Vista:
                ViewController::show('views/entradas/showAllUser.php', [   "entradas" => $entradas, 
                                                                                        "nombre" => $usuario->nombre ." ". $usuario->apellidos
                                                                                    ]);
            }else{
                ViewController::showError(404);    
            }
    }

    public function misEntradas() {
         if (!isset($_SESSION['user'])) {
            ViewController::showError(403);
            return;
        }

        $userId = $_SESSION['user']->id;

        $cookieNombre = 'visitas-mis-entradas' . $userId;

        $visitas = isset($_COOKIE[$cookieNombre]) ? (int)$_COOKIE[$cookieNombre] : 0;
        $visitas++;

        setcookie($cookieNombre, $visitas, time() +(30*24), "/");

        $entradaModel = new EntradaModel();
        $entradas = $entradaModel->getEntradasUsuario($userId);

        ViewController::show('views/entradas/userShowAll.php', [
            'entradas' => $entradas,
            'visitas' => $visitas
        ]);

    } 

}
