<?php
/**
 * PDF Paginate Library
 * Server-side PDF generation with chunking for large datasets
 * Uses CodeIgniter's native 'pdf' library for HTML-to-PDF conversion
 * 
 * @package     EcoRider
 * @category    Library
 * @author      Admin Team
 * @version     1.0
 */

defined('BASEPATH') OR exit('No direct script access allowed');

class Pdf_paginate {
    
    private $ci;
    
    public function __construct()
    {
        $this->ci =& get_instance();
    }
    
    /**
     * Generate PDF with chunked data processing using native pdf library
     * Processes data in chunks to generate paginated tables
     * 
     * @param string $sql - SQL query to fetch data
     * @param array $columns - Column headers for the report
     * @param array $settings - PDF settings (title, filename, orientation, etc.)
     * @param string $report_title - Title to display in PDF header
     */
    public function generate_pdf_chunked($sql, $columns = array(), $settings = array(), $report_title = '')
    {
        // Set default settings
        $default_settings = array(
            'title' => 'Report',
            'filename' => 'report_' . date('Y-m-d_H-i-s') . '.pdf',
            'page_size' => 'A4',
            'orientation' => 'portrait',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 15,
            'margin_bottom' => 15,
            'font_size' => 9,
            'header_font_size' => 11,
            'chunk_size' => 50,
            'enable_page_numbers' => true
        );
        
        $settings = array_merge($default_settings, $settings);
        
        // Increase execution time and memory for PDF processing
        @set_time_limit(300);
        @ini_set('memory_limit', '512M');
        
        // Build HTML content with chunked data
        $html = $this->build_chunked_html(
            $sql,
            $columns,
            $settings,
            $report_title
        );
        
        // Load PDF library
        $this->ci->load->library('pdf');
        
        // Generate PDF
        try {
            $this->ci->pdf->loadHtml($html);
            $this->ci->pdf->render();
            $this->ci->pdf->stream($settings['filename'], array('Attachment' => 1));
            exit;
        } catch (Exception $e) {
            log_message('error', 'PDF Generation Error: ' . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Build HTML content with chunked data processing
     * 
     * @param string $sql - SQL query
     * @param array $columns - Column headers
     * @param array $settings - PDF settings
     * @param string $report_title - Report title
     * @return string HTML content
     */
    private function build_chunked_html($sql, $columns, $settings, $report_title)
    {
        $html = '<!DOCTYPE html>';
        $html .= '<html>';
        $html .= '<head>';
        $html .= '<meta charset="UTF-8">';
        $html .= '<title>' . htmlspecialchars($settings['title']) . '</title>';
        $html .= $this->get_styles($settings);
        $html .= '</head>';
        $html .= '<body>';
        
        // Add title
        if (!empty($report_title)) {
            $html .= '<div class="report-header">';
            $html .= '<h2>' . htmlspecialchars($report_title) . '</h2>';
            $html .= '<p class="generated-date">Generated on: ' . date('Y-m-d H:i:s') . '</p>';
            $html .= '</div>';
        }
        
        // Process data in chunks
        $offset = 0;
        $chunk_size = $settings['chunk_size'];
        $page_num = 1;
        $total_rows = 0;
        $first_page = true;
        
        while (true) {
            // Fetch chunk of data
            $chunk_sql = $sql . " LIMIT " . $chunk_size . " OFFSET " . $offset;
            $result = $this->ci->db->query($chunk_sql);
            
            if ($result->num_rows() == 0) {
                break; // No more data
            }
            
            // Add page break between pages (except first)
            if (!$first_page) {
                $html .= '<div style="page-break-after: always;"></div>';
                $html .= '<div class="report-header">';
                $html .= '<h3>' . htmlspecialchars($report_title) . ' (continued)</h3>';
                $html .= '</div>';
            }
            
            // Create table for this page
            $html .= '<table class="data-table">';
            $html .= $this->create_table_header($columns);
            $html .= '<tbody>';
            
            // Add rows from this chunk
            foreach ($result->result_array() as $row) {
                $html .= '<tr>';
                $col_index = 0;
                foreach ($columns as $column) {
                    $value = $this->get_row_value($row, $column, $col_index);
                    $html .= '<td>' . htmlspecialchars($value) . '</td>';
                    $col_index++;
                }
                $html .= '</tr>';
                $total_rows++;
            }
            
            $html .= '</tbody>';
            $html .= '</table>';
            
            // Add page number at bottom
            if ($settings['enable_page_numbers']) {
                $html .= '<div class="page-number">Page ' . $page_num . '</div>';
            }
            
            // Move to next chunk
            $offset += $chunk_size;
            $page_num++;
            $first_page = false;
            
            // Free memory
            $result->free_result();
            unset($result);
            
            // Force garbage collection every 500 rows
            if ($total_rows % 500 == 0) {
                if (function_exists('gc_collect_cycles')) {
                    gc_collect_cycles();
                }
            }
        }
        
        $html .= '</body>';
        $html .= '</html>';
        
        return $html;
    }
    
    /**
     * Create table header HTML
     * 
     * @param array $columns - Column headers
     * @return string HTML table header
     */
    private function create_table_header($columns)
    {
        $html = '<thead><tr>';
        foreach ($columns as $column) {
            $html .= '<th>' . htmlspecialchars($column) . '</th>';
        }
        $html .= '</tr></thead>';
        return $html;
    }
    
    /**
     * Get the value from a row for a specific column
     * 
     * @param array $row - Data row
     * @param string $column - Column header name
     * @param int $col_index - Column index (fallback)
     * @return string - Cell value
     */
    private function get_row_value($row, $column, $col_index)
    {
        // Create mapping of common column names to data keys
        $column_map = array(
            'Trip ID' => 'trip_id',
            'booking_id' => 'booking_id',
            'Base Fare' => 'base_fare',
            'GST' => 'gst_amount',
            'Night Charge' => 'night_charge',
            'Total Amount' => 'total_amount',
            'Admin Commission' => 'admin_commission',
            'Status' => 'status',
            'Date' => 'date',
            'ID' => 'id',
            'User Name' => 'user_name',
            'Phone' => 'phone',
            'Email' => 'email',
            'Booking ID' => 'booking_id',
            'Amount' => 'amount',
            'Type' => 'transaction_type',
            'Transaction ID' => 'transaction_id'
        );
        
        // Try direct mapping first
        if (isset($column_map[$column])) {
            $key = $column_map[$column];
            if (isset($row[$key])) {
                return substr((string)$row[$key], 0, 100); // Limit to 100 chars
            }
        }
        
        // Try lowercase column name
        $lower_column = strtolower($column);
        foreach ($row as $key => $value) {
            if (strtolower($key) === $lower_column) {
                return substr((string)$value, 0, 100);
            }
        }
        
        // Try without spaces
        $no_space_column = str_replace(' ', '_', $lower_column);
        if (isset($row[$no_space_column])) {
            return substr((string)$row[$no_space_column], 0, 100);
        }
        
        // Return empty if not found
        return '-';
    }
    
    /**
     * Get CSS styles for PDF
     * 
     * @param array $settings - PDF settings
     * @return string CSS styles
     */
    private function get_styles($settings)
    {
        $font_size = $settings['font_size'];
        $header_font = $settings['header_font_size'];
        
        $styles = '<style>';
        $styles .= 'body { font-family: Arial, sans-serif; margin: 10mm; color: #333; font-size: ' . $font_size . 'pt; }';
        $styles .= '.report-header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }';
        $styles .= '.report-header h2 { margin: 0; font-size: ' . $header_font . 'pt; color: #1a1a1a; }';
        $styles .= '.report-header h3 { margin: 0; font-size: ' . ($header_font - 1) . 'pt; color: #333; }';
        $styles .= '.report-header .generated-date { margin: 5px 0 0 0; color: #666; font-size: ' . ($font_size - 1) . 'pt; }';
        $styles .= '.data-table { width: 100%; border-collapse: collapse; margin: 10px 0; font-size: ' . $font_size . 'pt; }';
        $styles .= '.data-table thead { background-color: #f5f5f5; }';
        $styles .= '.data-table th { padding: 8px; text-align: left; border: 1px solid #ddd; font-weight: bold; color: #333; }';
        $styles .= '.data-table td { padding: 6px; border: 1px solid #ddd; }';
        $styles .= '.data-table tbody tr:nth-child(odd) { background-color: #fafafa; }';
        $styles .= '.page-number { text-align: right; font-size: ' . ($font_size - 2) . 'pt; color: #999; margin-top: 20px; border-top: 1px solid #ddd; padding-top: 10px; }';
        $styles .= '@media print { body { margin: 0; } }';
        $styles .= '</style>';
        
        return $styles;
    }
}

/* End of file Pdf_paginate.php */
/* Location: ./application/libraries/Pdf_paginate.php */

/* End of file Pdf_paginate.php */
/* Location: ./application/libraries/Pdf_paginate.php */
