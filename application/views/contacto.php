<html lang="es">
    <head>
        <title>Morphy Richards | Contacto</title>
        <?php include('Shared/tags.php');?>
    </head>
    <header>
        <?php include('Shared/header.php');?>
    </header>

    <section class="__coverSomos">
        <div class="container-in">
            <div class="__coverSomosContent">
                <div class="__overlayCoverSomos">
                    <img src="<?php echo base_url();?>assets/__coverContacto.jpg" alt="" class="__desktop">
                    <img src="<?php echo base_url();?>assets/__coverContactoResp.png" alt="" class="__responsive">
                    <img src="<?php echo base_url();?>assets/__coverContacto.jpg" alt="" class="__landscape">
                </div>
                <div class="__textCoverSomos __textCoverContact">
                    <h1>¿Necesitas más información sobre nuestros productos?</h1>
                    <p>Completa el formulario para que nuestro equipo se contacte contigo.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="__contactFormSection">
        <div class="container-in">
            <div class="__contactFormContent">
                <div class="row __center">
                    <div class="col-md-6">
                        <div class="__form">
                            <form id="formulario">
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="text" placeholder="Nombre completo" name="name" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" placeholder="Nombre de la empresa" name="company" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="email" placeholder="Correo electrónico" name="email" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="phone" placeholder="Teléfono" name="phone" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" placeholder="Asunto" name="type" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <textarea name="message" id="" placeholder="¿Tienes alguna pregunta específica?" required></textarea>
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
                    <div class="col-md-6 __contactImgPadd">
                        <div class="__contactImg">
                            <img src="<?php echo base_url();?>assets/__contactImg.png" alt="">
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
            $("#contactanos").addClass("active");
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
                url: base_url + 'contactForm',
                type: 'POST',
                dataType: 'JSON',
                data: data,
                cache: false,
                processData: false,
                contentType: false,
                success: function(response){
                    if(response === true){
                        alertify.alert('Formulario enviado', '¡El formulario se ha enviado con éxito, pronto uno de nuestros asesores te estará contactando!', function(){
                            window.location.href = base_url + 'contacto';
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