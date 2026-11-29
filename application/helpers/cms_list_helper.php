<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Shared helpers for the Website (CMS) list screens: Pages, Sliders, Testimonials, FAQs.
 * Used together with the view admin/cms/list.php.
 */

if (!function_exists('cms_e')) {
    function cms_e($s)
    {
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('cms_switch')) {
    /** Inline on/off switch; the list page JS posts it to <module>/status_update */
    function cms_switch($id, $on, $name = '', $on_label = 'Active', $off_label = 'Inactive')
    {
        return '<label class="ul-switch" title="' . ($on ? 'Click to turn off' : 'Click to turn on') . '">'
            . '<input type="checkbox" class="js-cms-status"' . ($on ? ' checked' : '') . ' data-id="' . (int) $id . '" data-name="' . cms_e($name) . '"'
            . ' data-on="' . cms_e($on_label) . '" data-off="' . cms_e($off_label) . '">'
            . '<span class="ul-switch-track"><span class="ul-switch-thumb"></span></span>'
            . '<span class="ul-switch-label">' . cms_e($on ? $on_label : $off_label) . '</span></label>';
    }
}

if (!function_exists('cms_actions')) {
    /**
     * Icon action buttons.
     * $edit_url   : edit link
     * $view_url   : optional "open" link (opens in a new tab)
     * $delete     : array(id, name) or NULL
     */
    function cms_actions($edit_url, $view_url = NULL, $delete = NULL, $view_title = 'Open on website')
    {
        $h = '<div class="ul-actions">';
        if ($view_url)
            $h .= '<a href="' . cms_e($view_url) . '" target="_blank" rel="noopener" class="cl-btn cl-btn-icon" title="' . cms_e($view_title) . '"><i class="material-icons">open_in_new</i></a>';
        $h .= '<a href="' . cms_e($edit_url) . '" class="cl-btn cl-btn-icon" title="Edit"><i class="material-icons">edit</i></a>';
        if ($delete)
            $h .= '<button type="button" class="cl-btn cl-btn-icon ul-danger js-cms-delete" title="Delete" data-id="' . (int) $delete[0] . '" data-name="' . cms_e($delete[1]) . '"><i class="material-icons">delete_outline</i></button>';
        return $h . '</div>';
    }
}

if (!function_exists('cms_date')) {
    function cms_date($datetime)
    {
        $t = $datetime ? strtotime($datetime) : 0;
        if (!$t || $t < 0)
            return '<span class="ul-date">—</span>';
        return '<span class="ul-date" title="' . date('d M Y, g:i A', $t) . '">' . date('d M Y', $t) . '</span>'
            . '<span class="ul-sub">' . date('g:i A', $t) . '</span>';
    }
}

if (!function_exists('cms_list_output')) {
    /**
     * Runs the server-side DataTables query with a status tab filter and echoes JSON (with tab counts).
     *
     * $q = array(
     *   'table', 'columns', 'order_cols', 'search_cols', 'default_order',
     *   'filters' => array('all' => NULL, 'active' => array('status' => 1), ...),
     *   'row'     => callable($val, $no) returning the row array
     * )
     */
    function cms_list_output($q)
    {
        $CI =& get_instance();
        $CI->load->library('datatables');
        if (function_exists('session_write_close'))
            @session_write_close();

        $filters = $q['filters'];
        $key = (string) $CI->input->post('status_filter');
        $where = (isset($filters[$key]) && is_array($filters[$key])) ? $filters[$key] : array();

        $result = $CI->datatables->get_datatables($q['table'], $q['columns'], $q['order_cols'], $q['search_cols'], $q['default_order'], $where);
        $data = array();
        $no = (int) $CI->input->post('start');
        foreach ($result as $val) {
            $no++;
            $data[] = call_user_func($q['row'], $val, $no);
        }

        $filtered = $CI->datatables->count_filtered($where);
        $total = $CI->datatables->count_all(); // unfiltered, so an empty tab says "nothing matches" rather than "no items yet"

        // Tab counts
        $stats = array();
        foreach ($filters as $k => $w) {
            if (is_array($w))
                $CI->db->where($w);
            $stats[$k] = (int) $CI->db->count_all_results($q['table']);
        }

        $CI->output->set_content_type('application/json');
        echo json_encode(array(
            'draw' => (int) $CI->input->post('draw'),
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
            'stats' => $stats,
        ));
        exit;
    }
}
