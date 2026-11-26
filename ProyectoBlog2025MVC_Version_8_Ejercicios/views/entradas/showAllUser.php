<?php
    use Mgj\ProyectoBlog2025\Config\Parameters;
?>

<main class="main-content">
    <section>

        <?php
            $entradas = $data["entradas"]??NULL;
            $usuario = $data["usuario"] ->nombre ??NULL;
    
            echo "<h2>Entradas del usuario   ".$usuario ."</h2>";
        
            include "components/componentSearch.php";
            include "components/componentTablePublic.php";

?>

    </section>
</main>

<script src="<?=Parameters::$BASE_URL?>assets/js/searchEntradas.js" defer></script>
