<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Mode "embed" untuk halaman yang dimuat di dalam iframe (mis. tab Hasil
 * Ujian). Menyembunyikan sidebar, navbar, header halaman, dan footer agar
 * tidak muncul sidebar kedua di dalam iframe.
 *
 * Dipakai lewat query string ?embed=1 (lihat cbt/ujiansekolah/hasil.php).
 */
class Embed_hook {

    public function terapkan() {
        $CI =& get_instance();

        // Jika bukan mode embed, biarkan CI_Output::_display() bawaan berjalan
        // agar HTTP status code, custom header, dan cache tetap utuh.
        if ((string) $CI->input->get('embed') !== '1') {
            $CI->output->_display();
            return;
        }

        $content_type = method_exists($CI->output, 'get_content_type')
            ? (string) $CI->output->get_content_type()
            : 'text/html';

        // Hanya modifikasi output HTML; jangan rusak JSON/CSV/binary jika ?embed=1 terbawa.
        if ($content_type !== '' && stripos($content_type, 'text/html') === false) {
            $CI->output->_display();
            return;
        }

        $html = $CI->output->get_output();
        if ($html === '' || $html === null) {
            $CI->output->_display();
            return;
        }

        // Jangan biarkan browser meng-cache halaman embed (isi berubah).
        $CI->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        $CI->output->set_header('Pragma: no-cache');

        $css = '<style id="embed-style">'
            . '.main-header,.main-sidebar,.main-footer,.content-header,'
            . '.navbar,.breadcrumb{display:none!important}'
            . '.wrapper{display:block!important}'
            . '.content-wrapper{margin-left:0!important;padding-top:0!important;min-height:auto!important;background:#fff!important}'
            . 'body{background:#fff!important}'
            . '.content{padding:0!important}'
            . '.content > .container-fluid{padding:12px!important}'
            . '</style>';

        if (stripos($html, '</head>') !== false) {
            $html = preg_replace('/<\/head>/i', $css . '</head>', $html, 1);
        } else {
            $html = $css . $html;
        }

        $CI->output->set_output($html);
        $CI->output->_display();
    }
}
