<!-- EL COMPONENT TABLE (DENTRO DE ENTRADAS) NECESITA UNA COLECCIÓN DE $entradas -->        
 <?php    
    use Mgj\ProyectoBlog2025\Config\Parameters;
    use Mgj\ProyectoBlog2025\Helpers\Authentication;
    use Mgj\ProyectoBlog2025\Helpers\DateConversions;

    echo "<div class='table-container'>
        <table id='entriesTable'>
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Categoría</th>
                    <th>Usuario</th>
                    <th>Fecha</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>";

                
    foreach($entradas as $entrada){
        echo "<tr>";
            echo "<td class='title-cell'>".$entrada->titulo."</td>";
            echo "<td class='cat-cell'><a href='".Parameters::$BASE_URL."Entrada/category&id=".$entrada->idCategoria."'>".$entrada->nombreCategoria."</a></td>";
            echo "<td class='user-cell'><a href=''>".$entrada->nombreUsuario. " ".$entrada->apellidos."</a></td>";
            echo "<td class='date-cell'>".DateConversions::formatearCastellano($entrada->fechaEntrada)."</td>";

            echo "<td class='actions-cell'>
                    <div class='actions-group'>

                        <a href='".Parameters::$BASE_URL."Entrada/getDetail&id=".$entrada->idEntrada."' class='boton boton-verde btn-sm'>Ver</a>";

                    if (($adminView && Authentication::isUserAdminLogged())
                        ||(!$adminView && Authentication::isUserLogged() && $entrada->idUsuario == $_SESSION["user"]->id)){   
                        
                        echo "<a href='".Parameters::$BASE_URL."Entrada/showEditar&id=".$entrada->idEntrada."' class='boton boton-azul btn-sm'>Editar</a>";
                        echo "<a href='".Parameters::$BASE_URL."Entrada/showEliminar&id=".$entrada->idEntrada."' class='boton boton-rojo btn-sm'>Eliminar</a>";
                        
                    }
            echo "</div></td>";

        echo "</tr>";        
    }
    echo "</tbody></table></div>";
?>