<html lang="es">
    <head>
        <title>Morphy Richards | Soporte</title>
        <?php include('Shared/tags.php');?>
    </head>
    <header>
        <?php include('Shared/header.php');?>
    </header>

    <section class="__coverSomos">
        <div class="container-in">
            <div class="__coverSomosContent">
                <div class="__overlayCoverSomos">
                    <img src="<?php echo base_url();?>assets/__coverSoporteTecnico.jpg" alt="" class="__desktop">
                    <img src="<?php echo base_url();?>assets/__coverSoporteTecnicoResp.jpg" alt="" class="__responsive">
                    <img src="<?php echo base_url();?>assets/__coverSoporteTecnico.jpg" alt="" class="__landscape">
                </div>
                <div class="__textCoverSomos __textCoverContact __textCoverSoporte">
                    <h1>Soluciones rápidas y efectivas para cualquier inconveniente</h1>
                    <p>Si necesitas ayuda con tu producto, nuestro equipo de expertos está listo para asistirte. Desde consultas técnicas hasta reparación, estamos aquí para asegurarnos de que tu experiencia con Morphy Richards sea impecable.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="__diagnosticoContent">
        <div class="container-in">
            <div class="__coverDiagnosticoContent">
                <div class="__overlayCoverDiagnostico">
                    <img src="<?php echo base_url();?>assets/__coverDiagnostico.png" alt="" class="__desktop">
                    <img src="<?php echo base_url();?>assets/__coverDiagnosticoResp.jpg" alt="" class="__responsive">
                    <img src="<?php echo base_url();?>assets/__coverDiagnostico.png" alt="" class="__landscape">
                </div>
                <div class="__textCoverDiagnostico">
                    <h1>Diagnóstico y solución de problemas</h1>
                    <p>Antes de solicitar asistencia, revisa nuestros manuales, puede ser un ajuste sencillo que puedes hacer tú mismo en casa.</p>
                    <p>Si deseas asistencia, llámanos al PBX: <a href="tel:+50222894900">+502 2289-4900</a></p>
                </div>
            </div>
        </div>
    </section>
    <section class="__solicitaContent">
        <div class="container-in">
            <div class="__solicitaContentBody">
                <div class="row">
                    <div class="col-md-6">
                        <div class="__solicitaItem">
                            <div class="__solicitaItemTitle">
                                <h1>Solicita reparación o servicio técnico</h1>
                                <p>Si tu producto necesita revisión, visita nuestro centro de servicio: Paseo Cayala zona 16. Distrito Moda G-104. Ciudad de Guatemala, Guatemala</p>
                            </div>
                            <div class="__solicitaItemIcon">
                                <img src="<?php echo base_url();?>assets/__reparacion.png" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="__solicitaItem __red">
                            <div class="__solicitaItemTitle">
                                <h1>Consulta sobre repuestos y accesorios</h1>
                                <p>Si deseas información sobre piezas de repuesto y accesorios, llámanos al PBX: <a href="tel:+50222894900">+502 2289-4900</a></p>
                            </div>
                            <div class="__solicitaItemIcon">
                                <img src="<?php echo base_url();?>assets/__repuestos.png" alt="">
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
            $("#soporte-tecnico").addClass("active");
        });
    </script>
   
</html>