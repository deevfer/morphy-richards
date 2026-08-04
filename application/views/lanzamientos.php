<html lang="es">
    <head>
        <title>Morphy Richards | Lanzamientos</title>
        <?php include('Shared/tags.php');?>
    </head>
    <header>
        <?php include('Shared/header.php');?>
    </header>

    <section class="__lanzamientos">
            <div class="__lanzamientosCover">
                <div class="__overlayLanzamientos">
                    <div class="container-in">
                        <div class="__titleLanzamientosCover">
                            <h1>La evolución del aire está aquí</h1>
                        </div>
                    </div>
                </div>
                <video src="<?php echo base_url();?>assets/video/lanzamiento.mp4" autoplay muted playsinline loop></video>
            </div>
    </section>
    <section class="__lanzamientosInfo">
        <div class="container-in">
            <div class="__lanzamientosInfoContent">
                <div class="row">
                    <div class="col-md-6">
                        <div class="__lanzamientosInfoText">
                            <h1>Libertad de aire en cada rincón</h1>
                            <p>Su rotación 3D inteligente distribuye el aire de manera uniforme en cualquier dirección, refrescando cada rincón de tu hogar sin esfuerzo.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="__lanzamientosInfoImg">
                            <img src="<?php echo base_url();?>assets/__lanzamiento1.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="row __rowResponsive">
                    <div class="col-md-6">
                        <div class="__lanzamientosInfoImg">
                            <img src="<?php echo base_url();?>assets/__lanzamiento2.png" alt="">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="__lanzamientosInfoText">
                            <h1>Dale a tu espacio la frescura perfecta</h1>
                            <p>Con 4 tipos de viento ajustables, elige desde una brisa ligera hasta una ráfaga potente, ideal para cada momento del día.</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="__lanzamientosInfoText">
                            <h1>Un descanso más fresco y placentero</h1>
                            <p>Su modo nocturno y temporizador de 24 horas te permiten dormir con una brisa perfecta, apagándose automáticamente para mayor eficiencia y ahorro de energía.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="__lanzamientosInfoImg">
                            <img src="<?php echo base_url();?>assets/__lanzamiento3.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="__stores __lanzamientosStores">
        <div class="container-in">
            <h1>Muy pronto en:</h1>
            <div class="__storesImgs">
                <div class="__storeItem">
                    <img src="<?php echo base_url();?>assets/cemaco.png" alt="">
                </div>
                <div class="__storeItem">
                    <img src="<?php echo base_url();?>assets/max.png" alt="">
                </div>
                <div class="__storeItem">
                    <img src="<?php echo base_url();?>assets/elektra.png" alt="">
                </div>
                <div class="__storeItem">
                    <img src="<?php echo base_url();?>assets/siman.png" alt="">
                </div>
            </div>
        </div>
    </section>

    <footer>
        <?php include('Shared/footer.php');?>
    </footer>

    <!-- <script>
        $(document).ready(function() {
            $("#soporte").addClass("active");
        });
    </script> -->
   
</html>