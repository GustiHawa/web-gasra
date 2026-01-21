<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * PDF Generator Library
 * Requires: Dompdf or TCPDF library
 */
class Pdf_generator {
    
    protected $CI;
    
    public function __construct() {
        $this->CI =& get_instance();
        
        // Load Composer autoload if using Dompdf
        if (file_exists(FCPATH . 'vendor/autoload.php')) {
            require_once FCPATH . 'vendor/autoload.php';
        }
    }
    
    /**
     * Generate PDF from HTML
     * 
     * @param string $html HTML content
     * @param string $filename Output filename
     * @param string $paper Paper size (A4, Letter, etc)
     * @param string $orientation portrait or landscape
     * @param string $output I=inline, D=download, F=file, S=string
     */
    public function generate($html, $filename = 'document', $paper = 'A4', $orientation = 'portrait', $output = 'D') {
        
        // Check if Dompdf is available
        if (class_exists('\Dompdf\Dompdf')) {
            $this->generate_with_dompdf($html, $filename, $paper, $orientation, $output);
        } 
        // Fallback to basic HTML output
        else {
            $this->generate_basic($html, $filename);
        }
    }
    
    /**
     * Generate with Dompdf
     */
    private function generate_with_dompdf($html, $filename, $paper, $orientation, $output) {
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper($paper, $orientation);
        $dompdf->render();
        
        if ($output == 'D') {
            $dompdf->stream($filename . '.pdf', array('Attachment' => 1));
        } else if ($output == 'I') {
            $dompdf->stream($filename . '.pdf', array('Attachment' => 0));
        } else if ($output == 'F') {
            $output_file = FCPATH . 'uploads/' . $filename . '.pdf';
            file_put_contents($output_file, $dompdf->output());
            return $output_file;
        } else if ($output == 'S') {
            return $dompdf->output();
        }
    }
    
    /**
     * Generate basic HTML to PDF (browser print)
     */
    private function generate_basic($html, $filename) {
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '.pdf"');
        header('Cache-Control: private, max-age=0, must-revalidate');
        header('Pragma: public');
        
        echo $html;
        exit;
    }
}
