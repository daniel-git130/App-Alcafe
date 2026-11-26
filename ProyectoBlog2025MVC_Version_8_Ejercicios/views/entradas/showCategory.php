<?php
    use Mgj\ProyectoBlog2025\Config\Parameters;
?>

<main class="main-content">
    <section>

        <?php
            $entradas = $data["entradas"]??NULL;
            $categoria = $data["categoria"]??NULL;

            echo "<h2>Entradas categoría ".$categoria->nombre ."</h2>";
        
            include "components/componentSearch.php";
            include "components/componentTablePublic.php";

?>

    </section>
</main>

<script src="<?=Parameters::$BASE_URL?>assets/js/searchEntradas.js" defer></script>
