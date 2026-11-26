<?php
    use Mgj\ProyectoBlog2025\Config\Parameters;
    use Mgj\ProyectoBlog2025\Helpers\Authentication;
?>

<main class="main-content">
    <section>
        
    
        
        <?php
            $entrada = $data["entrada"]??NULL;

            // Mostrar los datos
            if ($entrada){
                echo "<article class='post-card'>";
                        echo "<h2>Título: ".$entrada->titulo."</h2>";
                        echo "<p>Descripción: ".$entrada->descripcion."</p>";
                        echo "<p>Categoría: ".$entrada->nombreCategoria."</p>";
                        echo "<p>Fecha: ".$entrada->fechaEntrada."</p>";
                        echo "<p>Usuario: ".$entrada->nombreUsuario. " ".$entrada->apellidos."</p>";
                echo "</article>";


                echo "<div class='actions-group'>";
                    
                    if (Authentication::isUserAdminLogged()
                        ||(Authentication::isUserLogged() && $entrada->idUsuario == $_SESSION["user"]->id)){   
                            echo "<a href='".Parameters::$BASE_URL."Entrada/showEditar&id=".$entrada->idEntrada."' class='boton boton-azul btn-sm'>Editar</a>";
                            echo "<a href='".Parameters::$BASE_URL."Entrada/showEliminar&id=".$entrada->idEntrada."' class='boton boton-rojo btn-sm'>Eliminar</a>";
                        
                    }
                    
                    echo "<a href='".Parameters::$BASE_URL."View/goBack' class='boton boton-verde btn-sm'>Volver</a>";

                echo "</div>";

            }else{
                echo "<h3>No existen detalles de la entrada</h3>";
            }
            
?>

    </section>
</main>
