<?php

    // require 'includes/config/database.php';
    use App\Propiedad;

    
    if($_SERVER['SCRIPT_NAME'] === '/anuncios.php') {
        $propiedades = Propiedad::all();
    } else {
        $propiedades = Propiedad::get(3);
    }
?>


<div class="contenedor-anuncios">

    <?php /** @var \App\Propiedad $propiedad */ ?>

    <?php foreach ($propiedades as $propiedad): ?>
        
            <div class="anuncio">
                <picture>
                    <!-- <source src="build/img/anuncio1.webp" type="image/webp"/>
                    <source src="build/img/anuncio1.jpg" type="image/jpg"/> -->
                    <img loading="lazy" src="/imagenes/<?php echo $propiedad->imagen; ?>" alt="Anuncio">
                </picture>
                <div class="contenido-anuncio">
                    <h3><?php echo $propiedad->titulo;?></h3>
                    <p><?php echo strlen($propiedad->descripcion) > 70 ? substr($propiedad->descripcion, 0, 70) : $propiedad->descripcion; ?></p>
                    <p class="precio">$<?php echo $propiedad->precio;?></p>
                    <ul class="iconos-caracteristicas">
                        <li>
                            <img class="icono" loading="lazy" src="build/img/icono_wc.svg" alt="icono wc"/>
                            <p><?php echo $propiedad->wc;?></p>
                        </li>
                        <li>
                            <img class="icono" loading="lazy" src="build/img/icono_estacionamiento.svg" alt="icono estacionamiento"/>
                            <p><?php echo $propiedad->estacionamiento;?></p>
                        </li>
                        <li>
                            <img class="icono" loading="lazy" src="build/img/icono_dormitorio.svg" alt="icono dormitorio"/>
                            <p><?php echo $propiedad->habitaciones;?></p>
                        </li>
                    </ul>
                    <a href="anuncio.php?id=<?php echo $propiedad->id;?>" class="boton-amarillo-block">
                        Ver Propiedad
                    </a>
                </div><!--Contenido Anuncios-->
            </div><!--Anuncio-->
    <?php endforeach; ?>

</div><!--contenedor-anuncios-->
