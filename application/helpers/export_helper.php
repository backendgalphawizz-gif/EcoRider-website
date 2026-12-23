<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Export Helper
 * Provides convenient functions for exporting data
 */

/**
 * Download data as CSV file
 * @param array $data Array of data rows
 * @param array $headers Column headers
 * @param string $filename Output filename (without extension)
 */
if (!function_exists('export_csv')) {
    function export_csv($data, $headers = array(), $filename = 'export')
    {
        $ci = &get_instance();
        $ci->load->library('export_handler');
        $ci->export_handler->download_csv_array($data, $headers, $filename);
    }
}

/**
 * Stream CSV from database query
 * @param string $query SQL query
 * @param array $headers Column headers  
 * @param string $filename Output filename (without extension)
 * @param int $chunk_size Records per batch
 */
if (!function_exists('export_csv_query')) {
    function export_csv_query($query, $headers = array(), $filename = 'export', $chunk_size = 1000)
    {
        $ci = &get_instance();
        $ci->load->library('export_handler');
        $ci->export_handler->stream_csv($query, $filename, $headers, $chunk_size);
    }
}

/**
 * Stream Excel from database query
 * @param string $query SQL query
 * @param array $headers Column headers
 * @param string $filename Output filename (without extension)
 * @param int $chunk_size Records per batch
 */
if (!function_exists('export_excel_query')) {
    function export_excel_query($query, $headers = array(), $filename = 'export', $chunk_size = 1000)
    {
        $ci = &get_instance();
        $ci->load->library('export_handler');
        $ci->export_handler->stream_excel($query, $filename, $headers, $chunk_size);
    }
}

/**
 * Download data as Excel file
 * @param array $data Array of data rows
 * @param array $headers Column headers
 * @param string $filename Output filename (without extension)
 */
if (!function_exists('export_excel')) {
    function export_excel($data, $headers = array(), $filename = 'export')
    {
        $ci = &get_instance();
        $ci->load->library('export_handler');
        
        // Convert array to query result format for Excel export
        $ci->db->from('(SELECT * FROM (
            SELECT ' . implode(', ', array_fill(0, count($headers), '?')) . '
        ) AS data) t');
        
        // For simple arrays, use direct approach
        $ci->load->library('phpexcel');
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
        
        // Write data
        $row = 2;
        foreach ($data as $data_row) {
            $col = 0;
            foreach ((array)$data_row as $value) {
                $sheet->setCellValueByColumnAndRow($col, $row, $value);
                $col++;
            }
            $row++;
        }
        
        // Auto-size columns
        foreach ($sheet->getColumnIterator() as $column) {
            $sheet->getColumnDimension($column->getColumnIndex())->setAutoSize(true);
        }
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '_' . date('Y-m-d_His') . '.xlsx"');
        header('Cache-Control: max-age=0');
        
        $writer = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
        $writer->save('php://output');
        exit;
    }
}

/**
 * Download data as PDF
 * @param string $view_name View file name  
 * @param array $data Data to pass to view
 * @param string $filename Output filename (without extension)
 * @param bool $download Whether to download or display
 */
if (!function_exists('export_pdf')) {
    function export_pdf($view_name, $data, $filename = 'export', $download = true)
    {
        $ci = &get_instance();
        $ci->load->library('pdf');
        
        // Increase execution time
        @set_time_limit(300);
        @ini_set('memory_limit', '256M');
        
        $html = $ci->load->view($view_name, $data, true);
        
        $ci->pdf->loadHtml($html);
        $ci->pdf->render();
        $ci->pdf->stream($filename . "_" . date('Y-m-d_His') . ".pdf", array("Attachment" => $download ? 1 : 0));
    }
}

/**
 * Get data with pagination
 * @param string $table Table name
 * @param int $page Page number
 * @param int $limit Records per page
 * @param array $where Where conditions
 * @param string $order_by Order by clause
 * @return array Paginated data
 */
if (!function_exists('get_export_page')) {
    function get_export_page($table, $page = 1, $limit = 100, $where = array(), $order_by = 'id DESC')
    {
        $ci = &get_instance();
        $ci->load->library('export_handler');
        return $ci->export_handler->get_paginated_data($table, $page, $limit, $where);
    }
}

/**
 * Create a filtered export
 * @param string $table Table name
 * @param array $headers Column headers
 * @param array $where Where conditions
 * @param string $filename Output filename
 * @param string $format 'csv' or 'excel'
 */
if (!function_exists('export_filtered_data')) {
    function export_filtered_data($table, $headers = array(), $where = array(), $filename = 'export', $format = 'csv')
    {
        $ci = &get_instance();
        $ci->load->library('export_handler');
        
        // Build query
        $ci->db->from($table);
        if (!empty($where)) {
            $ci->db->where($where);
        }
        
        $query = $ci->db->get_compiled_select();
        
        if ($format === 'excel') {
            $ci->export_handler->stream_excel($query, $filename, $headers);
        } else {
            $ci->export_handler->stream_csv($query, $filename, $headers);
        }
    }
}

/**
 * Export table structure
 * @param string $table Table name
 * @param string $filename Output filename
 * @return array Table structure
 */
if (!function_exists('export_table_structure')) {
    function export_table_structure($table, $filename = 'structure')
    {
        $ci = &get_instance();
        
        // Get table structure
        $ci->db->query("SHOW FULL COLUMNS FROM $table");
        $fields = $ci->db->query("SHOW FULL COLUMNS FROM $table")->result_array();
        
        // Get indexes
        $ci->db->query("SHOW INDEXES FROM $table");
        $indexes = $ci->db->query("SHOW INDEXES FROM $table")->result_array();
        
        return array(
            'fields' => $fields,
            'indexes' => $indexes,
            'create_sql' => $ci->db->query("SHOW CREATE TABLE $table")->row_array()
        );
    }
}

/**
 * Export with custom transformation
 * @param string $query SQL query
 * @param callable $transformer Function to transform each row
 * @param array $headers Column headers
 * @param string $filename Output filename
 * @param string $format 'csv' or 'excel'
 */
if (!function_exists('export_transformed_data')) {
    function export_transformed_data($query, $transformer, $headers = array(), $filename = 'export', $format = 'csv')
    {
        $ci = &get_instance();
        
        if ($format === 'csv') {
            header("Content-Type: text/csv; charset=utf-8");
            header("Content-Disposition: attachment; filename=" . $filename . "_" . date('Y-m-d_His') . ".csv");
            
            $output = fopen("php://output", 'w');
            fwrite($output, "\xEF\xBB\xBF");
            
            if (!empty($headers)) {
                fputcsv($output, $headers);
            }
            
            $result = $ci->db->query($query);
            foreach ($result->result_array() as $row) {
                $transformed = call_user_func($transformer, $row);
                fputcsv($output, $transformed);
            }
            
            fclose($output);
            exit;
        }
    }
}

/* End of file export_helper.php */
/* Location: ./application/helpers/export_helper.php */
