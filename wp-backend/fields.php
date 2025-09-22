<?php

namespace App;

// Register All Field Setup
new Fields\AboutPageFields;
new Fields\BannerOptionFields;
new Fields\CareerItemFields;
new Fields\CareersPageFields;
new Fields\CategoryFields;
new Fields\ContactPageFields;
new Fields\FaqFields;
new Fields\FrontPageFields;
new Fields\LayoutOptions;
new Fields\LeadershipPageFields;
new Fields\MenuFields;
new Fields\PageBlocksFields;
new Fields\PartBlocksFields;
new Fields\PartsOptionFields;
new Fields\RepairOptionFields;
new Fields\SectionBlocksFields;
new Fields\SiteOptionFields;
new Fields\TechnologyOptionFields;
new Fields\TurbinesOptionFields;

/**
 * Boot Carbon Fields
 */
add_action('after_setup_theme', function () {
    \Carbon_Fields\Carbon_Fields::boot();
});
