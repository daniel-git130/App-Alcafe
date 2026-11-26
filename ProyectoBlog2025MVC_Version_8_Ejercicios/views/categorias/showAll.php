<?php
    use Mgj\ProyectoBlog2025\Config\Parameters;
?>

<main class="main-content">
    <section>
        
    <h2>Todas las Categorías</h2>
        
        <?php
            $categorias = $data["categorias"]??NULL;

    
    echo "<div class='table-container'>
        <table>
            <thead>
                <tr>
                    <th>Categoría</th>
                    <th>Número de Entradas</th>
                </tr>
            </thead>
            <tbody>";

                
    foreach($categorias as $categoria){
        echo "<tr>";
            echo "<td><a href='".Parameters::$BASE_URL."Entrada/category&id=".$categoria->id."'>".$categoria->nombreCategoria."</a></td>";
            echo "<td>".$categoria->numEntradas."</td>";
        echo "</tr>";        
    }
    echo "</tbody></table></div>";
    

?>

    </section>
</main>
