<html lang="es">
    <head>
        <title>Morphy Richards | Innovación</title>
        <?php include('Shared/tags.php');?>
    </head>
    <header>
        <?php include('Shared/header.php');?>
    </header>
    <section class="__coverSomos">
        <div class="container-in">
            <div class="__coverSomosContent">
                <div class="__overlayCoverSomos">
                    <img src="<?php echo base_url();?>assets/__coverInnovacionSection.jpg" alt="" class="__desktop">
                    <img src="<?php echo base_url();?>assets/__coverInnovacionSectionResp.jpg" alt="" class="__responsive">
                    <img src="<?php echo base_url();?>assets/__coverInnovacionSection.jpg" alt="" class="__landscape">
                </div>
                <div class="__textCoverSomos __innovacionTextCover">
                    <h1>Diseño Inteligente para una Vida Moderna.</h1>
                    <p>En Morphy Richards, la innovación es el motor que impulsa cada uno de nuestros productos. Nos enfocamos en integrar las últimas tecnologías para ofrecer electrodomésticos eficientes, intuitivos y con un diseño que se adapta a las necesidades del hogar modernodo.</p>
                </div>
            </div>
        </div>
    </section>
    <section class="__categoriasInnovacion">
        <div class="container-in">
            <div class="__categoriasInnovacionBody">
                <div class="row">
                    <div class="col-md-6 __leftInnovacion">
                        <div class="__categoriaInnovacionItem __bottomSpacer">
                            <div class="__overlayCategoriaInnovacion">
                                <div class="__backOverlay"></div>
                                <img src="<?php echo base_url();?>assets/__eficienciaEnergetica.png" alt="">
                            </div>
                            <div class="__textCategoriaInnovacion">
                                <h1>Eficiencia energética</h1>
                                <p>Optimiza el consumo para mayor rendimiento con menor gasto eléctrico.</p>
                                <!-- <div class="__btnOverlay">
                                    <a href="#">Consultar<span></span></a>
                                </div> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 __rightInnovacion">
                        <div class="__categoriaInnovacionItem __bottomSpacer">
                            <div class="__overlayCategoriaInnovacion">
                                <div class="__backOverlay"></div>
                                <img src="<?php echo base_url();?>assets/__sensoresInteligentes.png" alt="">
                            </div>
                            <div class="__textCategoriaInnovacion">
                                <h1>Sensores inteligentes</h1>
                                <p>Con diseño elegante y funcional para configurar tus electrodomésticos.</p>
                                <!-- <div class="__btnOverlay">
                                    <a href="#">Consultar<span></span></a>
                                </div> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 __leftInnovacion">
                        <div class="__categoriaInnovacionItem">
                            <div class="__overlayCategoriaInnovacion">
                                <div class="__backOverlay"></div>
                                <img src="<?php echo base_url();?>assets/__automatizacion.png" alt="">
                            </div>
                            <div class="__textCategoriaInnovacion">
                                <h1>Automatización</h1>
                                <p>Facilita tareas diarias con funciones programables y automáticas.</p>
                                <!-- <div class="__btnOverlay">
                                    <a href="#">Consultar<span></span></a>
                                </div> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 __rightInnovacion">
                        <div class="__categoriaInnovacionItem">
                            <div class="__overlayCategoriaInnovacion">
                                <div class="__backOverlay"></div>
                                <img src="<?php echo base_url();?>assets/__conexionWifi.png" alt="">
                            </div>
                            <div class="__textCategoriaInnovacion">
                                <h1>Conexión Wi Fi</h1>
                                <p>Controla y personaliza tus dispositivos desde cualquier lugar.</p>
                                <!-- <div class="__btnOverlay">
                                    <a href="#">Consultar<span></span></a>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="__conoceInnovacion">
        <div class="container-in">
            <div class="__conoceInnovacionBack">
                <div class="__conoceInnovacionBackContent">
                    <h2>Categorías</h2>
                    <h1>Conoce nuestros productos</h1>
                    <div class="__btnsCategorias">
                        <div class="__btnOverlay">
                            <a href="<?php echo base_url();?>categorias/cocina">Cocina<span></span></a>
                        </div>
                        <div class="__btnOverlay">
                            <a href="<?php echo base_url();?>categorias/hogar">Hogar<span></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <footer>
        <?php include('Shared/footer.php');?>
    </footer>

    <script>
        $(document).ready(function() {
            $("#innovacion").addClass("active");
        });
    </script>
   
</html>