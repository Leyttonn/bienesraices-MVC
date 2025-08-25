
<main class="contenedor seccion">
    <h1>Contacto</h1>

    <?php if($mensaje) { ?>
        <p class="alerta exito"><?php echo $mensaje; ?></p>
    <?php } ?>

    <picture>
        <source src="build/img/destacada3.webp" type="image/webp">
        <source src="build/img/destacada3.jpg" type="image/jpeg">
        <img loading="lazy" src="build/img/destacada3.jpg" alt="Imagen Contacto">
    </picture>

    <h2>Llena el formulario de Contacto</h2>
    
    <form class="formulario" action="/contacto" method="POST">
        <fieldset>
            <legend for="">Informacion Personal</legend>

            <label for="nombre">Nombre:</label>
            <input type="text" placeholder="Tu Nombre" name="contacto[nombre]" id="nombre">

            <label for="mensaje">Mensaje:</label>
            <textarea name="contacto[mensaje]" id="mensaje"></textarea>
        </fieldset>

        <fieldset>
            <legend>Informacion sobre Propiedad</legend>
            
            <label for="opciones">Vende o Compra</label>
            <select name="contacto[tipo]" id="opciones">
                <option value="" disabled selected>-- Selecciones --</option>
                <option value="Compra">Compra</option>
                <option value="Vende">Vende</option>
            </select>

            <label for="presupuesto">Precio o Presupuesto</label>
            <input type="number" name="contacto[precio]" id="presupuestos">
        </fieldset>

        <fieldset>
            <legend>Contacto</legend>

            <p>Como desea contactarnos</p>

            <div class="forma-contacto">
                <label for="contactar-telefono">Telefono</label>
                <input type="radio" name="contacto[contacto]" value="telefono" id="contactar-telefono">
                
                <label for="contactar-email">E-mail</label>
                <input type="radio" name="contacto[contacto]" value="email" id="contactar-email">
            </div>

            <div id="contacto"></div>

        </fieldset>

        <input type="submit" value="Enviar" class="boton-verde">
    </form>
</main>
