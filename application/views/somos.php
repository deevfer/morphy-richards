<html lang="es">
    <head>
        <title>Morphy Richards | Quiénes Somos</title>
        <?php include('Shared/tags.php');?>
    </head>
    <header>
        <?php include('Shared/header.php');?>
    </header>
    <section class="__coverSomos">
        <div class="container-in">
            <div class="__coverSomosContent">
                <div class="__overlayCoverSomos">
                    <img src="<?php echo base_url();?>assets/__coverSomos.jpg" alt="" class="__desktop">
                    <img src="<?php echo base_url();?>assets/__coverSomosResp.jpg" alt="" class="__responsive">
                    <img src="<?php echo base_url();?>assets/__coverSomos.jpg" alt="" class="__landscape">
                </div>
                <div class="__textCoverSomos">
                    <h1>Diseño británico, innovación global</h1>
                    <p>En Morphy Richards, transformamos la tecnología en experiencias que enriquecen la vida cotidiana. Desde nuestros inicios en el Reino Unido, hemos sido pioneros innovadores, fusionando tecnología avanzada, diseño sofisticado y funcionalidad intuitiva para mejorar la vida diaria. Nuestra misión es clara: facilitar la vida en el hogar con innovación, eficiencia y sofisticación.</p>
                </div>
            </div>
        </div>
    </section>
    <section class="__presenciaSection">
        <div class="container-in">
            <div class="__presenciaContent">
                <div class="row">
                    <div class="col-md-6 __presenciaLeft">
                        <div class="__presenciaContentItem">
                            <h1>Más de 80 años diseñando el futuro del hogar</h1>
                            <p>Desde 1936, cuando Donal Murphy y Charles Richards unieron fuerzas para fundar Morphy Richards, nuestra marca ha liderado la evolución de electrodomésticos. Lo que comenzó con la producción de una sola plancha, hoy se ha convertido en un portafolio de productos innovadores presentes en millones de hogares alrededor del mundo.</p>
                        </div>
                    </div>
                    <div class="col-md-6 __presenciaRight">
                        <div class="__presenciaContentItemRight">
                            <div class="__contentPresencia">
                                <div class="__overlayPresencia"></div>
                                <img src="<?php echo base_url();?>assets/__presenciaCover.jpg" alt="" class="__desktop">
                                <img src="<?php echo base_url();?>assets/__presenciaCoverResp.jpg" alt="" class="__responsive">
                                <img src="<?php echo base_url();?>assets/__presenciaCover.jpg" alt="" class="__landscape">
                            </div>
                            <div class="__overlayPresenciaText">
                                <h2>Hoy, Morphy Richards está presente en millones de hogares alrededor del mundo</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="__productsSlider __historySliderBody">
        <div class="container-in">
            <div class="__productsSliderContent __evolucion">
                <div class="__productsSliderTitle">
                    <h1>Nuestra evolución.</h1>
                </div>

                <div class="__arrows">
                    <div class="__leftArrow">
                        <div class="__btnOverlay">
                            <a><span></span></a>
                        </div>
                    </div>
                    <div class="__rightArrow">
                        <div class="__btnOverlay">
                            <a><span></span></a>
                        </div>
                    </div>
                </div>
                <div class="__historySliderItems">
                <?php if (!empty($history) && is_array($history)) : ?>
                    <?php foreach ($history as $rec) : ?>
                        <div class="__productsSliderItems">
                            <div class="__itemSliderHistory">
                                <div class="__yearHistory">
                                    <h2><?php echo $rec->history_year;?></h2>
                                </div>
                                <div class="__descHistory">
                                    <p><?php echo $rec->history_description;?></p>
                                </div>
                                <div class="__pictHistory">
                                    <img src="<?php echo base_url();?><?php echo $rec->history_photo;?>" alt="">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p>No hay productos disponibles.</p>
                <?php endif; ?>

                </div>
            </div>
        </div>
    </section>
    <footer>
        <?php include('Shared/footer.php');?>
    </footer>

    <script>
        $(document).ready(function() {
            $("#somos").addClass("active");
            $("#somosResp").addClass("active");
        });
    </script>
    <script>
        $('.__historySliderItems').slick({
            dots: false,
            infinite: true,
            speed: 300,
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 5000,
            prevArrow: $('.__leftArrow'),
            nextArrow: $('.__rightArrow'), 
            responsive: [
                {
                breakpoint: 1024,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 2,
                    infinite: true,
                    dots: false
                }
                },
                {
                breakpoint: 600,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 2
                }
                },
                {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                }
                }
            ]
        });
    </script>
</html>