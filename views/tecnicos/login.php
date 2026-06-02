<?php use Daniel\Alcafe\Config\Parameters; ?>

<div class="login-wrapper">

    <div class="login-card">

        <img src="<?= Parameters::$BASE_URL ?>assets/img/logoAlcafe.jpg" 
             alt="ALCAFÉ" class="login-logo">

        <h3>Iniciar Sesión</h3>
        <p>Introduce tus credenciales para acceder</p>

        <form action="<?= Parameters::$BASE_URL ?>Tecnico/login" method="POST" class="login-form">

            <div class="login-form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" 
                       placeholder="usuario@alcafe.com" required>
            </div>

            <div class="login-form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" 
                       placeholder="••••••••" required>
            </div>

            <button type="submit" name="btnLogin" class="btn-login">
                <i class="bi bi-box-arrow-in-right"></i>
                Entrar
            </button>

        </form>

    </div>

</div>