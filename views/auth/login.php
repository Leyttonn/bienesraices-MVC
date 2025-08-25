<main class="contenedor seccion">
    <h1>Iniciar Secsion</h1>

    <?php foreach($errores as $error) : ?>
        <div class="alerta error">
            <?php echo $error; ?>
        </div>
    <?php endforeach; ?>

    <form method="POST" class="formulario seccion contenido-centrado" action="/login">
        <fieldset>
            <legend>Email y Password</legend>

            <label for="email">Email:</label>
            <input type="email" id="email" name='email' placeholder="Tu Email" >
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Tu Password" >

            <input type="submit" class="boton-verde" value="Iniciar Sesion">                
        </fieldset>
    </form>
</main>