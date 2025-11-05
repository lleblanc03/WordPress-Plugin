<?php
/**
 * Plugin Name: EditionCrafter Viewer
 * Description: Embed EditionCrafter viewers into WordPress using a shortcode or Gutenberg block.
 * Author: Lindsey LeBlanc
 * Version: 1.0
 *
 * Notes for collaborators:
 * - This plugin allows users to embed EditionCrafter IIIF viewers into posts or pages.
 * - It works both as a WordPress shortcode ([editioncrafter]) and as a Gutenberg block.
 * - The EditionCrafter UMD library is loaded from a CDN (unpkg.com).
 * - Ensure you have an active IIIF manifest URL to display your edition.
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Prevent direct access for security
//Notes to Add: Currently Only supports Transcriptions

/**
 * Shortcode Renderer
 * ------------------
 * Handles rendering of the [editioncrafter] shortcode.
 * Example usage in a post:
 *   [editioncrafter title="BnF Ms. Fr. 640" manifest="https://example.com/iiif/manifest.json"]
 *
 * Parameters:
 * - title: Display name for the viewer
 * - manifest: URL to the IIIF manifest (required for EditionCrafter)
 *
 * This function outputs the necessary HTML container and JavaScript
 * to initialize the EditionCrafter viewer dynamically on page load.
 */
function ec_shortcode( $atts ) {
    $atts = shortcode_atts(
        array(
            'title'    => 'Untitled Document',
            'manifest' => 'https://editioncrafter.org/taos-baptisms-example/iiif/manifest.json'
        ),
        $atts,
        'editioncrafter'
    );

    // Generate a unique ID for each viewer instance on a page
    $viewer_id = 'ec-viewer-' . uniqid();

    // Start output buffering to return the full HTML/JS as a string
    ob_start(); ?>
    
    <!-- Viewer container -->
    <div id="<?php echo esc_attr( $viewer_id ); ?>" style="width:100%; height:900px; border:1px solid #ccc;"></div>

    <!-- Load the EditionCrafter UMD library from CDN -->
    <script src="https://www.unpkg.com/@cu-mkp/editioncrafter-umd"></script>

    <script>
      // Initialize the viewer once the DOM is fully loaded
      document.addEventListener("DOMContentLoaded", function() {
        EditionCrafter.viewer({
          id: '<?php echo esc_js( $viewer_id ); ?>',                   // The container ID
          documentName: '<?php echo esc_js( $atts['title'] ); ?>',     // Title for the viewer
          iiifManifest: '<?php echo esc_url( $atts['manifest'] ); ?>', // IIIF manifest URL
          transcriptionTypes: {                                        // Define the available views
            transcription: 'Transcription',
            translation: 'Translation'
          },
          viewMode: "parallel", // Other possible values: "single", "split", etc.
          viewOptions: {
            left: "facsimile",    // Left panel shows the scanned page
            center: "transcription", // Center panel shows text
            right: "translation"  // Right panel shows translation
          }
        });
      });
    </script>
    <?php
    // Return the entire block as HTML for WordPress to render
    return ob_get_clean();
}
add_shortcode('editioncrafter', 'ec_shortcode');

/**
 * Gutenberg Block Registration
 * ----------------------------
 * Registers a custom block in the WordPress editor for inserting
 * the EditionCrafter viewer visually (instead of writing a shortcode).
 *
 * Notes for team:
 * - The block.js file defines the block’s UI (editable fields for title and manifest).
 * - This registration connects that editor script to this PHP render function.
 * - The PHP render callback ensures server-side rendering (better for caching and consistency).
 */
function ec_register_block() {
    wp_register_script(
        'ec-block-editor',
        plugins_url( 'block.js', __FILE__ ),
        array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components' ),
        filemtime( plugin_dir_path( __FILE__ ) . 'block.js' )
    );

    register_block_type( 'editioncrafter/viewer', array(
        'editor_script'   => 'ec-block-editor', // Load block.js for the editor
        'render_callback' => 'ec_shortcode',    // Use the shortcode renderer for output
        'attributes'      => array(
            'title'    => array( 'type' => 'string', 'default' => 'Untitled Document' ),
            'manifest' => array( 'type' => 'string', 'default' => '' ),
        ),
    ) );
}
add_action( 'init', 'ec_register_block' );

/**
 * General Notes for Developers:
 * -----------------------------
 * - Need to Add Notes
 */
