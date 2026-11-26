<?php
    use Mgj\ProyectoBlog2025\Config\Parameters;

    
    $page = 1;
    if (isset($data["pagination"])) $page = $data["pagination"]->get_page();
    $search = $data["search"]??NULL;
    $data = $data ?? [];

?>

<main class="main-content">
    <section>
    <h1> Administración de Entradas/Publicaciones</h1>
        
    <?php
            if ($search)    echo "<h2> Entradas búsqueda: $search (Página: $page)</h2>";
            else            echo "<h2> Todas las Entradas (Página: $page)</h2>";

            $entradas = $data["entradas"]??NULL;
    
    ?>
            <section class="search-section">
            <div class="search-box">
                <form action="<?=Parameters::$BASE_URL?>Entrada/showAdminGestionar" method="GET">
                    <input type="text" id="searchInput" name="search" value="<?=$search?>" placeholder="Buscar por título" class="search-input">
                    <input type="hidden" name="pagePrint" value="<?=$data["pagination"]->get_page()?>"/>
                    <input type="submit" class="boton boton-azul" name="btnBuscar" value="Buscar"/>
                    <input type="submit" class="boton boton-naranja" name="btnGenerarPDF" value="Generar PDF Página Actual"/>
                    <input type="submit" class="boton boton-rojo" name="btnGenerarPDFAll" value="Generar PDF Todas las Páginas"/>

                </form>
                
            </div>
        </section>

    <?php
            $adminView = true; // para mostrar en componentTablePrivate todas las entradas (administrador))
            include "components/componentTablePrivate.php";


            if (isset($data["pagination"])) $data["pagination"]->render();

            
    ?>

    </section>
</main>


