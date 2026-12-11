<section class="login-contenedor">
    <div class="tarjeta login-tarjeta">
        <div class="tarjeta-cabecera">
            <h2>Plataforma de Gestión Académica</h2>
        </div>
        <div class="tarjeta-cuerpo">
            <form method="post" action="index.php?route=login">
                <div class="campo">
                    <label for="email">Correo</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button class="boton boton-primario" type="submit">Iniciar sesión</button>
            </form>
            <p class="texto-muted login-ayuda">Demostración: profesor@sc502.local / admin</p>
        </div>
    </div>
</section>
