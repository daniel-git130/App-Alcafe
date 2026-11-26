<?php
use Mgj\ProyectoBlog2025\Config\Parameters;
$readonly = ($modo == 'eliminar') ? 'disabled' : '';
?>

    
<main class="main-content">
<div class="form-container-wide <?= ($modo == 'eliminar') ? 'border-rojo' : '' ?>">
    <header class="form-header">
        <h2 class="title-primary"><?= $tituloPagina ?></h2>
        <p class="subtitle">Completa la información de la publicación.</p>
    </header>

    <form id="mainEntryForm" action="<?= $formAction ?? '#' ?>" method="POST" class="entry-form">
        
        <input type="hidden" name="id" value="<?= ($data["entrada"]->idEntrada)??NULL ?>">

        <div class="form-group">
            <label for="titulo">Título de la Entrada</label>
            <input type="text" id="titulo" name="titulo" 
                   value="<?=$titulo?>" <?= $readonly ?> required>
        </div>

        <div class="form-group">
            <label for="categoria">Categoría</label>
            <div class="select-wrapper">
                <select id="categoria" name="categoria" <?= $readonly ?> required>
                    <?php if($modo == 'crear'): ?>
                        <option value="" disabled selected>Selecciona una temática...</option>
                    <?php endif; ?>
                    
                    <?php foreach ($data["categorias"] as $categoria): ?>
                        <option value="<?= $categoria->id ?>" 
                            <?= (isset($data["entrada"]) && $categoria->nombre == $data["entrada"]->nombreCategoria) ? 'selected' : '' ?>>
                            <?= $categoria->nombre ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="descripcion">Contenido</label>
            <textarea value="<?=$descripcion?> id="descripcion" name="descripcion" rows="10" <?= $readonly ?> required><?= $data["entrada"]->$descripcion ?? '' ?></textarea>
        </div>

        <div class="form-actions-row">
            <?php
                if ($modo == 'crear') echo "<button type='submit' class='boton boton-verde'>Publicar Entrada</button>";
                elseif ($modo == 'editar') echo "<button type='submit' class='boton boton-verde'>Guardar Cambios</button>";
                elseif ($modo == 'eliminar') echo "<button type='submit' class='boton boton-rojo'>Eliminar Entrada</button>";
            ?>            
            <a href="<?=Parameters::$BASE_URL?>View/goBack" class="boton boton-azul">Volver</a>

        </div>
    </form>
</div>
</main>