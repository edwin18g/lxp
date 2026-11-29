<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Menus Controller
 *
 * This class handles menus module functionality
 *
 * @package     classiebit
 * @author      prodpk
 */

class Menus extends Admin_Controller
{

	/**
	 * Constructor
	 **/
	function __construct()
	{
		parent::__construct();
		$this->load->helper('my_func_helper');
		$this->load->model('admin/menus_model');
		$this->load->model('admin/pages_model');

		// Page Title
		$this->set_title(lang('menu_menus'));
	}

	/**
	 * index
	 **/
	function index($id = 1)
	{
		/* Initialize assets and title */
		$this
			->add_plugin_theme(array(
				"jquery-ui/jquery-ui.min.css",
				"jquery-ui/jquery-ui.min.js",
				"netstedSortableAlpha/jquery.mjs.nestedSortable.css",
				"netstedSortableAlpha/jquery.mjs.nestedSortable.js",
			), 'admin')
;
		$data = $this->includes;

		$id = 1;
		$menu = $this->menus_model->get_menus_by_id($id);

		if ($this->input->server('REQUEST_METHOD') === 'POST') {
			//validate form input
			$this->form_validation->set_rules('title', lang('menu_menu') . ' ' . lang('common_title'), 'required|trim');

			if ($this->form_validation->run() === TRUE) {
				$save = array(
					'id' => $id,
					'title' => $this->input->post('title'),
					'slug' => url_title($this->input->post('title'), 'dash', TRUE),
					'content' => $this->input->post('content'),
				);

				if ($this->menus_model->save_menus($save))
					$this->session->set_flashdata('message', sprintf(lang('alert_update_success'), lang('menu_menu')));

				redirect('admin/menus', 'refresh');
			}
		}

		$data['menus'] = $this->menus_model->get_menus();
		$data['main'] = $menu;
		$data['highestmenu'] = 0;
		if (!empty($data['main']->content)) {
			$mn_array = (array) json_decode($data['main']->content, true);
			foreach ($mn_array as $mn)
				if ($mn['id'] > $data['highestmenu'])
					$data['highestmenu'] = $mn['id'];
		}

		$data['id'] = $id;
		$data['pages'] = $this->pages_model->get_pages();

		// load views
		$content['content'] = $this->load->view('admin/cms/menus/index', $data, TRUE);
		$this->load->view($this->template, $content);
	}

	/**
	 * ajax_save
	 */
	function ajax_save()
	{
		$this->output->set_content_type('application/json');
		if (!$this->acl->get_method_permission($_SESSION['groups_id'], 'pages', 'p_edit')) {
			echo json_encode(array('status' => 'error', 'result' => sprintf(lang('manage_acl_permission_no'), lang('manage_acl_edit'))));
			exit;
		}

		$title = trim((string) $this->input->post('title'));
		if ($title === '') {
			echo json_encode(array('status' => 'error', 'result' => 'Please enter a column heading.'));
			exit;
		}

		// Items arrive as a JSON string; keep only known fields
		$raw = $this->input->post('content');
		$raw = is_array($raw) ? $raw : json_decode((string) $raw, TRUE);
		$items = array();
		$ids = array();
		foreach ((array) $raw as $it) {
			if (!is_array($it) || !isset($it['id'], $it['label'], $it['value']))
				continue;
			$id = (int) $it['id'];
			$label = trim(strip_tags((string) $it['label']));
			if ($id <= 0 || $label === '')
				continue;
			$ids[$id] = TRUE;
			$items[] = array(
				'id' => (string) $id,
				'parent_id' => (string) (int) (isset($it['parent_id']) ? $it['parent_id'] : 0),
				'type' => (isset($it['type']) && $it['type'] === 'page') ? 'page' : 'link',
				'label' => mb_substr($label, 0, 100, 'UTF-8'),
				'value' => mb_substr(trim((string) $it['value']), 0, 500, 'UTF-8'),
			);
		}
		// Orphans (parent removed) move to the top level
		foreach ($items as &$it)
			if ($it['parent_id'] !== '0' && !isset($ids[(int) $it['parent_id']]))
				$it['parent_id'] = '0';
		unset($it);

		$ok = $this->menus_model->save_menus(array('id' => 1, 'title' => $title, 'content' => json_encode($items)));
		echo json_encode($ok !== FALSE
			? array('status' => 'success', 'result' => 'Menu saved. It now shows in the website footer.')
			: array('status' => 'error', 'result' => sprintf(lang('alert_update_fail'), lang('menu_menu'))));
		exit;
	}

}

/*End Menus Controller*/