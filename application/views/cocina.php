<html lang="es">
    <head>
        <title>Morphy Richards | Cocina</title>
        <?php include('Shared/tags.php');?>
    </head>
    <header>
        <?php include('Shared/header.php');?>
    </header>
    <section class="__productContent">
        <div class="container-in">
            <div class="__productBody">
                <h1>Cocina</h1>
                <div class="__productBodyProducts">
                    <div class="row">

                        <div class="col-md-5">
                            <?php if (!empty($products) && is_array($products)) : ?>
                                <?php

                                $productToShow = null;
                                foreach ($products as $product) {
                                    if ($product->product_cover == 1) {
                                        $productToShow = $product;
                                        break; // Detener el bucle al encontrar el primer producto con cover = 1
                                    }
                                }

                                if (!$productToShow) {
                                    foreach ($products as $product) {
                                        if ($product->product_cover == 0) {
                                            $productToShow = $product;
                                            break; // Tomar el primer producto con cover = 0
                                        }
                                    }
                                }
                                ?>

                                <div class="__productCover">
                                    <div class="__imgProductCover">
                                        <img src="<?php echo base_url() . $productToShow->url_photo; ?>" alt="">
                                    </div>
                                    <div class="__backProductCover">
                                        <div class="__descProductCover">
                                            <div class="__infoProductCover">
                                                <h1><?php echo $productToShow->product_name; ?></h1>
                                                <h2><?php echo $productToShow->product_sku; ?></h2>
                                            </div>
                                            <div class="__verMas">
                                                <a href="<?php echo base_url(); ?>categorias/cocina/product/<?php echo $productToShow->product_sku; ?>">+</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <?php else : ?>
                                <p>No hay productos disponibles.</p>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-7">
                            <div class="__productsListContent">
                                <div class="row">
                                    <?php if (!empty($products) && is_array($products)) : ?>
                                        <?php 
                                        foreach ($products as $product) : ?>
                                            <?php
                                            if ($product->product_cover == 0 && $product !== $productToShow) :
                                            ?>
                                                <div class="col-md-4">
                                                    <div class="__productsList">
                                                        <div class="__imgProductList">
                                                            <img src="<?php echo base_url() . $product->url_photo; ?>" alt="">
                                                        </div>
                                                        <div class="__productsListDesc">
                                                            <div class="__infoProductList">
                                                                <h1><?php echo $product->product_name; ?></h1>
                                                                <h2><?php echo $product->product_sku; ?></h2>
                                                            </div>
                                                            <div class="__verMas">
                                                                <a href="<?php echo base_url(); ?>categorias/cocina/product/<?php echo $product->product_sku; ?>">+</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php else : ?>
                                        <p>No hay productos disponibles.</p>
                                    <?php endif; ?>
                                </div>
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
            $("#categorias").addClass("active");
            $("#cocina").addClass("active");
        });
    </script>
   
</html>