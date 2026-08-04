<html lang="es">
    <head>
        <title>Morphy Richards | Garantía</title>
        <?php include('Shared/tags.php');?>
    </head>
    <header>
        <?php include('Shared/header.php');?>
    </header>

    <section class="__coverSomos">
        <div class="container-in">
            <div class="__coverSomosContent">
                <div class="__overlayCoverSomos">
                    <img src="<?php echo base_url();?>assets/__coverGarantia.jpg" alt="" class="__desktop">
                    <img src="<?php echo base_url();?>assets/__coverGarantiaResp.jpg" alt="" class="__responsive">
                    <img src="<?php echo base_url();?>assets/__coverGarantia.jpg" alt="" class="__landscape">
                </div>
                <div class="__textCoverSomos __textCoverContact __textCoverGarantia">
                    <h1>Calidad garantizada, respaldo asegurado</h1>
                    <p>En Morphy Richards, la innovación es el motor que impulsa cada uno de nuestros productos. Nos enfocamos en integrar las últimas tecnologías para ofrecer electrodomésticos eficientes, intuitivos y con un diseño que se adapta a las necesidades del hogar modernodo.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="__solicitaContent">
        <div class="container-in">
            <div class="__solicitaContentBody">
                <div class="row">
                    <div class="col-md-12">
                        <div class="__garantiaItem">
                            <div class="__iconItem">
                                <img src="<?php echo base_url();?>assets/__consultaIcon.png" alt="">
                            </div>
                            <div class="__garantiContent">
                                <h1>Consulta nuestros términos y condiciones de la garantía</h1>
                                <p>Encuentra detalles sobre la duración de la garantía, qué aspectos cubre y los pasos a seguir en caso de necesitar asistencia.</p>
                                <div class="__btnOverlay">
                                    <a href="#">Consultar<span></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-md-6">
                        <div class="__garantiaItem">
                            <div class="__iconItem">
                                <img src="<?php echo base_url();?>assets/__registraIcon.png" alt="">
                            </div>
                            <div class="__garantiContent">
                                <h1>Registra tu producto</h1>
                                <p>Asegura el respaldo de tu compra registrando tu electrodoméstico. Con este paso, tendrás acceso a beneficios exclusivos y un servicio más ágil en caso de requerir soporte.</p>
                                <div class="__btnOverlay">
                                    <a href="#">Consultar<span></span></a>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </section>


    <section class="__solicitaAsistencia">
        <div class="container-in">
            <div class="__asistenciaContent">
                <div class="row">
                    <div class="col-md-6">
                        <div class="__garantiaItem">
                            <div class="__iconItem">
                                <img src="<?php echo base_url();?>assets/__asistenciaIcon.png" alt="">
                            </div>
                            <div class="__garantiContent">
                                <h1>Solicita asistencia</h1>
                                <p>Si tu producto presenta algún inconveniente cubierto por la garantía, ponte en contacto con nosotros. Nuestro equipo de soporte técnico te guiará en el proceso para que puedas obtener una solución rápida y efectiva.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="__form">
                            <form id="formulario">
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="text" placeholder="Nombre completo" name="name" required>
                                    </div>
                                    <div class="col-md-12">
                                        <input type="email" placeholder="Correo electrónico" name="email" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="phone" placeholder="Teléfono" name="phone" required>
                                    </div>
                                    <div class="col-md-6">
                                        <select name="product" id="" required>
                                            <option value="Selecciona tu producto" selected disabled>Selecciona tu producto</option>
                                            <option value="Ventilador 3D">Ventilador 3D</option>
                                            <option value="Ventilador Portátil Multifuncional">Ventilador Portátil Multifuncional</option>
                                            <option value="Plancha de Vapor">Plancha de Vapor</option>
                                            <option value="Licuadora portátil">Licuadora portátil</option>
                                            <option value="Cafetera de Goteo">Cafetera de Goteo</option>
                                            <option value="Hervidor de Agua">Hervidor de Agua</option>
                                            <option value="Tostador de 2 rebanadas">Tostador de 2 rebanadas</option>
                                            <option value="Licuadora">Licuadora</option>
                                            <option value="Tostador de 4 rebanadas">Tostador de 4 rebanadas</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <textarea name="message" id="" placeholder="Comentarios" required></textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="__btnOverlay">
                                            <button type="submit" id="btnSendForm">Enviar<span></span></button>
                                        </div>
                                    </div>
                                </div>
                            </form>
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
            $("#garantia").addClass("active");
        });
    </script>

    <script>
        $('#formulario').submit(function(event){
            event.preventDefault(); 
            var base_url = "<?php echo base_url();?>";
            var data = new FormData(this);
            var btn = $('#btnSendForm');

            // Deshabilitar botón y cambiar texto
            btn.prop('disabled', true).text('Enviando...');

            $.ajax({
                url: base_url + 'warrantyForm',
                type: 'POST',
                dataType: 'JSON',
                data: data,
                cache: false,
                processData: false,
                contentType: false,
                success: function(response){
                    if(response === true){
                        alertify.alert('Formulario enviado', '¡El formulario se ha enviado con éxito, pronto uno de nuestros técnicos te estará contactando!', function(){
                            window.location.href = base_url + 'soporte/garantia';
                        });
                        btn.prop('disabled', false).text('Enviar');
                    } else {
                        alertify.alert('Ha ocurrido un error, intenta de nuevo');
                        btn.prop('disabled', false).text('Enviar');
                    }
                },
                error: function(error){
                    console.log(JSON.stringify(error));
                    alertify.alert('Error', 'Ocurrió un problema al enviar el formulario. Inténtalo más tarde.');
                    btn.prop('disabled', false).text('Enviar');
                }
            });
        });
    </script>
   
</html>