<?php get_header();

while (have_posts()) : the_post();
    $_page_id = get_queried_object_id();
    $terms = wp_get_post_terms(get_the_ID(), 'debt-collector', array("fields" => "all"));
    $term = isset($terms[0]) ? $terms[0] : false;
    $phone_number = get_the_title();
    $formats = \AiContent\PhoneDirectory::generate_phone_formats($phone_number);
    $plugin_relative_path = str_replace(ABSPATH, '/', plugin_dir_path(__DIR__));
    $phone_icon = "<img src='" . $plugin_relative_path . "assets/phone.svg" . "' />";
    $phone_image_1 = "<img src='" . $plugin_relative_path . "assets/phone_1.webp" . "' />";
    $phone_image_2 = "<img src='" . $plugin_relative_path . "assets/phone_2.webp" . "' />";

    $title = str_replace('{phone_number}', get_the_title(), get_field('banner_title') ?: 'Constant calls from {phone_number}?<br /><span>Sue the Caller!</span>');

    $subtitle = get_field('banner_subtitle');
    if (!$subtitle) $subtitle = 'Has {debt_collector} called you from {phone_number}?';
    $subtitle = str_replace('{phone_number}', get_the_title(), $subtitle);
    $subtitle = str_replace('{debt_collector}', $term ? $term->name : '', $subtitle);

    $bullet_points = get_field('banner_bullet_points');
    if (!$bullet_points) {
        $bullet_points = array(
            array('text' => 'Learn why they are calling', 'icon_type' => 'class', 'icon' => 'icon-attention'),
            array('text' => 'Stop the calls', 'icon_type' => 'class', 'icon' => 'icon-stop-triangle'),
            array('text' => 'Receive compensation for FDCPA violations', 'icon_type' => 'class', 'icon' => 'icon-balance01'),
            array('text' => 'Pay nothing unless we win', 'icon_type' => 'svg', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" style="width: 20px;height: 18px;fill: #fff;">
                <path d="M64 64C28.7 64 0 92.7 0 128L0 384c0 35.3 28.7 64 64 64l448 0c35.3 0 64-28.7 64-64l0-256c0-35.3-28.7-64-64-64L64 64zm64 320l-64 0 0-64c35.3 0 64 28.7 64 64zM64 192l0-64 64 0c0 35.3-28.7 64-64 64zM448 384c0-35.3 28.7-64 64-64l0 64-64 0zm64-192c-35.3 0-64-28.7-64-64l64 0 0 64zM288 160a96 96 0 1 1 0 192 96 96 0 1 1 0-192z"></path>
            </svg>')
        );
    }

    $cta_text = get_field('banner_cta_text');
    if (!$cta_text) $cta_text = 'Call {phone_number}';
    $cta_text = str_replace('{phone_number}', current_phone(get_queried_object_id()), $cta_text);

    $footer_text = get_field('banner_footer_text');
    if (!$footer_text) $footer_text = 'Call or fill out the form to request your free case evaluation.';
?>
    <div class="bnr directory-banner">
        <div class="directory-banner-overlay"></div>
        <div class="ctnr">
            <div class="holder none r-txt-m">
                <div class="directory-banner-content">
                    <div class="directory-banner-left">
                        <div class="directory-banner-mobile"></div>
                        <div class="directory-banner-overlay-mobile"></div>
                        <h1><?= $title ?></h1>
                        <div>
                            <h2><?= $subtitle ?></h2>
                            <ul>
                                <?php foreach ($bullet_points as $point) : ?>
                                    <li>
                                        <?php if ($point['icon_type'] !== 'svg') : ?>
                                            <i class="<?= $point['icon'] ?>"></i>
                                        <?php else: ?>
                                            <?= $point['icon'] ?>
                                        <?php endif; ?>
                                        <?= $point['text'] ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <a href="tel:<?= clean_phone(current_phone(get_queried_object_id())); ?>" class="btn anchor-link btn-white">
                            <?= $cta_text ?>
                        </a>
                        <small class="d-block">
                            <?= $footer_text ?>
                        </small>
                    </div>

                    <?php
                    $_show_menu_box = get_field('show_menu_box', $_page_id);
                    $_menu = get_field('menubox', $_page_id);
                    $_title = get_field('menutitle', $_page_id);
                    $_menudisplay = get_field('menudisplay', $_page_id);
                    if ($_menudisplay == 'sidebar-top' && $_show_menu_box) echo menubox_html($_menu, $_title);
                    if (empty($hide_aside_form)) {
                        $color_scheme = get_field('color_scheme', 'option');
                        $_form_color = 'default';
                        $_form_color = ($_form_color == 'default' && $color_scheme == 'red') ? 'red' : ''; ?>
                        <aside id="s" class="directory-banner-right">
                            <div class="form-holder <?php echo $_form_color; ?>">
                                <?php $form_title = get_field('aside_form_title', get_queried_object_id()) ? get_field('aside_form_title', get_queried_object_id()) : get_field('aside_form_title', 'option');
                                if ($form_title) { ?>
                                    <p class="h2"><?php echo $form_title ?></p>
                                <?php } ?>
                                <form class="form-validation" method="post" action="<?= get_site_url(); ?>/wp-json/v1/leads">
                                    <input name="form_variant" id="form_variant" type="hidden" value="sidebar" />
                                    <?php lead_form_html(null) ?>
                                </form>
                            </div>
                        </aside>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <main id="main">
        <?php
        global $post;
        $current_post = $post;
        $home_page_id = get_option('page_on_front');
        $post = get_post($home_page_id);
        ?>
        <?php if (have_rows('blocks')) : ?>
            <?php while (have_rows('blocks')) : the_row(); ?>
                <?php if (in_array(get_row_layout(), ['logo-carusel', 'text-carusel'])):
                    get_template_part('blocks/blocks/layout', get_row_layout());
                ?>
                <?php elseif (get_row_layout() === 'notification_bar') : ?>
                    <?php $notif_bar_html = '<div class="notification-bar"><div class="ctnr">' . apply_filters('the_content', get_sub_field('text')) . '</div></div>'; ?>
                <?php elseif (get_row_layout() === 'google-reviews') : ?>
                    <?php $harassment_block = get_field('harassment_block', 'option'); ?>
                    <?php if ($harassment_block) : ?>
                        <section class="phone-formats-block">
                            <div class="ctnr">
                                <div class="left">
                                    <h2>Ways You Might See This Number</h2>
                                    <h3><?= $phone_number  ?></h3>
                                    <div class="numbers-list">
                                        <?php foreach ($formats as $number_format) {
                                            echo "<div class='phone-number-format'>" . $phone_icon . $number_format . "</div>";
                                        } ?>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="phone-mockups-section bg-gray">
                            <div class="ctnr">
                                <div class="left">
                                    <div class="phone-number"><?= $phone_number ?></div>
                                    <h3>This could be a Debt Collector calling you.</h3>
                                </div>
                                <div class="right">
                                    <div class="phone-mockup">
                                        <?= $phone_image_1 ?>
                                        <div class="number-mockup"><?= $phone_number ?></div>
                                    </div>
                                    <div class="phone-mockup">
                                        <?= $phone_image_2 ?>
                                        <div class="number-mockup"><?= $phone_number ?></div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="harassment-block">
                            <div class="ctnr">
                                <?php echo $harassment_block; ?>
                            </div>
                        </section>
                    <?php endif; ?>

                    <?php $rights_block = get_field('rights_block', 'option'); ?>
                    <?php if ($rights_block) : ?>
                        <section class="rights-block bg-gray">
                            <div class="ctnr">
                                <?php if (isset($rights_block['title']) && !empty($rights_block['title'])) : ?>
                                    <h2><?= $rights_block['title'] ?></h2>
                                <?php endif; ?>
                                <?php if (isset($rights_block['rights']) && !empty($rights_block['rights'])) : ?>
                                    <div class="rights-holder">
                                        <?php foreach ($rights_block['rights'] as $block) : ?>
                                            <div class="right-block">
                                                <?php $icon = $block['icon']; ?>
                                                <div class="ico-holder">
                                                    <img alt="img-description"
                                                        width="<?php echo $icon['width'] ?>"
                                                        height="<?php echo $icon['height'] ?>"
                                                        src="<?php echo $icon['img'] ?>" />
                                                </div>
                                                <?php if (isset($block['title']) && !empty($block['title'])) : ?>
                                                    <h3><?php echo $block['title'] ?></h3>
                                                <?php endif; ?>
                                                <?= $block['text']; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </section>
                    <?php endif; ?>

                    <?php $bottom_cta = get_field('bottom_cta', 'option'); ?>
                    <?php if ($bottom_cta) : ?>
                        <section class="cta-block">
                            <div class="ctnr">
                                <?php echo $bottom_cta ?>
                            </div>
                        </section>
                    <?php endif; ?>
                    <?php
                    get_template_part('blocks/blocks/layout', get_row_layout());
                    $post = get_post($current_post);
                    comments_template();
                    $post = get_post($home_page_id);
                    if (!empty($notif_bar_html)) echo $notif_bar_html;
                    ?>
                <?php elseif (get_row_layout() === 'intro') : ?>
                    <div class="intro-block">
                        <div class="ctnr"><?= wpautop(get_the_content($current_post)) ?></div>
                    </div>
                <?php endif; ?>
            <?php endwhile; ?>
        <?php endif; ?>
        <?php $post = $current_post; ?>
    </main>
<?php endwhile; ?>

<?php get_footer(); ?>