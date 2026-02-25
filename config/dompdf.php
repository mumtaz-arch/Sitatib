<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    |
    | Set some default values. It is possible to add all defines that can be set
    | in dompdf_config.inc.php. You can also override the entire config file.
    |
    */
    'show_warnings' => false,   // Throw an Exception on warnings from dompdf

    'public_path' => is_dir(public_path()) ? public_path() : base_path('public'),  // Resilient public path

    /*
    |--------------------------------------------------------------------------
    | Render Options
    |--------------------------------------------------------------------------
    */
    'options' => [
        /**
         * The location of the DOMPDF font directory
         *
         * The location of the directory where DOMPDF will store fonts and font metrics
         * Note: This directory must exist and be writable by the webserver process.
         * *Please note the trailing slash.*
         *
         * Notes regarding fonts:
         * Additional .afm font metrics can be added by executing load_font.php from command line.
         *
         * Only the original "core" fonts shipped with DOMPDF have metrics included.
         * To use additional fonts, you must install the font metrics
         * by loading the font file into the DOMPDF font directory.
         *
         * *Please note that DOMPDF doesn't support all fonts
         * and could throw errors with some.*
         */
        'font_dir' => storage_path('fonts'),

        /**
         * The location of the DOMPDF font cache directory
         */
        'font_cache' => storage_path('fonts'),

        /**
         * The location of a temporary directory.
         *
         * The directory specified must be writable by the webserver process.
         * The temporary directory is required to download remote images and when
         * using the PDFLib back end.
         */
        'temp_dir' => sys_get_temp_dir(),

        /**
         * ==== IMPORTANT ====
         *
         * dompdf's "chroot": Prevents dompdf from accessing system files or other
         * files on the webserver.  All local files opened by dompdf must be in a
         * subdirectory of this directory.  DO NOT set it to '/' since this could
         * allow an attacker to use dompdf to read any files on the server.  This
         * should be an absolute path.
         * This is only checked on command line call by dompdf.php, but not by
         * direct class use like:
         * $dompdf = new DOMPDF();  $dompdf->load_html($htmldata); $dompdf->render(); $pdfdata = $dompdf->output();
         */
        'chroot' => base_path(),

        /**
         * Whether to use Unicode fonts or not.
         *
         * When set to true dompdf can support various character encodings,
         * including Chinese, Japanese, Korean, etc.  However, this can cause
         * some trouble with font metrics, so by default it is set to false.
         *
         * If you are not going to use any Unicode-based fonts, it's not
         * recommended that you set this to true.  If you are going to use
         * Unicode fonts, set this to true.
         */
        'enable_font_subsetting' => false,

        /**
         * The PDF rendering backend to use
         *
         * Valid settings are 'PDFLib', 'CPDF' (the bundled R&OS PDF class), 'GD' and
         * 'auto'. 'async' is just the 'CPDF' backend running in an asynchronous process.
         * To use 'async', PDFLib must not be installed and 'enable_php' must be set to true.
         * 'auto' will look for PDFLib and use it if found, or if not it will fall back on CPDF.
         * 'GD' is only to be used for image creation and requires the 'enable_php' config
         * option to also be set to true.
         *
         * Both PDFLib & CPDF rendering backends provide sufficient rendering capabilities
         * for dompdf, however additional features (e.g. object, ## link callback support) are
         * only supported by the CPDF backend.
         */
        'pdf_backend' => 'CPDF',

        /**
         * html target media view which should be rendered into pdf.
         * List of types and parsing rules for future properties:
         * https://www.w3.org/TR/css3-mediaqueries/#media1
         */
        'default_media_type' => 'screen',

        /**
         * The default paper size.
         *
         * North America standard is "letter"; other regions generally use "a4"
         *
         * @see CPDF_Adapter::PAPER_SIZES for valid sizes ('letter', 'legal', 'A4', etc.)
         */
        'default_paper_size' => 'a4',

        /**
         * The default paper orientation.
         *
         * The orientation of the page (PDF). Valid values are 'portrait' and 'landscape'.
         */
        'default_paper_orientation' => 'portrait',

        /**
         * The default font family
         *
         * Used if no suitable fonts can be found. This must exist in the font folder.
         */
        'default_font' => 'serif',

        /**
         * Image DPI setting
         *
         * This setting determines the default DPI setting for images and fonts. The
         * DPI may be overridden for inline images by explicitly setting the
         * image's width & height style attributes (i.e. if the image's native
         * width is 600 pixels and you specify the image's width as 72 points,
         * the image will have a DPI of 600 in the rendered PDF.  The DPI of
         * background images can not be overridden and is controlled entirely
         * via this parameter.
         *
         * For the purposes of DOMPDF, pixels per inch (PPI) = dots per inch (DPI).
         * If a size in html is given as px (or without unit as img height/width),
         * this will be converted to pt at this DPI, so this


         * influences the relative size of images and text from html.
         *
         * In pdf, 1 pt = 1/72 inch, while in html, 1px = 1/96 inch.
         * Thus, in order for the text to be rendered at the same size as
         * it appears in a browser, the dpi must be set to 96
         */
        'dpi' => 96,

        /**
         * Enable inline PHP
         *
         * If this setting is set to true then DOMPDF will automatically evaluate
         * inline PHP contained within <script type="text/php"> ... </script> tags.
         *
         * Enabling this for documents you do not trust (e.g. arbitrary remote html
         * pages) is a security risk.  Set this option to false if you wish to process
         * untrusted documents.
         *
         * This setting may increase the risk of system exploit.  Do not
         * change this settings without understanding the consequences.
         * Additional documentation is available on the dompdf wiki at:
         * https://github.com/dompdf/dompdf/wiki
         */
        'enable_php' => false,

        /**
         * Enable inline Javascript
         *
         * If this setting is set to true then DOMPDF will automatically insert
         * JavaScript code contained within <script type="text/javascript"> ... </script>
         * tags as written into the PDF.  Note: This feature is not yet fully implemented
         * or working properly.
         *
         * Enabling this for documents you do not trust
         * (e.g. arbitrary remote html pages) is a security risk.
         * Set this option to false (the default) if you wish to process untrusted documents.
         *
         * This setting may increase the risk of system exploit.  Do not
         * change this settings without understanding the consequences.
         * Additional documentation is available on the dompdf wiki at:
         * https://github.com/dompdf/dompdf/wiki
         */
        'enable_javascript' => true,

        /**
         * Enable remote file access
         *
         * If this setting is set to true, DOMPDF will access remote sites for
         * images and CSS files as required.
         *
         * ==== IMPORTANT ====
         * This can be a security risk, in particular in combination with enable_php and
         * make sure that only documents you trust get processed by dompdf and/or
         * limit the location of those documents to a local web directory.
         * Additionally, you can also change the protocols to only allow certain protocols.
         * Finally if you're worried about attacks via the allowed protocols,
         * consider not using the autoloader (not recommended,
         * see php_include.inc.php for more details).
         *
         * This setting may increase the risk of system exploit.  Do not
         * change this settings without understanding the consequences.
         * Additional documentation is available on the dompdf wiki at:
         * https://github.com/dompdf/dompdf/wiki
         */
        'enable_remote' => true,

        /**
         * Allowed protocols for remote access.
         *
         * This whitelist defines the protocols that are allowed for remote access.
         * If the protocol of the URL is not listed in the array,
         * the URL will not be accessed.
         */
        'allowed_protocols' => [
            'file://' => ['rules' => []],
            'http://' => ['rules' => []],
            'https://' => ['rules' => []],
        ],

        /**
         * Log output file
         *
         * A log file to output various messages from dompdf.
         */
        'log_output_file' => null,

        /**
         * Whether to enable font subsetting or not.
         */
        'enable_font_subsetting' => false,

        /**
         * The PDF rendering backend to use
         *
         * Valid settings are 'PDFLib', 'CPDF' (the bundled R&OS PDF class), 'GD' and
         * 'auto'.  'async' is just the 'CPDF' backend running in an asynchronous process.
         * 'GD' is only to be used for rendering images.
         * 'auto' will look for PDFLib and use it if found, or if not it will fall back
         * on CPDF.
         */
        'pdf_backend' => 'CPDF',

        /**
         * PDFlib license key
         *
         * If you are using a licensed, commercial version of PDFlib, specify your
         * license key here.  If you are using PDFlib-Lite or are evaluating
         * the commercial version of PDFlib, comment out this setting.
         *
         * @link http://www.pdflib.com
         *
         * If pdflib present in web server and auto or PDFLib is selected,
         * a valid license key is required.
         */
        'pdflib_license' => '',

        /**
         * Whether to use the more compatible htmlPhp function
         * for generated pdfs instead of html5_parser
         */
        'use_html5_parser' => true,

        /**
         * Whether to fontHeightRatio to scale font-size.
         */
        'fontHeightRatio' => 1.1,

        /**
         * Whether to enable CSS float
         *
         * If this setting is set to true, DOMPDF will allow the CSS float
         * property, which can help format content within the PDF.
         */
        'enable_css_float' => false,

        /**
         * Whether the default view should be a "Fit Width" zoom
         *
         * If this setting is set to true, DOMPDF will zoom in so that the
         * horizontal width of the PDF page fits the viewer width.
         */
        'default_view' => 'FitH',

        /**
         * A username to be used with the HTTP Authentication feature.
         */
        'http_username' => null,

        /**
         * A password to be used with the HTTP Authentication feature.
         */
        'http_password' => null,

        /**
         * A secret used to validate requests in debug mode
         */
        'admin_secret' => null,
    ],

];
