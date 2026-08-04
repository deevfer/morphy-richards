<html lang="es">
    <head>
        <title>Morphy Richards | Blog</title>
        <?php include('Shared/tags.php');?>
    </head>
    <header>
        <?php include('Shared/header.php');?>
    </header>


    <section class="__blog">
        <div class="container-in">
            <!-- <div class="__search">
                <div class="__searchBarContent">
                    <input type="text" id="__searchBar" placeholder="Buscar">
                    <span><img src="<?php echo base_url(); ?>assets/lupa.png" alt=""></span>
                </div>
            </div> -->
            <div class="__blogPrincipal">
                <div class="row __center">
                    <?php if ($blogPrincipal) : ?>
                        <div class="col-md-6">
                            <div class="__backBlogPrincipal">
                                <div class="__blogCategory">
                                    <h2><?php echo $blogPrincipal->blog_category; ?></h2>
                                </div>
                                <div class="__blogTitle">
                                    <h1><?php echo $blogPrincipal->blog_title; ?></h1>
                                </div>
                                <div class="__blogDesc">
                                    <p><?php echo $blogPrincipal->short_desc; ?></p>
                                </div>
                                <div class="__btnOverlay">
                                    <a href="<?php echo base_url();?>blog/article?name=<?php echo $blogPrincipal->short_url;?>">Consultar<span></span></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="__imgCoverBlogPrincipal">
                                <img src="<?php echo base_url()?><?php echo $blogPrincipal->blog_cover;?>" alt="">
                            </div>
                        </div>
                    <?php else : ?>
                        <p>No hay artículos disponibles.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="__blogArticles">
        <div class="container-in">
            <div class="row" id="blogContainer">
                <?php if (!empty($blogsSecundarios)) : ?>
                    <?php foreach ($blogsSecundarios as $blog) : ?>
                        <div class="col-md-6 blog-item">
                            <div class="__blogArticleItem">
                                <div class="__imgCoverBlogSec">
                                    <img src="<?php echo base_url() . $blog->blog_cover; ?>" alt="">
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
                                        <a href="<?php echo base_url(); ?>blog/article?name=<?php echo $blog->short_url; ?>">Consultar<span></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p>No hay artículos disponibles.</p>
                <?php endif; ?>
            </div>

            <div class="row">
                <div class="col-md-12 text-center">
                    <div class="__btnOverlay __btnVerMas">
                        <a id="verMasBtn">Ver más<span></span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="__conoceInnovacion __contactanosBlog">
        <div class="container-in">
            <div class="__conoceInnovacionBack">
                <div class="__conoceInnovacionBackContent">
                    <h2>Contáctanos</h2>
                    <h1>Únete a nuestra red de distribución</h1>
                    <div class="__btnOverlay">
                        <a href="<?php echo base_url();?>contacto">Ver más<span></span></a>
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
            $("#blog").addClass("active");
        });
    </script>
    <script>
        $(document).ready(function() {
            var offset = 5; // Comenzamos con 5 blogs mostrados
            var base_url = "<?php echo base_url(); ?>";

            $('#verMasBtn').click(function() {
                $(this).html('Cargando...<span></span>').addClass('disabled');

                $.ajax({
                    url: base_url + 'blog/cargarMasBlogs',
                    type: 'POST',
                    data: { offset: offset },
                    dataType: 'json',
                    success: function(response) {
                        if (response.length > 0) {
                            $.each(response, function(index, blog) {
                                $('#blogContainer').append(`
                                    <div class="col-md-6 blog-item">
                                        <div class="__blogArticleItem">
                                            <div class="__imgCoverBlogSec">
                                                <img src="${base_url}${blog.blog_cover}" alt="">
                                            </div>
                                            <div class="__blogArticleContent">
                                                <div class="__blogCategory">
                                                    <h2>${blog.blog_category}</h2>
                                                </div>
                                                <div class="__blogTitle">
                                                    <h1>${blog.blog_title}</h1>
                                                </div>
                                                <div class="__blogDesc">
                                                    <p>${blog.short_desc}</p>
                                                </div>
                                                <div class="__btnOverlay">
                                                    <a href="${base_url}blog/article?name=${blog.short_url}">Consultar<span></span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                `);
                            });

                            offset += 4; // Aumentamos el offset
                            $('#verMasBtn').html('Ver más<span></span>').removeClass('disabled');
                        } else {
                            $('#verMasBtn').html('No hay más artículos').addClass('disabled');
                        }
                    },
                    error: function() {
                        alertify.alert('Error', 'Ocurrió un problema al cargar más artículos. Inténtalo más tarde.');
                        $('#verMasBtn').html('Ver más<span></span>').removeClass('disabled');
                    }
                });
            });
        });
    </script>
   
</html>