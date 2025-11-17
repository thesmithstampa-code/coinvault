<?php
/**
 * Plugin Name: CoinVault Uploader
 * Description: Upload coin images (obverse + reverse) and send them to the CoinVault backend.
 * Version: 0.1
 * Author: Fiona + ChatGPT
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'COINVAULT_API_BASE', 'https://vault.coincardshow.com' );

function coinvault_uploader_enqueue_assets() {
    wp_enqueue_style('coinvault-uploader-css', plugin_dir_url(__FILE__).'assets/coinvault-uploader.css',[], '0.1');
    wp_enqueue_script('coinvault-uploader-js', plugin_dir_url(__FILE__).'assets/coinvault-uploader.js',['jquery'],'0.1',true);

    wp_localize_script('coinvault-uploader-js','CoinVaultUploader',[
        'apiBase'=>COINVAULT_API_BASE,
        'nonce'=>wp_create_nonce('coinvault_upload_nonce'),
        'reviewUrl'=>site_url('/review/')
    ]);
}
add_action('wp_enqueue_scripts','coinvault_uploader_enqueue_assets');

function coinvault_upload_shortcode() {
    if (!is_user_logged_in()) return '<p>You must be logged in to upload coins.</p>';

    ob_start(); ?>
<div id="coinvault-upload-wrapper">
<h2>Upload a Coin to Your Catalog</h2>
<form id="coinvault-upload-form" enctype="multipart/form-data">
<?php wp_nonce_field('coinvault_upload_action','coinvault_upload_field'); ?>
<div class="cv-field"><label>Obverse <span class="cv-required">*</span></label><input type="file" id="cv-obverse" name="obverse" accept="image/*" required /></div>
<div class="cv-field"><label>Reverse <span class="cv-required">*</span></label><input type="file" id="cv-reverse" name="reverse" accept="image/*" required /></div>
<hr/>
<div class="cv-field"><label>Title</label><input type="text" id="cv-title" name="title" /></div>
<div class="cv-field"><label>Country</label><input type="text" id="cv-country" name="country" /></div>
<div class="cv-field"><label>Year</label><input type="text" id="cv-year" name="year" /></div>
<div class="cv-field"><label>Denomination</label><input type="text" id="cv-denomination" name="denomination" /></div>
<hr/>
<div class="cv-field cv-ai-toggle"><label><input type="checkbox" id="cv-ai-eval" disabled /> AI Evaluation (99¢)</label></div>
<button type="submit" id="cv-submit-btn">Upload Coin</button>
<div id="cv-status"></div>
</form>
</div>
<?php return ob_get_clean();
}
add_shortcode('coinvault_upload','coinvault_upload_shortcode');
