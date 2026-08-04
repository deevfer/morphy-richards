<div class="__header __menuDesktop">
    <div class="container-in">
        <div class="__itemsHeader">
            <div class="__logo">
                <a href="<?= base_url()?>"><img src="<?= base_url('assets/__logo.svg'); ?>" alt=""></a>
            </div>
            <div class="__links position-relative">
                <a href="<?= base_url();?>quienes-somos" id="somos">Quiénes somos</a>
                <a href="<?= base_url();?>innovacion" id="innovacion">Innovación</a>
                <div class="__categoriasLink">
                    <a href="#" id="categorias">Categorías</a>
                    <div class="__categoriasBody d-none">
                        <a href="<?= base_url();?>categorias/cocina" class="d-block px-3 py-2 text-dark" id="cocina">Cocina</a>
                        <a href="<?= base_url();?>categorias/hogar" class="d-block px-3 py-2 text-dark" id="hogar">Hogar</a>
                    </div>
                </div>
                <!-- <a href="<?php echo base_url();?>blog" id="blog">Blog</a> -->

                <div class="__soporteLink">
                    <a href="#" id="soporte">Soporte</a>
                    <div class="__categoriasBody __soporteBody d-none">
                        <a href="<?= base_url();?>soporte" class="d-block px-3 py-2 text-dark" id="soporte-tecnico">Soporte técnico</a>
                        <a href="<?= base_url();?>soporte/garantia" class="d-block px-3 py-2 text-dark" id="garantia">Garantía</a>
                    </div>
                </div>
                <a href="<?php echo base_url();?>contacto" id="contactanos">Contáctanos</a>
            </div>
        </div>
    </div>
</div>
<div class="__headerResponsive __menuResponsive">
    <nav>
      <div class="navbar">
        <div class="container nav-container">
            <input class="checkbox" type="checkbox" name="" id="" />
            <div class="hamburger-lines">
                <span class="line line1"></span>
                <span class="line line2"></span>
                <span class="line line3"></span>
            </div>  
          
            <div class="logoResp">
                <a href="<?= base_url()?>"><img src="<?= base_url('assets/__logo.svg'); ?>" alt=""></a>
            </div>
            <div class="menu-items">
                <li><a href="<?= base_url();?>quienes-somos" id="somosResp">Quiénes somos</a></li>
                <li><a href="<?= base_url();?>categorias/cocina" id="cocinaResp">Cocina</a></li>
                <li><a href="<?= base_url();?>categorias/hogar" id="hogarResp">Hogar</a></li>
                <li><a href="<?= base_url();?>soporte" id="soporte-tecnicoResp">Soporte técnico</a></li>
                <li><a href="<?= base_url();?>soporte/garantia" id="garantiaResp">Garantía</a></li>
                <li><a href="<?php echo base_url();?>contacto" id="contactanosResp">Contáctanos</a></li>
            </div>
        </div>
      </div>
    </nav>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const categorias = document.getElementById("categorias");
    const categoriasBody = document.querySelector(".__categoriasBody");

    categorias.addEventListener("click", function (event) {
        event.preventDefault();
        categoriasBody.classList.toggle("d-none");
    });

    document.addEventListener("click", function (event) {
        if (!categorias.contains(event.target) && !categoriasBody.contains(event.target)) {
            categoriasBody.classList.add("d-none");
        }
    });
});
document.addEventListener("DOMContentLoaded", function () {
    const soporte = document.getElementById("soporte");
    const soporteBody = document.querySelector(".__soporteBody");

    soporte.addEventListener("click", function (event) {
        event.preventDefault();
        soporteBody.classList.toggle("d-none");
    });

    document.addEventListener("click", function (event) {
        if (!soporte.contains(event.target) && !soporteBody.contains(event.target)) {
            soporteBody.classList.add("d-none");
        }
    });
});
</script>