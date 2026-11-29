<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Testimonials Controller
 *
 * This class handles testimonials module functionality
 *
 * @package     classiebit
 * @author      prodpk
 */

class Testimonials extends Admin_Controller
{

    /**
     * Constructor
     **/
    function __construct()
    {
        parent::__construct();
        $this->load->model('admin/testimonials_model');



        // Page Title
        $this->set_title(lang('menu_testimonials'));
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
            'title' => 'Testimonials',
            'subtitle' => 'What learners and clients say about you, shown on the homepage.',
            'module' => 'testimonials',
            'add_label' => 'New testimonial',
            'search_placeholder' => 'Search by name, type or feedback…',
            'empty' => 'No testimonials yet. Click “New testimonial” to add one.',
            'noun' => 'testimonial',
            'tabs' => array(
                array('all', 'All testimonials', 'rate_review', 'indigo'),
                array('active', 'Active', 'check_circle', 'green'),
                array('inactive', 'Inactive', 'pause_circle_outline', 'slate'),
            ),
            'columns' => array(
                array('Person', '', TRUE),
                array('Feedback', 'cl-hide-sm', TRUE),
                array('Updated', 'cl-hide-xs', TRUE),
                array('Status', '', TRUE),
                array('', 'text-right', FALSE),
            ),
            'order' => array(2, 'desc'),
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
            'table' => 'testimonials',
            'columns' => array('testimonials.id', 'testimonials.t_name', 'testimonials.t_type', 'testimonials.t_feedback', 'testimonials.image', 'testimonials.status', 'testimonials.date_updated'),
            'order_cols' => array('testimonials.t_name', 'testimonials.t_feedback', 'testimonials.date_updated', 'testimonials.status', ''),
            'search_cols' => array('t_name', 't_type', 't_feedback'),
            'default_order' => array('testimonials.date_updated' => 'DESC'),
            'filters' => array(
                'all' => NULL,
                'active' => array('status' => 1),
                'inactive' => array('status !=' => 1),
            ),
            'row' => function ($val, $no) {
                $initials = strtoupper(mb_substr(trim($val->t_name), 0, 1, 'UTF-8'));
                $avatar = '<span class="ul-avatar">' . cms_e($initials)
                    . ($val->image ? '<img src="' . cms_e(base_url('upload/testimonials/images/' . $val->image)) . '" alt="" loading="lazy" onerror="this.remove()">' : '') . '</span>';
                return array(
                    '<a href="' . site_url('admin/testimonials/form/' . (int) $val->id) . '" class="cms-item">' . $avatar
                        . '<span class="ul-user-text"><span class="ul-name">' . cms_e($val->t_name) . '</span><span class="ul-sub">' . cms_e($val->t_type) . '</span></span></a>',
                    '<span class="cms-excerpt" title="' . cms_e($val->t_feedback) . '">' . cms_e($val->t_feedback) . '</span>',
                    cms_date($val->date_updated),
                    cms_switch($val->id, (int) $val->status === 1, $val->t_name),
                    cms_actions(site_url('admin/testimonials/form/' . (int) $val->id), NULL, array($val->id, $val->t_name)),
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
        $data = $this->includes;

        $id = (int) $id;

        // in case of edit
        if ($id) {
            $result = $this->testimonials_model->get_testimonials_by_id($id);

            if (empty($result)) {
                $this->session->set_flashdata('error', sprintf(lang('alert_not_found'), lang('menu_testimonial')));
                redirect($this->uri->segment(1) . '/' . $this->uri->segment(2));
            }

            // hidden field in case of update
            $data['id'] = $result->id;

            // current image & icon
            $data['c_image'] = $result->image;
        }

        $data['t_name'] = array(
            'name' => 't_name',
            'id' => 't_name',
            'type' => 'text',
            'class' => 'form-control',
            'value' => $this->form_validation->set_value('t_name', !empty($result->t_name) ? $result->t_name : ''),
        );
        $data['t_type'] = array(
            'name' => 't_type',
            'id' => 't_type',
            'type' => 'text',
            'class' => 'form-control',
            'value' => $this->form_validation->set_value('t_type', !empty($result->t_type) ? $result->t_type : ''),
        );
        $data['t_feedback'] = array(
            'name' => 't_feedback',
            'id' => 't_feedback',
            'type' => 'textarea',
            'class' => 'form-control',
            'value' => $this->form_validation->set_value('t_feedback', !empty($result->t_feedback) ? $result->t_feedback : ''),
        );
        $data['image'] = array(
            'name' => 'image',
            'id' => 'image',
            'type' => 'file',
            'class' => 'form-control',
            'accept' => 'image/*',
        );
        $data['status'] = array(
            'name' => 'status',
            'id' => 'status',
            'class' => 'form-control show-tick',
            'options' => array(
                '0' => lang('common_status_inactive'),
                '1' => lang('common_status_active'),
            ),
            'selected' => $this->form_validation->set_value('status', !empty($result->status) ? $result->status : 0),
        );

        /* Load Template */
        $content['content'] = $this->load->view('admin/cms/testimonials/form', $data, TRUE);
        $this->load->view($this->template, $content);
    }

    /**
     * save
     */
    public function save()
    {
        $id = NULL;
        if (!empty($_POST['id'])) {
            if (!$this->acl->get_method_permission($_SESSION['groups_id'], 'testimonials', 'p_edit')) {
                echo '<p>' . sprintf(lang('manage_acl_permission_no'), lang('manage_acl_edit')) . '</p>';
                exit;
            }
            $id = (int) $this->input->post('id');

            $result = $this->testimonials_model->get_testimonials_by_id($id);

            if (empty($result)) {
                $cms_msg = sprintf(lang('alert_not_found'), lang('menu_testimonial'));
                echo json_encode(array(
                    'flag' => 0,
                    'msg' => (isset($cms_msg) ? $cms_msg : ''),
                    'type' => 'fail',
                ));
                exit;
            }
        } else {
            if (!$this->acl->get_method_permission($_SESSION['groups_id'], 'testimonials', 'p_add')) {
                echo '<p>' . sprintf(lang('manage_acl_permission_no'), lang('manage_acl_add')) . '</p>';
                exit;
            }
        }

        /* Validate form input */
        $this->form_validation
            ->set_rules('t_name', lang('testimonials_name'), 'trim|required|min_length[2]|max_length[128]')
            ->set_rules('t_type', lang('testimonials_type'), 'trim|required|min_length[2]|max_length[64]')
            ->set_rules('t_feedback', lang('testimonials_feedback'), 'trim|required|min_length[2]|max_length[256]')
            ->set_rules('status', lang('common_status'), 'required|in_list[0,1]');

        if (!empty($_FILES['image']['name'])) // if image 
        {
            $file_image = array('folder' => 'testimonials/images', 'input_file' => 'image');
            // update testimonials image            
            $filename_image = $this->file_uploads->upload_file($file_image);
            // through image upload error
            if (!empty($filename_image['error']))
                $this->form_validation->set_rules('image_error', lang('common_image'), 'required', array('required' => $filename_image['error']));
        }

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
        $data['t_name'] = $this->input->post('t_name');
        $data['t_type'] = $this->input->post('t_type');
        $data['t_feedback'] = $this->input->post('t_feedback');
        $data['status'] = $this->input->post('status');

        if (!empty($filename_image) && !isset($filename_image['error']))
            $data['image'] = $filename_image;

        $flag = $this->testimonials_model->save_testimonials($data, $id);

        // Replace the old image only once the new one is saved
        if ($flag && $id && !empty($data['image']) && !empty($result->image) && $result->image !== $data['image'])
            $this->file_uploads->remove_file('./upload/testimonials/images/', $result->image);

        if ($flag) {
            if ($id)
                $cms_msg = sprintf(lang('alert_update_success'), lang('menu_testimonial'));
            else
                $cms_msg = sprintf(lang('alert_insert_success'), lang('menu_testimonial'));

            echo json_encode(array(
                'flag' => 1,
                'msg' => (isset($cms_msg) ? $cms_msg : ''),
                'type' => 'success',
            ));
            exit;
        }

        if ($id)
            $cms_msg = sprintf(lang('alert_update_fail'), lang('menu_testimonial'));
        else
            $cms_msg = sprintf(lang('alert_insert_fail'), lang('menu_testimonial'));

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
        /* Initialize assets */
        $data = $this->includes;

        /* Get Data */
        $id = (int) $id;
        $result = $this->testimonials_model->get_testimonials_by_id($id);

        if (empty($result)) {
            $this->session->set_flashdata('error', sprintf(lang('alert_not_found'), lang('menu_testimonial')));
            redirect($this->uri->segment(1) . '/' . $this->uri->segment(2));
        }

        $data['testimonials'] = $result;

        /* Load Template */
        $content['content'] = $this->load->view('admin/cms/testimonials/view', $data, TRUE);
        $this->load->view($this->template, $content);
    }

    /**
     * status_update
     */
    public function status_update()
    {
        if (!$this->acl->get_method_permission($_SESSION['groups_id'], 'testimonials', 'p_edit')) {
            echo '<p>' . sprintf(lang('manage_acl_permission_no'), lang('manage_acl_edit')) . '</p>';
            exit;
        }
        /* Validate form input */
        $this->form_validation
            ->set_rules('id', sprintf(lang('alert_id'), lang('menu_testimonial')), 'required|numeric')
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
            $this->session->set_flashdata('message', sprintf(lang('alert_not_found'), lang('menu_testimonial')));
            echo json_encode(array(
                'flag' => 0,
                'msg' => $this->session->flashdata('message'),
                'type' => 'fail',
            ));
            exit;
        }

        $flag = $this->testimonials_model->save_testimonials($data, $id);

        if ($flag) {
            echo json_encode(array(
                'flag' => 1,
                'msg' => sprintf(lang('alert_status_success'), lang('menu_testimonial')),
                'type' => 'success',
            ));
            exit;
        }

        echo json_encode(array(
            'flag' => 0,
            'msg' => sprintf(lang('alert_status_fail'), lang('menu_testimonial')),
            'type' => 'fail',
        ));
        exit;

    }

    /**
     * delete
     */
    public function delete($id = NULL)
    {
        if (!$this->acl->get_method_permission($_SESSION['groups_id'], 'testimonials', 'p_delete')) {
            echo '<p>' . sprintf(lang('manage_acl_permission_no'), lang('manage_acl_delete')) . '</p>';
            exit;
        }
        /* Validate form input */
        $this->form_validation->set_rules('id', sprintf(lang('alert_id'), lang('menu_testimonial')), 'required|numeric');

        /* Get Data */
        $id = (int) $this->input->post('id');
        $result = $this->testimonials_model->get_testimonials_by_id($id);

        if (empty($result)) {
            echo json_encode(array(
                'flag' => 0,
                'msg' => sprintf(lang('alert_not_found'), lang('menu_testimonial')),
                'type' => 'fail',
            ));
            exit;
        }

        $flag = $this->testimonials_model->delete_testimonials($id, $result);

        if ($flag) {

            // Remove image
            if (!empty($result->image))
                $this->file_uploads->remove_file('./upload/testimonials/images/', $result->image);

            echo json_encode(array(
                'flag' => 1,
                'msg' => sprintf(lang('alert_delete_success'), lang('menu_testimonial')),
                'type' => 'success',
            ));
            exit;
        }

        echo json_encode(array(
            'flag' => 0,
            'msg' => sprintf(lang('alert_delete_fail'), lang('menu_testimonial')),
            'type' => 'fail',
        ));
        exit;
    }



}

/* Testimonials controller ends */