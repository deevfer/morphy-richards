<?php foreach ($blogsSecundarios as $blog): ?>
    <div class="col-md-6">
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
                    <a href="#">Consultar<span></span></a>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>