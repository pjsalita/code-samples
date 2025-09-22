<?php get_header(); ?>
<main id="main">
    <div id="two-cols" class="no-padding">
        <div class="ctnr">
            <div id="c">
                <?php echo get_field("directory_page_intro", "option"); ?>

                <?php echo do_shortcode('[debt_collector_list][/debt_collector_list]'); ?>
            </div>
            <?php get_sidebar(); ?>
        </div>
    </div>
    <?php get_footer(); ?>