<?php
/**
 * @package Bravis-Themes
 */
get_header(); ?>
<div class="container">
    <div class="row content-row">
        <div id="pxl-content-area" class="pxl-content-area col-12">
            <main id="pxl-content-main">
                <div class="pxl-error-inner">
                    <div class="pxl-error-holder">
                        <div class="pxl-error-image wow fadeInUp"><img src="<?php echo esc_url(get_template_directory_uri().'/assets/img/image-404.png'); ?>" /></div>
                        <h3 class="pxl-error-title wow fadeInUp">
                            <?php echo esc_html__('Page not found!', 'americ'); ?>
                        </h3>
                        <a class="btn pxl-btn-effect5 btn-secondary wow fadeInUp" href="<?php echo esc_url(home_url('/')); ?>">
                            <span class="pxl--btn-text-meta"><?php echo esc_html__('Go Back Home', 'americ'); ?></span>
                        </a>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>
<?php get_footer();
