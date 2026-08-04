<html lang="es">
    <head>
        <title>Morphy Richards | Inicio</title>
        <?php include('Shared/tags.php');?>
    </head>
    <header>
        <?php include('Shared/header.php');?>
    </header>
    <section class="__cover">
        <div class="container-in">
            <div class="__coverContent">
                <div class="row">
                    <div class="col-md-9">
                        <div class="__coverImgLeft">
                            <!-- <div class="__btnPlay">
                                <a href="#"><img src="<?= base_url('assets/__playIcon.png');?>" alt=""></a>
                            </div> -->
                            <div class="__coverOverlay">
                                <div class="__textOverlay">
                                    <h3>Lanzamientos</h3>
                                    <h1>Tecnología y diseño para tu hogar.</h1>
                                    <div class="__btnOverlay">
                                        <a href="<?php echo base_url();?>innovacion">Conoce más <span></span></a>
                                    </div>
                                </div>
                            </div>
                            <video src="<?php echo base_url();?>assets/video/lanzamiento.mp4" autoplay muted playsinline loop></video>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="__coverRightContent">
                            <div class="__coverImgRight">
                                <div class="__btnOverlay">
                                    <a href="<?php echo base_url();?>innovacion"><span></span></a>
                                </div>
                                <div class="__coverOverlay">
                                    <div class="__textOverlay">
                                        <h3>Innovación</h3>
                                        <h1>Tendencias de diseño en electrodomésticos.</h1>
                                    </div>
                                </div>
                                <img src="<?= base_url('assets/__cover2.jpg');?>" alt="">
                            </div>
                            <div class="__coverImgRight">
                                <div class="__btnOverlay">
                                    <a href="#productos"><span></span></a>
                                </div>
                                <div class="__coverOverlay">
                                    <div class="__textOverlay">
                                        <h3>Categorías</h3>
                                        <h1>Electrodomésticos inteligentes para ahorrar tiempo.</h1>
                                    </div>
                                </div>
                                <img src="<?= base_url('assets/__cover3.jpg');?>" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="__ctaLegado">
        <div class="container-in">
            <div class="__ctaLegadoContent">
                <h1>Un legado de innovación y diseño para el hogar</h1>
                <p>Desde sus inicios, Morphy Richards se ha comprometido con liderar el mercado de electrodomésticos premium para el hogar. Nuestro propósito es transformar la vida cotidiana a través de diseños innovadores, productos creativos y experiencias memorables que redefinen el estilo de vida moderno.</p>
                <div class="__btnOverlay">
                    <a href="<?php echo base_url();?>quienes-somos">Conoce nuestra historia <span></span></a>
                </div>
            </div>
        </div>
    </section>
    <section class="__categoriesLinks" id="productos">
        <div class="container-in">
            <div class="__categoriesTitle">
                <h1>¿Buscas un producto en específico?</h1>
            </div>
            <div class="__categoriesBodyContent">
                <div class="row">
                    <div class="col-md-6 __leftCategories">
                        <div class="__categoryBody __categoryLeft">
                            <div class="__backCategory">
                                <div class="__categoryOverlay"></div>
                                <img src="<?php echo base_url();?>assets/__backCategoryLeft.png" alt="">
                            </div>
                            <div class="__categoryContent">
                                <h1>Cocina</h1>
                                <div class="__btnOverlay">
                                    <a href="<?php echo base_url();?>categorias/cocina"><span></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 __rightCategories">
                        <div class="__categoryBody __categoryLeft">
                            <div class="__backCategory">
                                <div class="__categoryOverlay"></div>
                                <img src="<?php echo base_url();?>assets/__backCategoryRight.png" alt="">
                            </div>
                            <div class="__categoryContent">
                                <h1>Hogar</h1>
                                <div class="__btnOverlay">
                                    <a href="<?php echo base_url();?>categorias/hogar"><span></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="__productsSlider">
        <div class="container-in">
            <div class="__productsSliderContent">
                <div class="__productsSliderTitle">
                    <h1>Conoce nuestros top productos de temporada</h1>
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
                <div class="__productsSliderItems">
                <?php if (!empty($products) && is_array($products)) : ?>
                    <?php foreach ($products as $product) : ?>
                        <div class="__itemSlider">
                            <div class="__itemSliderImg">
                                <img src="<?php echo base_url($product->url_photo); ?>" alt="<?php echo htmlspecialchars($product->product_name, ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                            <div class="__itemSliderName">
                                <p><?php echo htmlspecialchars($product->product_name, ENT_QUOTES, 'UTF-8'); ?></p>
                                <div class="__btnOverlay">
                                    <?php 
                                        // Determina la URL según el id_category (1 = cocina, 2 = hogar)
                                        if ($product->id_category == 1) {
                                            // Si la categoría es cocina
                                            $categoryUrl = 'categorias/cocina/product';
                                        } elseif ($product->id_category == 2) {
                                            // Si la categoría es hogar
                                            $categoryUrl = 'categorias/hogar/product';
                                        } else {
                                            $categoryUrl = 'categorias/cocina/product'; 
                                        }
                                    ?>
                                    <a href="<?php echo base_url($categoryUrl . '/' . urlencode($product->product_sku)); ?>"><span></span></a>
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
    <section class="__ctaInnovacion">
        <div class="container-in">
            <div class="__ctaInnovacionBack">
                <div class="__ctaOverlayInnovacion">
                    <h3>Innovación</h3>
                    <h1>¿Qué tecnología usan nuestros electrodomésticos?</h1>
                    <div class="__btnOverlay">
                        <a href="<?php echo base_url();?>innovacion">Descúbrelo <span></span></a>
                    </div>
                </div>
                <img src="<?php echo base_url();?>assets/__coverInnovacion.png" alt="" class="__desktop">
                <img src="<?php echo base_url();?>assets/__coverInnovacionResp.png" alt="" class="__responsive">
                <img src="<?php echo base_url();?>assets/__coverInnovacion.png" alt="" class="__landscape">
            </div>
        </div>
    </section>
    <section class="__launchSection">
        <div class="container-in">
            <div class="__launchSectionContent">
                <div class="row __center">
                    <div class="col-md-7">
                        <div class="__launchContentText">
                            <h3>Lanzamientos</h3>
                            <h1>Tecnología y diseño para el hogar.</h1>
                            <p>Descubre nuestras últimas innovaciones que integran tecnología avanzada y un diseño elegante y funcional. Cada electrodoméstico está pensado para simplificar tu vida, optimizar tu tiempo y elevar el estilo de tu hogar con soluciones que hacen la diferencia.</p>
                            <div class="__btnOverlay">
                                <a href="<?php echo base_url();?>innovacion">¡Conócelos!<span></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="__launchContentImgCover">
                            <div class="__overlayLaunch">
                                <!-- <div class="__btnPlay">
                                    <a href="#"><img src="<?= base_url('assets/__playIcon.png');?>" alt=""></a>
                                </div> -->
                            </div>
                            <video src="<?php echo base_url();?>assets/video/lanzamiento.mp4" autoplay muted playsinline loop></video>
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
        $('.__productsSliderItems').slick({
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
                    slidesToShow: 3,
                    slidesToScroll: 3,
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
                // You can unslick at a given breakpoint now by adding:
                // settings: "unslick"
                // instead of a settings object
            ]
        });
    </script>
</html>