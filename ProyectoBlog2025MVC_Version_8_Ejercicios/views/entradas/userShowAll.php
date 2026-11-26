<?php
    use Mgj\ProyectoBlog2025\Config\Parameters;

    $data = $data ?? [];
    $page = 1;
    if (isset($data["pagination"])) $page = $data["pagination"]->get_page();
    $search = $data["search"]??NULL;

?>

<main class="main-content">
    <section>
        <div class="management-header">
            <div class="header-info">
                <h1> Gestionar MIS Entradas/Publicaciones</h1>
                <p class="subtitle">Edita o elimina tus publicaciones rápidamente.</p>
                <p>Has accedido ha esta vista <?= isset($visitas) ?> veces.</p>
            </div>
            <a href="<?=Parameters::$BASE_URL?>Entrada/showCrear" class="boton boton-naranja">+ Nueva Entrada</a>            
        </div>


    <?php
            if ($search)    echo "<h2> Entradas búsqueda: $search (Página: $page)</h2>";
            else            echo "<h2> Todas las Entradas (Página: $page)</h2>";

            $entradas = $data["entradas"]??NULL;
    
    ?>
            <section class="search-section">
            <div class="search-box">
                <form action="<?=Parameters::$BASE_URL?>Entrada/showUserGestionar" method="GET">
                    <input type="text" id="searchInput" name="search" value="<?=$search?>" placeholder="Buscar por título" class="search-input">
                    <input type="hidden" name="pagePrint" value="<?=$data["pagination"]->get_page()?>"/>
                    <input type="submit" class="boton boton-azul" name="btnBuscar" value="Buscar"/>
                    <input type="submit" class="boton boton-naranja" name="btnGenerarPDF" value="Generar PDF Página Actual"/>
                    <input type="submit" class="boton boton-rojo" name="btnGenerarPDFAll" value="Generar PDF Todas las Páginas"/>

                </form>
                
            </div>
        </section>

    <?php
            $adminView = false; // para mostrar en componentTablePrivate únicamente las entradas del propio usuario.
            include "components/componentTablePrivate.php";

            if (isset($data["pagination"])) $data["pagination"]->render();

            
    ?>

    </section>
</main>


