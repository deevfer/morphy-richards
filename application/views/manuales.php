<html lang="es">
    <head>
        <title>Morphy Richards | Manuales</title>
        <?php include('Shared/tags.php');?>
    </head>
    <header>
        <?php include('Shared/header.php');?>
    </header>

    <section class="__ConsejosManualesCover">
        <div class="container-in">
            <div class="__blogPrincipal">
                <div class="row __center">
                    <div class="col-md-6">
                        <div class="__backBlogPrincipal">
                            <div class="__blogTitle">
                                <h1>Tu guía para aprovechar al máximo cada producto</h1>
                            </div>
                            <div class="__blogDesc">
                                <p>Encuentra los manuales de uso de nuestros electrodomésticos en un solo lugar. Desde la configuración inicial hasta consejos de mantenimiento, aquí tienes toda la información que necesitas para optimizar la vida útil de tu producto.</p>
                            </div>
                            <div class="__btnOverlay">
                                <a href="#">Explorar<span></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="__imgCoverBlogPrincipal">
                            <img src="<?php echo base_url()?>assets/__consejosCoverTop.jpg" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="__diagnosticoContent">
        <div class="container-in">
            <div class="__coverDiagnosticoContent">
                <div class="__overlayCoverDiagnostico">
                    <img src="<?php echo base_url();?>assets/__coverConsejos.png" alt="">
                </div>
                <div class="__textCoverDiagnostico __textCoverConsejos">
                    <h1>Consejos de mantenimiento y cuidado</h1>
                    <p>Extiende la vida útil de tu electrodoméstico con nuestras recomendaciones de limpieza, almacenamiento y uso adecuado.</p>
                    <div class="__btnOverlay">
                        <a href="#">Explorar<span></span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
   
    <section class="__faqSection">
        <div class="container-in">
            <div class="__faqContent">
                <div class="row __center">
                    <div class="col-md-6">
                        <div class="__faqTitle">
                            <h1>Preguntas frecuentes</h1>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="__faqText">
                            <p>Encuentra respuestas a las dudas más comunes sobre instalación, funcionamiento y seguridad de nuestros productos.</p>
                            <div class="__btnOverlay">
                                <a href="#">Explorar<span></span></a>
                            </div>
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
            $("#soporte").addClass("active");
            $("#manuales").addClass("active");
        });
    </script>
   
</html>