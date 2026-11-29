<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Faqs Controller
 *
 * This class handles faqs module functionality
 *
 * @package     classiebit
 * @author      prodpk
 */

class Faqs extends Admin_Controller
{

    /**
     * Constructor
     **/
    function __construct()
    {
        parent::__construct();
        $this->load->model('admin/faqs_model');

        // Page Title
        $this->set_title(lang('menu_faqs'));
    }


    /**
     * index
     */
    function index()
    {
        $this->include_index_plugins();
        $data = $this->includes;
        $this->load->helper('cms_list');

        $data['list'] = array(
            'title' => 'FAQs',
            'subtitle' => 'Frequently asked questions shown on the website’s FAQ page.',
            'module' => 'faqs',
            'add_label' => 'New question',
            'search_placeholder' => 'Search questions or answers…',
            'empty' => 'No questions yet. Click “New question” to add one.',
            'noun' => 'question',
            'tabs' => array(
                array('all', 'All questions', 'help_outline', 'indigo'),
                array('active', 'Active', 'check_circle', 'green'),
                array('inactive', 'Inactive', 'pause_circle_outline', 'slate'),
            ),
            'columns' => array(
                array('Question', '', TRUE),
                array('Updated', 'cl-hide-xs', TRUE),
                array('Status', '', TRUE),
                array('', 'text-right', FALSE),
            ),
            'order' => array(1, 'desc'),
        );

        $content['content'] = $this->load->view('admin/cms/list', $data, TRUE);
        $this->load->view($this->template, $content);
    }

    /**
     * ajax_list
     */
    public function ajax_list()
    {
        $this->load->helper('cms_list');
        cms_list_output(array(
            'table' => 'faqs',
            'columns' => array('faqs.id', 'faqs.question', 'faqs.answer', 'faqs.status', 'faqs.date_updated'),
            'order_cols' => array('faqs.question', 'faqs.date_updated', 'faqs.status', ''),
            'search_cols' => array('question', 'answer'),
            'default_order' => array('faqs.date_updated' => 'DESC'),
            'filters' => array(
                'all' => NULL,
                'active' => array('status' => 1),
                'inactive' => array('status !=' => 1),
            ),
            'row' => function ($val, $no) {
                $answer = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $val->answer), ENT_QUOTES, 'UTF-8')));
                return array(
                    '<div class="cms-title"><a href="' . site_url('admin/faqs/form/' . (int) $val->id) . '" class="ul-name">' . cms_e($val->question) . '</a>'
                        . '<span class="ul-sub cms-excerpt">' . cms_e(mb_substr($answer, 0, 160, 'UTF-8')) . '</span></div>',
                    cms_date($val->date_updated),
                    cms_switch($val->id, (int) $val->status === 1, $val->question),
                    cms_actions(site_url('admin/faqs/form/' . (int) $val->id), (int) $val->status === 1 ? site_url('cms/faq') : NULL, array($val->id, $val->question), 'View FAQ page'),
                );
            },
        ));
    }


    /**
     * form
     */
    public function form($id = NULL)
    {
        /* Initialize assets */
        $this->add_plugin_theme(array(
            "tinymce/tinymce.min.js",
        ), 'admin');
        $data = $this->includes;

        // in case of edit
        $id = (int) $id;
        if ($id) {
            $result = $this->faqs_model->get_faqs_by_id($id);

            if (empty($result)) {
                $this->session->set_flashdata('error', sprintf(lang('alert_not_found'), lang('menu_faq')));
                redirect($this->uri->segment(1) . '/' . $this->uri->segment(2));
            }

            // hidden field in case of update
            $data['id'] = $result->id;
        }

        $data['question'] = array(
            'name' => 'question',
            'id' => 'question',
            'type' => 'text',
            'class' => 'form-control',
            'value' => $this->form_validation->set_value('question', !empty($result->question) ? $result->question : ''),
        );
        $data['answer'] = array(
            'name' => 'answer',
            'id' => 'answer',
            'type' => 'textarea',
            'class' => 'tinymce form-control',
            'value' => $this->form_validation->set_value('answer', !empty($result->answer) ? $result->answer : ''),
        );
        $data['status'] = array(
            'name' => 'status',
            'id' => 'status',
            'class' => 'form-control show-tick',
            'options' => array('1' => lang('common_status_active'), '0' => lang('common_status_inactive')),
            'selected' => $this->form_validation->set_value('status', isset($result->status) ? $result->status : 1),
        );

        /* Load Template */
        $content['content'] = $this->load->view('admin/cms/faqs/form', $data, TRUE);
        $this->load->view($this->template, $content);
    }

    /**
     * save
     */
    public function save()
    {
        $id = NULL;
        if (!empty($_POST['id'])) {
            if (!$this->acl->get_method_permission($_SESSION['groups_id'], 'faqs', 'p_edit')) {
                echo '<p>' . sprintf(lang('manage_acl_permission_no'), lang('manage_acl_edit')) . '</p>';
                exit;
            }

            $id = (int) $this->input->post('id');

            $result = $this->faqs_model->get_faqs_by_id($id);

            if (empty($result)) {
                $cms_msg = sprintf(lang('alert_not_found'), lang('menu_faq'));
                echo json_encode(array(
                    'flag' => 0,
                    'msg' => (isset($cms_msg) ? $cms_msg : ''),
                    'type' => 'fail',
                ));
                exit;
            }
        } else {
            if (!$this->acl->get_method_permission($_SESSION['groups_id'], 'faqs', 'p_add')) {
                echo '<p>' . sprintf(lang('manage_acl_permission_no'), lang('manage_acl_add')) . '</p>';
                exit;
            }
        }

        /* Validate form input */
        $this->form_validation
            ->set_rules('question', lang('faqs_question'), 'trim|required|max_length[256]')
            ->set_rules('answer', lang('faqs_answer'), 'trim|required')
            ->set_rules('status', lang('common_status'), 'required|in_list[0,1]');

        if ($this->form_validation->run() === FALSE) {
            // for fetching specific fields errors in order to view errors on each field seperately
            $error_fields = array();
            foreach ($_POST as $key => $val)
                if (form_error($key))
                    $error_fields[] = $key;

            echo json_encode(array('flag' => 0, 'msg' => validation_errors(), 'error_fields' => json_encode($error_fields)));
            exit;
        }

        $data = array();
        $data['question'] = $this->input->post('question');
        $data['answer'] = $this->input->post('answer');
        $data['status'] = $this->input->post('status');

        $flag = $this->faqs_model->save_faqs($data, $id);

        if ($flag) {
            if ($id)
                $cms_msg = sprintf(lang('alert_update_success'), lang('menu_faq'));
            else
                $cms_msg = sprintf(lang('alert_insert_success'), lang('menu_faq'));

            echo json_encode(array(
                'flag' => 1,
                'msg' => (isset($cms_msg) ? $cms_msg : ''),
                'type' => 'success',
            ));
            exit;
        }

        if ($id)
            $cms_msg = sprintf(lang('alert_update_fail'), lang('menu_faq'));
        else
            $cms_msg = sprintf(lang('alert_insert_fail'), lang('menu_faq'));

        echo json_encode(array(
            'flag' => 0,
            'msg' => (isset($cms_msg) ? $cms_msg : ''),
            'type' => 'fail',
        ));
        exit;
    }

    /**
     * view
     */
    public function view($id = NULL)
    {
        redirect('admin/faqs/form/' . (int) $id);
    }

    /**
     * status_update
     */
    public function status_update()
    {
        if (!$this->acl->get_method_permission($_SESSION['groups_id'], 'faqs', 'p_edit')) {
            echo '<p>' . sprintf(lang('manage_acl_permission_no'), lang('manage_acl_edit')) . '</p>';
            exit;
        }
        /* Validate form input */
        $this->form_validation
            ->set_rules('id', sprintf(lang('alert_id'), lang('menu_faq')), 'required|numeric')
            ->set_rules('status', lang('common_status'), 'required|in_list[0,1]');

        if ($this->form_validation->run() === FALSE) {
            echo json_encode(array(
                'flag' => 0,
                'msg' => validation_errors(),
                'type' => 'fail',
            ));
            exit;
        }

        // data to insert in db table
        $data = array();
        $id = (int) $this->input->post('id');
        $data['status'] = $this->input->post('status');

        if (empty($id)) {
            $this->session->set_flashdata('message', sprintf(lang('alert_not_found'), lang('menu_faq')));
            echo json_encode(array(
                'flag' => 0,
                'msg' => $this->session->flashdata('message'),
                'type' => 'fail',
            ));
            exit;
        }

        $flag = $this->faqs_model->save_faqs($data, $id);

        if ($flag) {
            echo json_encode(array(
                'flag' => 1,
                'msg' => sprintf(lang('alert_status_success'), lang('menu_faq')),
                'type' => 'success',
            ));
            exit;
        }

        echo json_encode(array(
            'flag' => 0,
            'msg' => sprintf(lang('alert_status_fail'), lang('menu_faq')),
            'type' => 'fail',
        ));
        exit;

    }

    /**
     * delete
     */
    public function delete($id = NULL)
    {
        if (!$this->acl->get_method_permission($_SESSION['groups_id'], 'faqs', 'p_delete')) {
            echo '<p>' . sprintf(lang('manage_acl_permission_no'), lang('manage_acl_delete')) . '</p>';
            exit;
        }
        /* Validate form input */
        $this->form_validation->set_rules('id', sprintf(lang('alert_id'), lang('menu_faq')), 'required|numeric');

        /* Get Data */
        $id = (int) $this->input->post('id');
        $result = $this->faqs_model->get_faqs_by_id($id);

        if (empty($result)) {
            echo json_encode(array(
                'flag' => 0,
                'msg' => sprintf(lang('alert_not_found'), lang('menu_faq')),
                'type' => 'fail',
            ));
            exit;
        }

        $flag = $this->faqs_model->delete_faqs($id, $result);

        if ($flag) {
            echo json_encode(array(
                'flag' => 1,
                'msg' => sprintf(lang('alert_delete_success'), lang('menu_faq')),
                'type' => 'success',
            ));
            exit;
        }

        echo json_encode(array(
            'flag' => 0,
            'msg' => sprintf(lang('alert_delete_fail'), lang('menu_faq')),
            'type' => 'fail',
        ));
        exit;
    }

}

/* Faqs controller ends */