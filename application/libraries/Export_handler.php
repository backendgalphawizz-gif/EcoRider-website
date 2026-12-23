<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Export Handler Library
 * Handles CSV, Excel, and PDF exports with streaming for large datasets
 * Prevents timeout and memory issues
 */
class Export_handler
{
    private $ci;
    private $chunk_size = 1000;  // Process 1000 records at a time
    private $buffer_size = 8192;  // 8KB buffer for streaming

    public function __construct()
    {
        $this->ci = &get_instance();
    }

    /**
     * Stream CSV export with pagination
     * @param string $query SQL query to execute
     * @param string $filename Output filename
     * @param array $headers Column headers
     * @param int $chunk_size Records per chunk (optional)
     */
    public function stream_csv($query, $filename, $headers = array(), $chunk_size = 1000)
    {
        $this->chunk_size = $chunk_size;
        
        // Set headers for CSV download
        header("Pragma: public");
        header("Expires: 0");
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
        header("Content-Type: text/csv; charset=utf-8");
        header("Content-Disposition: attachment; filename=" . $filename . "_" . date('Y-m-d_His') . ".csv");
        header("Content-Transfer-Encoding: binary");

        // Disable output buffering for streaming
        if (function_exists('apache_setenv')) {
            apache_setenv('no-gzip', 1);
        }
        @ini_set('zlib.output_compression', 0);
        @ini_set('implicit_flush', 1);
        @ob_end_flush();

        $output = fopen("php://output", 'w');
        
        // Write BOM for UTF-8
        fwrite($output, "\xEF\xBB\xBF");

        // Write headers
        if (!empty($headers)) {
            fputcsv($output, $headers);
        }

        // Increase execution time for large exports
        @set_time_limit(300);

        // Stream data in chunks
        $offset = 0;
        while (true) {
            // Add LIMIT to query
            $limited_query = $query . " LIMIT " . $this->chunk_size . " OFFSET " . $offset;
            $result = $this->ci->db->query($limited_query);
            
            if (!$result || $result->num_rows() == 0) {
                break;
            }

            // Process each row
            foreach ($result->result_array() as $row) {
                fputcsv($output, $row);
                
                // Flush buffer periodically to keep memory low
                if (ftell($output) > $this->buffer_size) {
                    fflush($output);
                }
            }

            $offset += $this->chunk_size;
            
            // Free result to save memory
            unset($result);
            
            // Free memory
            log_message('debug', 'Export: Processed ' . $offset . ' records');
        }

        fclose($output);
        exit;
    }

    /**
     * Stream Excel export with pagination
     * @param string $query SQL query to execute
     * @param string $filename Output filename
     * @param array $headers Column headers
     * @param int $chunk_size Records per chunk
     */
    public function stream_excel($query, $filename, $headers = array(), $chunk_size = 1000)
    {
        $this->chunk_size = $chunk_size;
        $this->ci->load->library('phpexcel');

        // Create new PHPExcel object
        $excel = new PHPExcel();
        $sheet = $excel->getActiveSheet();

        // Write headers
        if (!empty($headers)) {
            $col = 0;
            foreach ($headers as $header) {
                $sheet->setCellValueByColumnAndRow($col, 1, $header);
                $col++;
            }
        }

        // Increase execution time
        @set_time_limit(300);

        // Stream data in chunks
        $offset = 0;
        $row = 2;
        $max_rows_per_sheet = 1000000;  // Excel limit

        while (true) {
            // If we exceed max rows, create a new sheet
            if ($row > $max_rows_per_sheet) {
                $sheet = $excel->createSheet();
                $row = 2;
            }

            // Add LIMIT to query
            $limited_query = $query . " LIMIT " . $this->chunk_size . " OFFSET " . $offset;
            $result = $this->ci->db->query($limited_query);
            
            if (!$result || $result->num_rows() == 0) {
                break;
            }

            // Process each row
            foreach ($result->result_array() as $data_row) {
                $col = 0;
                foreach ($data_row as $value) {
                    $sheet->setCellValueByColumnAndRow($col, $row, $value);
                    $col++;
                }
                $row++;
            }

            $offset += $this->chunk_size;
            unset($result);
            log_message('debug', 'Export: Processed ' . $offset . ' Excel records');
        }

        // Auto-size columns
        foreach ($sheet->getColumnIterator() as $column) {
            $sheet->getColumnDimension($column->getColumnIndex())->setAutoSize(true);
        }

        // Set headers and output
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '_' . date('Y-m-d_His') . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
        $writer->save('php://output');
        exit;
    }

    /**
     * Stream PDF with pagination for large reports
     * @param string $view_name View file name
     * @param array $data Data to pass to view
     * @param string $filename Output filename
     * @param int $rows_per_page Records per page
     */
    public function stream_pdf_paginated($view_name, $data, $filename, $rows_per_page = 50)
    {
        // For large reports, we need to split into pages
        $this->ci->load->library('pdf');

        // Load view and render to PDF
        $html = $this->ci->load->view($view_name, $data, true);

        // Increase execution time for PDF generation
        @set_time_limit(300);

        // Set memory limit for PDF processing
        @ini_set('memory_limit', '256M');

        $this->ci->pdf->loadHtml($html);
        $this->ci->pdf->render();
        $this->ci->pdf->stream($filename . "_" . date('Y-m-d_His') . ".pdf", array("Attachment" => 1));
    }

    /**
     * Generate CSV from array data (for smaller datasets)
     * @param array $data Array of data rows
     * @param array $headers Column headers
     * @param string $filename Output filename
     */
    public function download_csv_array($data, $headers = array(), $filename = 'export')
    {
        // Set headers
        header("Pragma: public");
        header("Expires: 0");
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
        header("Content-Type: text/csv; charset=utf-8");
        header("Content-Disposition: attachment; filename=" . $filename . "_" . date('Y-m-d_His') . ".csv");
        header("Content-Transfer-Encoding: binary");

        $output = fopen("php://output", 'w');
        
        // Write BOM for UTF-8
        fwrite($output, "\xEF\xBB\xBF");

        // Write headers
        if (!empty($headers)) {
            fputcsv($output, $headers);
        }

        // Write data
        foreach ($data as $row) {
            fputcsv($output, is_array($row) ? $row : (array)$row);
        }

        fclose($output);
        exit;
    }

    /**
     * Get data with pagination support for UI display
     * @param string $table Table name
     * @param int $page Page number
     * @param int $limit Records per page
     * @param array $where Where conditions
     * @return array Data with pagination info
     */
    public function get_paginated_data($table, $page = 1, $limit = 100, $where = array())
    {
        $offset = ($page - 1) * $limit;

        // Get total count
        $this->ci->db->from($table);
        if (!empty($where)) {
            $this->ci->db->where($where);
        }
        $total = $this->ci->db->count_all_results();

        // Get data
        $this->ci->db->from($table);
        if (!empty($where)) {
            $this->ci->db->where($where);
        }
        $this->ci->db->limit($limit, $offset);
        $data = $this->ci->db->get()->result_array();

        return array(
            'data' => $data,
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'pages' => ceil($total / $limit)
        );
    }

    /**
     * Set chunk size
     * @param int $size
     */
    public function set_chunk_size($size)
    {
        $this->chunk_size = $size;
    }

    /**
     * Set buffer size
     * @param int $size
     */
    public function set_buffer_size($size)
    {
        $this->buffer_size = $size;
    }
}

/* End of file Export_handler.php */
/* Location: ./application/libraries/Export_handler.php */
