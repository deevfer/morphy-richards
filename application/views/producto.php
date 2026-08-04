<html lang="es">
    <head>
        <title>Morphy Richards | <?php echo $productInfo->product_name;?></title>
        <?php include('Shared/tags.php');?>
    </head>
    <header>
        <?php include('Shared/header.php');?>
    </header>

    <section class="__productContentBody">
        <div class="container-in">
            <div class="__productContentInfo">
                <div class="__productTitleContent">
                    <h2><?php echo $productInfo->product_resume;?></h2>
                    <h1><?php echo $productInfo->product_name;?></h1>
                    <p><?php echo $productInfo->product_sku;?></p>
                </div>
                <div class="__productContentDescImg">
                    <div class="row __centerVertical">
                        <div class="col-md-3">
                            <div class="__productDescInfo">
                                <p><?php echo $productInfo->product_description;?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="__productImgPrinc">
                                <img src="<?php echo base_url();?><?php echo $productInfo->url_photo;?>" alt="">
                            </div>
                            <div class="__productImgFeatureResume">
                                <p><?php echo $productInfo->product_features_resume;?></p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="__productDescSecImg">
                                <img src="<?php echo base_url();?><?php echo $productInfo->product_photo_sec;?>" alt="">
                            </div>
                            <div class="__productDescSecInfo">
                                <p><?php echo $productInfo->product_desc_sec;?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="__stores">
        <div class="container-in">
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
    <section class="__allInfoProduct">
        <div class="container-in">
            <div class="__allInfoProductContent">
                <div class="row __center">
                    <div class="col-md-6">
                        <div class="__sliderProductImgs">
                            <?php if (!empty($getSliderGalleryById)) : ?>
                                <?php foreach ($getSliderGalleryById as $rec) : ?>
                                    <div class="__sliderItemProduct">
                                        <div class="__sliderProductTitle">
                                            <h1><?php echo $rec->slider_title; ?></h1>
                                        </div>
                                        <div class="__imgProductImg">
                                            <img src="<?php echo base_url($rec->url_photo); ?>" alt="">
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <p>Este producto no tiene características en su galería.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-6 __right">
                        <div class="__galleryInfoProduct">
                            <?php if(!empty($getproductGalleryById)){?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="__imgTopProduct">
                                            <img src="<?php echo base_url(!empty($getproductGalleryById[0]->url_photo) ? $getproductGalleryById[0]->url_photo : 'assets/default-image.png'); ?>" alt="">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="__imgBottomProduct">
                                            <img src="<?php echo base_url(!empty($getproductGalleryById[1]->url_photo) ? $getproductGalleryById[1]->url_photo : 'assets/default-image2.png'); ?>" alt="">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="__imgBottomProduct">
                                            <img src="<?php echo base_url(!empty($getproductGalleryById[2]->url_photo) ? $getproductGalleryById[2]->url_photo : 'assets/default-image3.png'); ?>" alt="">
                                        </div>
                                    </div>
                                </div>
                            <?php }else{?>
                                <div class="row">
                                    <div class="col-md-12">
                                    </div>
                                </div>
                            <?php }?>
                            <div class="__productFeaturesContent">
                                <?php echo $productInfo->product_features;?>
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
        $('.__sliderProductImgs').slick({
            infinite: true,
            speed: 300,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 5000,
            swipeToSlide: true,
            dots:true,
            arrows:false,
            
            responsive: [
                {
                breakpoint: 1024,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    infinite: true,
                }
                },
                {
                breakpoint: 600,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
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
    <script>
        $(document).ready(function() {
            $("#categorias").addClass("active");
        });
    </script>
   
</html>