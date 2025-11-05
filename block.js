/**
 * EditionCrafter Gutenberg Block
 * ------------------------------
 * This JavaScript file registers a Gutenberg (block editor) block for embedding
 * EditionCrafter viewers directly into WordPress posts or pages.
 *
 * Notes:
 * - This block provides a visual editor interface for users to enter a document title
 *   and IIIF manifest URL (instead of typing a shortcode).
 * - The actual rendering of the viewer is handled in PHP (via render_callback in plugin.php).
 * - This file only controls the **editor-side** experience (fields + labels).
 * - The block uses the WordPress Block Editor (Gutenberg) JavaScript API.
 */

(function (blocks, element, components) {
  // Import necessary WordPress block editor modules
  const { registerBlockType } = blocks;     // For registering a new custom block
  const { TextControl } = components;       // A text input component (renders labeled input fields)
  const el = element.createElement;         // Shortcut for creating React elements (used instead of JSX)

  /**
   * Register the EditionCrafter block
   * ---------------------------------
   * The block is identified by a unique name ('editioncrafter/viewer'),
   * which matches the one declared in the PHP plugin file.
   *
   * Category: Determines where it appears in the block selector (here, "Widgets").
   * Icon: Uses WordPress’s built-in 'book' icon.
   */
  registerBlockType('editioncrafter/viewer', {
    title: 'EditionCrafter Viewer',  // Display name in the block library
    icon: 'book',                    // Icon shown next to block title
    category: 'widgets',             // Block grouping (you can change to 'embed' if preferred)

    // Attributes define the editable data stored with this block
    attributes: {
      title: { type: 'string', default: 'Untitled Document' }, // Viewer title
      manifest: { type: 'string', default: '' }                 // IIIF manifest URL
    },

    /**
     * Editor-side UI (Edit function)
     * ------------------------------
     * Defines what the user sees inside the WordPress block editor when editing this block.
     * Uses two text input fields for entering:
     *   - Document title
     *   - IIIF manifest URL
     * The data is stored in the block’s attributes and passed to PHP on save.
     */
    edit: (props) => {
      return el("div", { className: "ec-block-editor" },

        // Text field for the EditionCrafter document title
        el(TextControl, {
          label: "Document Title",                 // Field label
          value: props.attributes.title,           // Current value
          onChange: (val) => props.setAttributes({ title: val }) // Save new value
        }),

        // Text field for the IIIF manifest URL
        el(TextControl, {
          label: "IIIF Manifest URL",              // Field label
          value: props.attributes.manifest,        // Current value
          onChange: (val) => props.setAttributes({ manifest: val }) // Save new value
        }),

        // Help text shown below the inputs
        el("p", {}, "The viewer will render on the front end.")
      );
    },

    /**
     * Save function
     * -------------
     * The block content is rendered server-side by PHP (see ec_shortcode in plugin.php),
     * so we return `null` here to indicate no static HTML is saved in the post content.
     *
     * This ensures updates to the PHP render function automatically apply to existing blocks.
     */
    save: () => null
  });

})(window.wp.blocks, window.wp.element, window.wp.components);
