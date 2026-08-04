<html lang="es">
    <head>
        <title>Morphy Richards | <?php echo $blogByShortUrl->blog_title;?></title>
        <?php include('Shared/tags.php');?>
    </head>
    <header>
        <?php include('Shared/header.php');?>
    </header>


    <section class="__blog">
        <div class="container-in">
            <div class="__blogInfoSingle">
                <div class="__postDate">
                    <h2><?php echo $blogByShortUrl->blog_date;?></h2>
                </div>
                <div class="__postTitle">
                    <h1><?php echo $blogByShortUrl->blog_title;?></h1>
                </div>
                <div class="__postCover">
                    <img src="<?php echo base_url();?><?php echo $blogByShortUrl->blog_cover;?>" alt="<?php echo $blogByShortUrl->blog_title;?>">
                </div>
            </div>
        </div>
    </section>
    <section class="__postInfo">
        <div class="container-in">
            <div class="__postInfoBody">
                <?php echo $blogByShortUrl->blog_info;?>
            </div>
        </div>
    </section>

    <section class="__postRelatedArticles">
        <div class="container-in">
            <div class="__postRelatedArticlesContent">
                <div class="row">
                    <?php if (!empty($getRelatedArticles)) : ?>
                        <?php foreach ($getRelatedArticles as $blog) : ?>
                            <div class="col-md-6">
                                <div class="__blogArticleItem">
                                    <div class="__imgCoverBlogSec">
                                        <img src="<?php echo base_url()?><?php echo $blog->blog_cover;?>" alt="">
                                    </div>
                                    <div class="__blogArticleContent">
                                        <div class="__blogCategory">
                                            <h2><?php echo $blog->blog_category; ?></h2>
                                        </div>
                                        <div class="__blogTitle">
                                            <h1><?php echo $blog->blog_title; ?></h1>
                                        </div>
                                        <div class="__blogDesc">
                                            <p><?php echo $blog->short_desc; ?></p>
                                        </div>
                                        <div class="__btnOverlay">
                                            <a href="<?php echo base_url();?>blog/article?name=<?php echo $blog->short_url;?>">Consultar<span></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <h4>No hay artículos relacionados disponibles.</h4>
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
            $("#blog").addClass("active");
        });
    </script>
   
</html>