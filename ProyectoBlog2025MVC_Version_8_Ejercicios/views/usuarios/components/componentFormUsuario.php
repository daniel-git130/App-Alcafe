<?php
use Mgj\ProyectoBlog2025\Config\Parameters;
$readonly = ($modo == 'eliminar') ? 'disabled' : '';
//var_dump($data["usuario"]);
//    id - nombre - apellidos - email - password - fecha - rol
?>

    
<main class="main-content">
<div class="form-container-wide <?= ($modo == 'eliminar') ? 'border-rojo' : '' ?>">
    <header class="form-header">
        <h2 class="title-primary"><?= $tituloPagina ?></h2>
        <p class="subtitle">Completa la información del usuario.</p>
        <?php $info  = $data['info'] ??"";
        echo"$info";?>
    </header>

    <form id="mainEntryForm" action="<?= $formAction ?? '#' ?>" method="POST" class="entry-form">
        <?php
            if(!empty($data['validationsError'])){
                foreach($data['validationsError'] as $error){
                    echo"<p>$error</p>";
                    }   
            }
         ?>
        
        <input type="hidden" name="id" value="<?= ($data["usuario"]->id)??NULL ?>">

        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" 
                   value="<?=$_SESSION['user']->nombre ?? $data['dataPOST']['nombre'] ?? ''?>" <?= $readonly ?> required>
        </div>

        <div class="form-group">
            <label for="apellidos">Apellidos</label>
            <input type="text" id="apellidos" name="apellidos" 
                   value="<?=$_SESSION['user']->apellidos ?? $data['dataPOST']['apellidos'] ?? ''?>" <?= $readonly ?> required>
        </div>

        <div class="form-group">
            <label for="email">Email[*]</label>
            <input type="email" id="email" name="email"     
                   value="<?=$_SESSION['user']->email ?? $data['dataPOST']['email'] ??''?>" disabled required>    <!-- NO SE PERMITIRÁ CAMBIAR EL EMAIL -->
            <p class="subtitle">[*] El email del usuario no se permite cambiar</p>                   
        </div>
        

        <div class="form-group">
            <label for="password">Password[**]</label>
            <input type="text" id="password" name="password" value="" <?= $readonly ?> >
            <p class="subtitle">[**] Campo no obligatorio, completar el "Password" SOLO en caso de que se quiera modificar su valor</p>
        </div>
        


        <div class="form-actions-row">
            <?php
                if ($modo == 'crear') echo "<button type='submit' name='btnCrear' class='boton boton-verde'>Publicar Usuario</button>";
                elseif ($modo == 'editar') echo "<button type='submit' name='btnEditar' class='boton boton-verde'>Guardar Cambios</button>";
                elseif ($modo == 'eliminar') echo "<button type='submit' name='btnEliminar' class='boton boton-rojo'>Eliminar Usuario</button>";
            ?>            
            <a href="<?=Parameters::$BASE_URL?>View/goBack" class="boton boton-azul">Volver</a>

        </div>
    </form>
</div>
</main>