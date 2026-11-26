<?php
    use Mgj\ProyectoBlog2025\Config\Parameters;
?>

<main class="main-content">
    <section>
        <h2>Panel de Entradas Recientes</h2>
        
        <?php
            $entradas = $data["entradas"]??NULL;
            $totalEntradas = $data["totalEntradas"]??NULL;
            $totalUsuarios = $data["totalUsuarios"]??NULL;

            include "components/componentTablePublic.php";


    // Cuántas entradas existen en el blog:
    echo "<article class='post-card'>
            <h4>Número total de Entradas en el Blog: ".$totalEntradas."</h4>
           </article>";

    // Cuántos usuarios existen:
    echo "<article class='post-card'>
            <h4>Número total de Usuarios Registrados: ".$totalUsuarios."</h3>
           </article>";           

?>


        <div>
            <a href='<?=Parameters::$BASE_URL?>Entrada/getAll' class='boton boton-verde'> Ver todas las entradas</a>
        </div>

    </section>
</main>



