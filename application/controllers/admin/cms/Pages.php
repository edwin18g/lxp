<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Pages Controller
 *
 * This class handles pages module functionality
 *
 * @package     classiebit
 * @author      prodpk
 */

class Pages extends Admin_Controller
{

    /**
     * Constructor
     **/
    function __construct()
    {
        parent::__construct();
        $this->load->model('admin/pages_model');

        $this->load->helper('string');


        // Page Title
        $this->set_title(lang('menu_pages'));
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
            'title' => 'Pages',
            'subtitle' => 'Content pages on your website, such as About Us, Terms and Privacy Policy.',
            'module' => 'pages',
            'add_label' => 'New page',
            'search_placeholder' => 'Search pages by title or URL…',
            'empty' => 'No pages yet. Click “New page” to create one.',
            'noun' => 'page',
            'tabs' => array(
                array('all', 'All pages', 'article', 'indigo'),
                array('published', 'Published', 'public', 'green'),
                array('draft', 'Draft', 'edit_note', 'amber'),
                array('disabled', 'Hidden', 'visibility_off', 'slate'),
            ),
            'columns' => array(
                array('Page', '', TRUE),
                array('Updated', 'cl-hide-xs', TRUE),
                array('Visible on site', '', TRUE),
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
            'table' => 'pages',
            'columns' => array('pages.id', 'pages.title', 'pages.slug', 'pages.status', 'pages.date_updated'),
            'order_cols' => array('pages.title', 'pages.date_updated', 'pages.status', ''),
            'search_cols' => array('title', 'slug'),
            'default_order' => array('pages.date_updated' => 'DESC'),
            'filters' => array(
                'all' => NULL,
                'published' => array('status' => 1),
                'draft' => array('status' => 2),
                'disabled' => array('status' => 0),
            ),
            'row' => function ($val, $no) {
                $url = site_url('cms/' . $val->slug);
                $status = (int) $val->status;
                return array(
                    '<div class="cms-title"><a href="' . site_url('admin/pages/form/' . (int) $val->id) . '" class="ul-name">' . cms_e($val->title) . '</a>'
                        . '<span class="ul-sub">/cms/' . cms_e($val->slug) . '</span></div>',
                    cms_date($val->date_updated),
                    cms_switch($val->id, $status === 1, $val->title, 'Published', $status === 2 ? 'Draft' : 'Hidden'),
                    cms_actions(site_url('admin/pages/form/' . (int) $val->id), $status === 1 ? $url : NULL, array($val->id, $val->title), 'View page'),
                );
            },
        ));
    }

    /**
     * status_update (inline switch: 1 = published, 0 = hidden)
     */
    public function status_update()
    {
        $this->output->set_content_type('application/json');
        if (!$this->acl->get_method_permission($_SESSION['groups_id'], 'pages', 'p_edit')) {
            echo json_encode(array('flag' => 0, 'msg' => sprintf(lang('manage_acl_permission_no'), lang('manage_acl_edit'))));
            exit;
        }
        $id = (int) $this->input->post('id');
        $status = $this->input->post('status') == 1 ? 1 : 0;
        if (!$id || !$this->pages_model->get_pages_by_id($id)) {
            echo json_encode(array('flag' => 0, 'msg' => sprintf(lang('alert_not_found'), lang('menu_page'))));
            exit;
        }
        $this->pages_model->save_pages(array('status' => $status), $id);
        echo json_encode(array('flag' => 1, 'msg' => $status ? 'Page published.' : 'Page hidden from the website.'));
        exit;
    }

    /**
     * delete
     */
    public function delete()
    {
        $this->output->set_content_type('application/json');
        if (!$this->acl->get_method_permission($_SESSION['groups_id'], 'pages', 'p_delete')) {
            echo json_encode(array('flag' => 0, 'msg' => sprintf(lang('manage_acl_permission_no'), lang('manage_acl_delete'))));
            exit;
        }
        $id = (int) $this->input->post('id');
        $result = $id ? $this->pages_model->get_pages_by_id($id) : NULL;
        if (empty($result)) {
            echo json_encode(array('flag' => 0, 'msg' => sprintf(lang('alert_not_found'), lang('menu_page'))));
            exit;
        }
        if ($this->pages_model->delete_pages($id)) {
            if (!empty($result->image))
                $this->file_uploads->remove_file('./upload/pages/images/', $result->image);
            echo json_encode(array('flag' => 1, 'msg' => 'Page deleted.'));
            exit;
        }
        echo json_encode(array('flag' => 0, 'msg' => sprintf(lang('alert_delete_fail'), lang('menu_page'))));
        exit;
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
            $result = $this->pages_model->get_pages_by_id($id);

            if (empty($result)) {
                $this->session->set_flashdata('error', sprintf(lang('alert_not_found'), lang('menu_page')));
                redirect($this->uri->segment(1) . '/' . $this->uri->segment(2));
            }

            // hidden field in case of update
            $data['id'] = $result->id;

            // current image & icon
            $data['c_image'] = $result->image;
        }

        $data['title'] = array(
            'name' => 'title',
            'id' => 'title',
            'type' => 'text',
            'class' => 'form-control',
            'value' => $this->form_validation->set_value('title', !empty($result->title) ? $result->title : ''),
        );
        $data['slug'] = array(
            'name' => 'slug',
            'id' => 'slug',
            'type' => 'text',
            'readonly' => 'readonly',
            'class' => 'form-control',
            'value' => $this->form_validation->set_value('slug', !empty($result->slug) ? $result->slug : ''),
        );
        $data['content'] = array(
            'name' => 'content',
            'id' => 'content',
            'type' => 'textarea',
            'class' => 'form-control tinymce',
            'value' => $this->form_validation->set_value('content', !empty($result->content) ? $result->content : ''),
        );
        $data['image'] = array(
            'name' => 'image',
            'id' => 'image',
            'type' => 'file',
            'class' => 'form-control',
            'accept' => 'image/*',
        );
        $data['meta_title'] = array(
            'name' => 'meta_title',
            'id' => 'meta_title',
            'type' => 'text',
            'class' => 'form-control',
            'value' => $this->form_validation->set_value('meta_title', !empty($result->meta_title) ? $result->meta_title : ''),
        );
        $data['meta_tags'] = array(
            'name' => 'meta_tags',
            'id' => 'meta_tags',
            'type' => 'text',
            'class' => 'form-control',
            'value' => $this->form_validation->set_value('meta_tags', !empty($result->meta_tags) ? $result->meta_tags : ''),
        );
        $data['meta_description'] = array(
            'name' => 'meta_description',
            'id' => 'meta_description',
            'type' => 'textarea',
            'class' => 'form-control',
            'value' => $this->form_validation->set_value('meta_description', !empty($result->meta_description) ? $result->meta_description : ''),
        );
        $data['status'] = array(
            'name' => 'status',
            'id' => 'status',
            'class' => 'form-control show-tick',
            'options' => array(
                '0' => lang('pages_status_disabled'),
                '1' => lang('pages_status_published'),
                '2' => lang('pages_status_draft'),
            ),
            'selected' => $this->form_validation->set_value('status', !empty($result->status) ? $result->status : 0),
        );

        /* Load Template */
        $content['content'] = $this->load->view('admin/cms/pages/form', $data, TRUE);
        $this->load->view($this->template, $content);
    }

    /**
     * save
     */
    public function save()
    {
        $id = NULL;
        if (!empty($_POST['id'])) {
            if (!$this->acl->get_method_permission($_SESSION['groups_id'], 'pages', 'p_edit')) {
                echo '<p>' . sprintf(lang('manage_acl_permission_no'), lang('manage_acl_edit')) . '</p>';
                exit;
            }
            $id = (int) $this->input->post('id');

            $result = $this->pages_model->get_pages_by_id($id);

            if (empty($result)) {
                $cms_msg = sprintf(lang('alert_not_found'), lang('menu_page'));
                echo json_encode(array(
                    'flag' => 0,
                    'msg' => (isset($cms_msg) ? $cms_msg : ''),
                    'type' => 'fail',
                ));
                exit;
            }
        } else {
            if (!$this->acl->get_method_permission($_SESSION['groups_id'], 'pages', 'p_add')) {
                echo '<p>' . sprintf(lang('manage_acl_permission_no'), lang('manage_acl_add')) . '</p>';
                exit;
            }
        }

        /* Validate form input */
        $this->form_validation
            ->set_rules('title', lang('common_title'), 'trim|required|max_length[256]')
            ->set_rules('content', lang('pages_content'), 'trim')
            ->set_rules('meta_title', lang('common_meta_title'), 'trim')
            ->set_rules('meta_tags', lang('common_meta_tags'), 'trim')
            ->set_rules('meta_description', lang('common_meta_description'), 'trim')
            ->set_rules('status', lang('common_status'), 'required|in_list[0,1,2]');

        /*Validate Title duplicacy & level*/
        if ($id) {
            if (isset($_POST['title']))
                if ($this->input->post('title') !== $result->title)
                    $this->form_validation->set_rules('title', lang('common_title'), 'trim|required|max_length[256]|is_unique[pages.title]');
        } else {
            $this->form_validation
                ->set_rules('title', lang('common_title'), 'trim|required|max_length[256]|is_unique[pages.title]');
        }

        if (!empty($_FILES['image']['name'])) // if image 
        {
            $file_image = array('folder' => 'pages/images', 'input_file' => 'image');
            // update course_categories image            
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
        $data['title'] = $this->input->post('title');
        $data['slug'] = url_title($data['title'], 'dash', TRUE);
        $data['content'] = $this->input->post('content');
        $data['meta_title'] = $this->input->post('meta_title');
        $data['meta_tags'] = $this->input->post('meta_tags');
        $data['meta_description'] = $this->input->post('meta_description');
        $data['status'] = $this->input->post('status');

        if (!empty($filename_image) && !isset($filename_image['error']))
            $data['image'] = $filename_image;

        $flag = $this->pages_model->save_pages($data, $id);

        // Replace the old image only once the new one is saved
        if ($flag && $id && !empty($data['image']) && !empty($result->image) && $result->image !== $data['image'])
            $this->file_uploads->remove_file('./upload/pages/images/', $result->image);

        if ($flag) {
            if ($id)
                $cms_msg = sprintf(lang('alert_update_success'), lang('menu_page'));
            else
                $cms_msg = sprintf(lang('alert_insert_success'), lang('menu_page'));

            echo json_encode(array(
                'flag' => 1,
                'msg' => (isset($cms_msg) ? $cms_msg : ''),
                'type' => 'success',
            ));
            exit;
        }

        if ($id)
            $cms_msg = sprintf(lang('alert_update_fail'), lang('menu_page'));
        else
            $cms_msg = sprintf(lang('alert_insert_fail'), lang('menu_page'));

        echo json_encode(array(
            'flag' => 0,
            'msg' => $id ? sprintf(lang('alert_update_fail'), lang('menu_page')) : sprintf(lang('alert_insert_fail'), lang('menu_page')),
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
        $result = $this->pages_model->get_pages_by_id($id);

        if (empty($result)) {
            $this->session->set_flashdata('error', sprintf(lang('alert_not_found'), lang('menu_page')));
            redirect($this->uri->segment(1) . '/' . $this->uri->segment(2));
        }

        $data['pages'] = $result;

        /* Load Template */
        $content['content'] = $this->load->view('admin/cms/pages/view', $data, TRUE);
        $this->load->view($this->template, $content);
    }


}

/* Pages controller ends */