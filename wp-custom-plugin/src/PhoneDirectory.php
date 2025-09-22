<?php

namespace AiContent;

use PhpOffice\PhpSpreadsheet\Reader\Csv;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use Orhanerday\OpenAi\OpenAi;

class PhoneDirectory
{
    private $apiKey = 'xxxxxxxxxx';
    private $file_mimes = ['text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
    private $background_process = false;
    private $columns = [
        'Defendant',
        'Phone',
    ];

    public function __construct()
    {
        add_action('init', [$this, 'init_fields']);
        add_action('init', [$this, 'register_taxonomy']);
        add_action('init', [$this, 'register_post_type']);
        add_action('admin_menu', [$this, 'register_submenu']);
        add_action('admin_post_upload_csv', [$this, 'submit_handler']);
        add_action('admin_notices', [$this, 'admin_notices']);
        add_action('template_include', [$this, 'page_template']);
        add_filter('comments_template', [$this, 'comment_template']);
        add_action('rest_api_init', [$this, 'template_endpoint']);
        add_action('aicontent_directory_generate', [$this, 'aicontent_directory_generate_handler']);
        add_action('wp_enqueue_scripts', [$this, 'template_styles']);
        add_action('wp_head', [$this, 'disable_autolink_tel']);
        add_shortcode('debt_collector_list', [$this, 'debt_collector_list']);

        $site_url = site_url();
    }

    public function init_fields()
    {
        if (!function_exists('acf_add_local_field_group')) return;

        acf_add_local_field_group(array(
            'key' => 'group_directory_banner',
            'title' => 'Directory Banner Settings',
            'fields' => array(
                array(
                    'key' => 'field_banner_title',
                    'label' => 'Banner Title',
                    'name' => 'banner_title',
                    'type' => 'text',
                    'instructions' => 'Enter the main title for the banner. Use {phone_number} to display the phone number.',
                    'default_value' => 'Constant calls from {phone_number}?<br /><span>Sue the Caller!</span>',
                    'placeholder' => 'Constant calls from {phone_number}?<br /><span>Sue the Caller!</span>',
                ),
                array(
                    'key' => 'field_banner_subtitle',
                    'label' => 'Banner Subtitle',
                    'name' => 'banner_subtitle',
                    'type' => 'text',
                    'instructions' => 'Enter the subtitle for the banner. Use {phone_number} to display the phone number and {debt_collector} for the debt collector name.',
                    'default_value' => 'Has {debt_collector} called you from {phone_number}?',
                    'placeholder' => 'Has {debt_collector} called you from {phone_number}?',
                ),
                array(
                    'key' => 'field_banner_bullet_points',
                    'label' => 'Bullet Points',
                    'name' => 'banner_bullet_points',
                    'type' => 'repeater',
                    'instructions' => 'Add bullet points to display in the banner',
                    'layout' => 'table',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_bullet_point_text',
                            'label' => 'Text',
                            'name' => 'text',
                            'type' => 'text',
                            'required' => 1,
                        ),
                        array(
                            'key' => 'field_bullet_point_icon_type',
                            'label' => 'Icon Type',
                            'name' => 'icon_type',
                            'type' => 'select',
                            'instructions' => 'Select the icon type',
                            'required' => 1,
                            'choices' => array(
                                'class' => 'Class',
                                'svg' => 'SVG',
                            ),
                        ),
                        array(
                            'key' => 'field_bullet_point_icon',
                            'label' => 'Icon',
                            'name' => 'icon',
                            'type' => 'text',
                            'instructions' => 'Enter the icon (e.g. icon-attention)',
                            'required' => 1,
                        ),
                    ),
                    'default_value' => array(
                        array(
                            'text' => 'Learn why they are calling',
                            'icon_type' => 'class',
                            'icon' => 'icon-attention',
                        ),
                        array(
                            'text' => 'Stop the calls',
                            'icon_type' => 'class',
                            'icon' => 'icon-stop-triangle',
                        ),
                        array(
                            'text' => 'Receive compensation for FDCPA violations',
                            'icon_type' => 'class',
                            'icon' => 'icon-balance01',
                        ),
                        array(
                            'text' => 'Pay nothing unless we win',
                            'icon_type' => 'svg',
                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" style="width: 20px;height: 18px;fill: #fff;">
                                <path d="M64 64C28.7 64 0 92.7 0 128L0 384c0 35.3 28.7 64 64 64l448 0c35.3 0 64-28.7 64-64l0-256c0-35.3-28.7-64-64-64L64 64zm64 320l-64 0 0-64c35.3 0 64 28.7 64 64zM64 192l0-64 64 0c0 35.3-28.7 64-64 64zM448 384c0-35.3 28.7-64 64-64l0 64-64 0zm64-192c-35.3 0-64-28.7-64-64l64 0 0 64zM288 160a96 96 0 1 1 0 192 96 96 0 1 1 0-192z"></path>
                            </svg>',
                        ),
                    ),
                ),
                array(
                    'key' => 'field_banner_cta_text',
                    'label' => 'Call Button Text',
                    'name' => 'banner_cta_text',
                    'type' => 'text',
                    'instructions' => 'Enter the text for the call button. Use {phone_number} to display the phone number.',
                    'default_value' => 'Call {phone_number}',
                    'placeholder' => 'Call {phone_number}',
                ),
                array(
                    'key' => 'field_banner_footer_text',
                    'label' => 'Footer Text',
                    'name' => 'banner_footer_text',
                    'type' => 'textarea',
                    'instructions' => 'Enter the text that appears below the call button',
                    'default_value' => 'Call or fill out the form to request your free case evaluation.',
                    'placeholder' => 'Call or fill out the form to request your free case evaluation.',
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'directory',
                    ),
                ),
            ),
            'menu_order' => 0,
            'position' => 'normal',
            'style' => 'default',
            'label_placement' => 'top',
            'instruction_placement' => 'label',
            'hide_on_screen' => '',
            'active' => true,
            'description' => '',
        ));
    }

    public function disable_autolink_tel()
    {
        if (is_singular('directory')) {
            echo '<meta name="format-detection" content="telephone=no">';
        }
    }

    public function debt_collector_list()
    {
        $args = array(
            'post_type' => 'directory',
            'orderby' => 'name',
            'order' => 'ASC',
            'post_status'  => 'publish',
            'posts_per_page' => -1,
        );

        $posts = get_posts($args);
        $grouped_posts = array();
        if (!empty($posts) && !is_wp_error($posts)) {
            foreach ($posts as $post) {
                $area_code = substr($post->post_name, 0, 3);
                if (! isset($grouped_posts[$area_code])) {
                    $grouped_posts[$area_code] = array();
                }
                $grouped_posts[$area_code][] = $post;
            }
        }

        if (!empty($grouped_posts)) {
            $output = '<div id="debt-collectors" class="az-listing">';

            $output .= '<div class="az-letters-wrap"><div class="az-letters"><ul class="az-links">';
            foreach (array_keys($grouped_posts) as $key => $letter) {
                $position_class = ($key % 2 == 0) ? 'even' : 'odd';
                $post_class = !empty($grouped_posts[$letter]) ? 'has-posts' : 'no-posts';
                $output .= "<li class='{$position_class} {$post_class}'><a href='#az-listing-letter-{$letter}'><span>{$letter}</span></a></li>";
            }
            $output .= '</ul></div></div>';

            $output .= '<div class="items-outer"><div class="items-inner">';
            foreach (array_keys($grouped_posts) as $letter) {
                if (isset($grouped_posts[$letter]) && ! empty($grouped_posts[$letter])) {
                    $output .= '<div class="letter-section" id="az-listing-letter-' . $letter . '">';
                    $output .= '<h2 class="letter-title"><span>' . $letter . '</span></h2>';
                    $output .= '<ul class="az-columns" style="margin:0;">';

                    foreach ($grouped_posts[$letter] as $post) {
                        $output .= '<li><a href="' . get_permalink($post) . '">' . $post->post_title . '</a></li>';
                    }

                    $output .= '</ul><div class="back-to-top" style="margin-bottom:20px;"><a href="#debt-collectors"> Back to top </a></div>';
                    $output .= '</div>';
                }
            }
            $output .= '</div>';

            $output .= '</div></div>';

            return $output;
        }
    }

    public function register_taxonomy()
    {
        $args = array(
            'hierarchical' => false,
            'labels' => array(
                'name'              => 'Debt Collectors',
                'singular_name'     => 'Debt Collector',
                'search_items'      => 'Search Debt Collectors',
                'all_items'         => 'All Debt Collectors',
                'edit_item'         => 'Edit Debt Collector',
                'update_item'       => 'Update Debt Collector',
                'add_new_item'      => 'Add New Debt Collector',
                'new_item_name'     => 'New Debt Collector Name',
                'menu_name'         => 'Debt Collectors',
            ),
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'query_var'         => true,
            'has_archive'       => true,
            'rewrite'           => array('slug' => 'debt-collector'),
        );

        register_taxonomy('debt-collector', 'directory', $args);
    }

    public function register_post_type()
    {
        $args = array(
            'labels' => array(
                'name' => 'Directories',
                'singular_name' => 'Directory',
                'add_new' => 'Add New',
                'add_new_item' => 'Add New Directory',
                'edit_item' => 'Edit Directory',
                'new_item' => 'New Directory',
                'view_item' => 'View Directory',
                'search_items' => 'Search Directories',
                'not_found' => 'No Directories found',
                'not_found_in_trash' => 'No Directories found in Trash',
                'menu_name' => 'Directories'
            ),
            'public' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'menu_position' => 20,
            'supports' => array('title', 'editor', 'custom-fields', 'comments'),
            'has_archive' => true,
            'rewrite' => array('slug' => 'debt-collector-phone-numbers'),
            'menu_icon' => 'dashicons-phone',
            'taxonomies' => array('debt-collector'),
        );
        register_post_type('directory', $args);
    }

    public function register_submenu()
    {
        add_submenu_page(
            'edit.php?post_type=directory',
            'Upload Directory',
            'CSV Upload',
            'manage_options',
            'aicontent_directory_menu',
            [$this, 'upload_form'],
        );
    }

    public function submit_handler()
    {
        if (!isset($_POST['upload_csv_nonce_field']) || !wp_verify_nonce($_POST['upload_csv_nonce_field'], 'upload_csv_nonce')) {
            $this->send_notice('Security check failed. Please try again.', 'error');
        }

        $sheetData = $this->get_sheet_data();

        for ($i = 1; $i < count($sheetData); $i++) { //skipping first row
            $defendant = $sheetData[$i][0];
            $phones = explode("\n", $sheetData[$i][1]); // Phones are separated by line breaks

            foreach ($phones as $phone) {
                $phone = trim($phone);
                $phone = preg_replace('/\D/', '', $phone);

                if (!empty($phone)) {
                    $formatted_phone = $this->format_phone_number($phone);

                    $data = [
                        'title' => $formatted_phone,
                        'phoneNumber' => $phone,
                        'companyName' => $defendant,
                        'overwrite' => isset($_POST['overwrite']),
                    ];

                    $this->insert_data($data);
                }
            }
        }

        if ($this->background_process) {
            wp_schedule_single_event(time() + 10, 'aicontent_directory_generate');
            $this->send_notice("Generating content in background. Generated posts will appear <a href='/wp-admin/edit.php?post_type=directory'>here</a>.");
        } else {
            $this->aicontent_directory_generate_handler();
            $this->send_notice("Content successfully generated. Check posts <a href='/wp-admin/edit.php?post_type=directory'>here</a>.");
        }
    }

    public function admin_notices()
    {
        $message = get_transient('aicontent_csv_upload_message');
        $type = get_transient('aicontent_csv_upload_message_type');

        if ($message) {
            echo '<div class="notice notice-' . $type . ' is-dismissible">
                <p>' . $message . '</p>
            </div>';
            delete_transient('aicontent_csv_upload_message');
        }
    }

    public function page_template($template)
    {
        if (is_singular('directory')) {
            $plugin_template = plugin_dir_path(__FILE__) . 'templates/single-directory.php';
        } else if (is_post_type_archive('directory')) {
            $plugin_template = plugin_dir_path(__FILE__) . 'templates/archive-directory.php';
        }

        return !empty($plugin_template) && file_exists($plugin_template) ? $plugin_template : $template;
    }

    public function comment_template($template)
    {
        if (is_singular('directory')) {
            $plugin_template = plugin_dir_path(__FILE__) . 'templates/comments.php';
        }

        return !empty($plugin_template) && file_exists($plugin_template) ? $plugin_template : $template;
    }

    public function template_styles()
    {
        if (is_singular('directory')) {
            wp_enqueue_style('ll-directory-styles', plugin_dir_url(__FILE__) . 'css/styles.css', [], '1.0.1', 'all');
        }
    }

    public function template_endpoint()
    {
        register_rest_route('ll-directory', 'template', array(
            'methods' => 'GET',
            'callback' => [$this, 'csv_template'],
            'permission_callback' => '__return_true'
        ));
    }

    public function upload_form()
    {
        $accept = implode(",", $this->file_mimes);
        // $authors = get_users(['orderby' => 'display_name']);
        // $options = '<option disabled selected value="">Select author</option>';

        // foreach ($authors as $author) {
        //     $name = get_the_author_meta('display_name', $author->ID);
        //     $options .= "<option value='{$author->ID}'>$name</option>";
        // }
        // <p>Author: <select name="author" required>' . $options . '</select></p>

        if (isset($_GET['delete_pending_directories'])) {
            global $wpdb;
            $table_name = $wpdb->prefix . 'aicontent_directory';
            $wpdb->query("TRUNCATE TABLE $table_name");
            $this->send_notice("Pending items in background are deleted.");
        }

        // Get count of pending items
        global $wpdb;
        $table_name = $wpdb->prefix . 'aicontent_directory';
        $pending_count = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");

        echo '<div class="wrap"><h2>Upload CSV for Directory</h2>';

        if ($pending_count > 0) {
            echo '<div class="notice notice-warning">
                <p>There are ' . $pending_count . ' pending items in the background queue. 
                <a href="' . admin_url('edit.php?post_type=directory&page=aicontent_directory_menu&delete_pending_directories=1') . '" onclick="return confirm(\'Are you sure you want to delete all pending items?\')">Delete Pending Items</a></p>
            </div>';
        }

        echo '<form enctype="multipart/form-data" method="post"  action="' . admin_url('admin-post.php') . '">
                <p>Download Template: <a href="/wp-json/ll-directory/template">Download</a></p>
                <p><label for="directory_file">Upload CSV/XSLX File:</label> <input type="file" id="directory_file" name="file" accept="' . $accept . '" required /></p>
                <p><label for="directory_overwrite">Overwrite existing posts:</label> <input type="checkbox" id="directory_overwrite" name="overwrite" />
                <p><input type="submit" name="upload_csv" value="Upload CSV" class="button-primary" /></p>
                <input type="hidden" name="action" value="upload_csv" />' . wp_nonce_field('upload_csv_nonce', 'upload_csv_nonce_field') . '
            </form>
        </div>';
    }

    public function csv_template()
    {
        // disable caching
        $now = gmdate("D, d M Y H:i:s");
        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");
        // header('Content-Type: text/csv; charset=utf-8');

        // disposition / encoding on response body
        header("Content-Disposition: attachment; filename=LL-Directory-Template.csv");
        header("Content-Transfer-Encoding: binary");

        ob_start();
        $output = fopen("php://output", 'w');
        fputcsv($output, $this->columns);

        fclose($output);

        echo ob_get_clean();
        exit();
    }

    private function format_phone_number($phone)
    {
        // Remove non-numeric characters (like dashes, spaces, parentheses)
        $phone = preg_replace('/\D/', '', $phone);

        // Check if the phone number is 10 digits long (you can adjust this based on your needs)
        if (strlen($phone) === 10) {
            // Format the phone number as XXX-XXX-XXXX
            $formatted_phone = preg_replace('/(\d{3})(\d{3})(\d{4})/', '$1-$2-$3', $phone);
            return $formatted_phone;
        }

        return $phone;
    }

    private function send_notice($message, $type = 'success')
    {
        set_transient('aicontent_csv_upload_message', $message);
        set_transient('aicontent_csv_upload_message_type', $type);
        wp_redirect(admin_url('edit.php?post_type=directory&page=aicontent_directory_menu'));
        exit;
    }

    private function get_sheet_data()
    {
        if (empty($_FILES['file']['name'])) {
            $this->send_notice('Please upload a file.', 'error');
        }

        if (!in_array($_FILES['file']['type'], $this->file_mimes)) {
            $this->send_notice("Upload only CSV or Excel file.", 'error');
        }

        try {
            $extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
            $reader = 'csv' == $extension ? new Csv() : new Xlsx();
            $spreadsheet = $reader->load($_FILES['file']['tmp_name']);
            $sheetData = $spreadsheet->getActiveSheet()->toArray();

            if (!$this->valid_file($sheetData)) {
                $this->send_notice("Invalid columns or empty file. Please upload using the template file.", 'error');
            }

            return $sheetData;
        } catch (\Throwable $th) {
            $this->send_notice("Something went wrong, please try again.", 'error');
        }
    }

    private function valid_file($data)
    {
        $rowsCount = count($data);

        if ($rowsCount <= 1) return false;

        $columns = $data[0] ?? [];

        return !count(array_diff($this->columns, $columns));
    }

    private function insert_data($data)
    {
        global $wpdb;

        $table_name = $wpdb->prefix . 'aicontent_directory';

        $wpdb->insert($table_name, $data);
    }

    public function aicontent_directory_generate_handler()
    {
        global $wpdb;

        $table_name = $wpdb->prefix . 'aicontent_directory';
        $rows = $wpdb->get_results("SELECT * FROM $table_name", ARRAY_A);

        foreach ($rows as $data) {
            $this->generate_content($data);
            $wpdb->delete($table_name, ['id' => $data['id']]);
        }
    }

    public function generate_content($data)
    {
        try {
            $existing_post = get_posts(array(
                'post_type' => 'directory',
                'name' => $data['title'],
                'post_status'  => ['draft'],
                'posts_per_page' => 1,
            ));

            if (empty($data['overwrite']) && !empty($existing_post)) return true;

            $content = $this->get_ai_response($data);
            $post_data = array(
                'post_title'   => $data['title'],
                'post_name' => $data['title'],
                'post_content' => $content,
                'post_type'    => 'directory',
                'post_status'  => 'draft',
                'comment_status' => 'open',
                'meta_input'   => array(
                    'phone' => $data['phoneNumber'],
                    'formatted_phone' => $data['title'],
                    'defendant' => $data['companyName'],
                ),
            );

            if (!empty($existing_post)) {
                $post_data['ID'] = $existing_post[0]->ID;
                $post_id = wp_update_post($post_data);
            } else {
                $post_id = wp_insert_post($post_data);
            }

            if ($post_id && !empty($data['companyName'])) {
                $data['companyName'] = str_replace(',', '', $data['companyName']);
                $data['companyName'] = sanitize_text_field($data['companyName']);
                wp_set_post_terms($post_id, $data['companyName'], 'debt-collector', true);
            }

            return true;
        } catch (\Throwable $th) {
            return false;
            error_log("AI Content Creation Error (generate_content):" . $th->getMessage());
        }
    }

    private function get_ai_response($data)
    {
        try {
            $openAi = new OpenAi($this->apiKey);
            $chat = $openAi->chat([
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    [
                        "role" => "user",
                        "content" => $this->build_prompt($data)
                    ],
                ],
                'temperature' => 0.7,
            ]);

            $response = json_decode($chat);

            return $response->choices[0]->message->content;
        } catch (\Throwable $th) {
            throw $th->getMessage();
        }
    }

    private function build_prompt($data)
    {
        $phoneNumber = $this->format_phone_number($data['phoneNumber']);
        $companyName = $data['companyName'];
        $prompt =  "Write a blog post titled \"{$phoneNumber}\" which belongs to {$companyName}, a debt collector. See below for similar content and list of heading choices. Do not suggest to block the phone number. Please return it in an SEO friendly HTML format, make texts wrapped with ** to be bold, make use of ul/ol, use h2 for the headings and do not include html, head, title, and body tags.\n
        \n
        Heading Choices:\n
        - Who Is Calling from {$phoneNumber}?\n
        - Understanding Calls from {$phoneNumber}\n
        - Find Out Who's Calling from {$phoneNumber}\n
        - Who Owns {$phoneNumber}?\n
        - What You Need to Know About {$phoneNumber}\n
        Similar Content:\n
        `If you're receiving repeated calls from **{$phoneNumber}**, it is likely that **{$companyName}**, a debt collection agency, is attempting to contact you regarding an alleged outstanding debt.`\n
        \n
        Heading Choices:\n
        - Why Are You Receiving Calls from {$companyName} at {$phoneNumber}?\n
        - Why Is {$companyName} Calling You from {$phoneNumber}?\n
        - Is {$companyName} ({$phoneNumber}) Trying to Reach You?\n
        - Reasons for Calls from {$companyName} at {$phoneNumber}\n
        Similar Content:\n
        `{$companyName} may be reaching out to:\n
        - Collect payment on a debt you owe.\n
        - Verify or confirm your contact information.\n
        - Attempt to resolve a balance with your creditor.\n
        While these calls may be legitimate, it's critical to ensure that the debt in question is valid and belongs to you.`\n
        \n
        Heading Choices:\n
        - Who Is {$companyName}?\n
        - What You Should Know About {$companyName}\n
        - Understanding {$companyName}\n
        - Learn About {$companyName}\n
        Similar Content:\n
        `{$companyName} is a third-party debt collection agency that works on behalf of creditors to recover overdue payments. As a debt collector, they are required to comply with the **Fair Debt Collection Practices Act (FDCPA)** to ensure their practices are ethical and lawful.\n
        Under the FDCPA, they are prohibited from:\n
        - Calling excessively or at odd hours.\n
        - Using abusive, threatening, or deceptive tactics.\n
        - Contacting you without proper verification of the debt.`\n
        \n
        Heading Choices:\n
        - What to Do If You Continue to Receive Calls from {$phoneNumber}?\n
        - Steps to Take If {$phoneNumber} Keeps Calling You\n
        - How to Stop Harassment from {$phoneNumber}\n
        - Dealing with Repeated Calls from {$phoneNumber}\n
        - What Are Your Rights If {$phoneNumber} Won't Stop Calling?\n
        Similar Content:\n
        `If you believe these calls are unwarranted or that you do not owe the debt:\n
        1. **Request Debt Validation**\n
        You have the right to ask {$companyName} to provide written proof of the debt. This ensures the debt is valid and you are legally responsible for it.\n
        2. **Keep Records**\n
        Document the date, time, and content of each call you receive from **{$phoneNumber}**. This can be critical evidence if you believe your rights under the FDCPA are being violated.\n
        3. **Dispute or Negotiate**\n
        If you do not owe the debt, you can dispute it in writing. If you do owe it, discuss potential payment options with {$companyName} to resolve the matter.\n
        4. **Stop Harassing Calls**\n
        If the calls continue or become excessive, you can send a **cease-and-desist letter** to stop further communication.`\n
        \n
        Heading Choices:\n
        - Know Your Rights and Take Action\n
        - Understand Your Rights When Dealing with Debt Collectors\n
        - How to Protect Yourself from Unwanted Calls\n
        - Stand Up for Your Rights Against Harassment\n
        - Learn the Steps to Take Action Against Abusive Calls\n
        Similar Content:\n
        `If you suspect **{$companyName}** has violated your rights, you may be entitled to compensation under the FDCPA. Common violations include:\n
        - Threatening or harassing behavior.\n
        - Contacting third parties about your debt.\n
        - Misrepresenting the amount or nature of the debt.\n
        **You don't have to face debt collectors alone.** Reach out to us for a free consultation to review your case and discuss your legal options.`\n
        \n
        Heading Choices:\n
        - Get Help Now – Stop Calls From {$phoneNumber}\n
        - How to Stop Calls from {$phoneNumber} Today\n
        - End Harassment from {$phoneNumber} – Get Help Now\n
        - Take Action to Stop {$phoneNumber} From Calling You\n
        - Get Support to Stop {$phoneNumber} Calls\n
        Similar Content:\n
        `Take back control and ensure your rights are protected. We can:\n
        - Help you verify or dispute the debt.\n
        - Stop unwanted or harassing calls.\n
        - Secure compensation for any violations of your rights.\n
        **Contact us today for a free consultation—pay nothing unless we win!**`";

        return $prompt;
    }

    /* Generating list of possible number formats */
    public static function generate_phone_formats($number)
    {
        // Remove all non-numeric characters to get the base number
        $base_number = preg_replace('/[^0-9]/', '', $number);
        $area_code = substr($base_number, 0, 3);
        $central_office_code = substr($base_number, 3, 3);
        $line_number = substr($base_number, 6);

        // Generate different formats
        $formats = [
            $base_number,                             // 5014049780
            "1-$area_code-$central_office_code-$line_number",  // 1-501-404-9780
            "$area_code.$central_office_code.$line_number",    // 501.404.9780
            "$area_code $central_office_code $line_number",    // 501 404 9780
            "($area_code) $central_office_code-$line_number",  // (501) 404-9780
        ];

        return $formats;
    }
}
