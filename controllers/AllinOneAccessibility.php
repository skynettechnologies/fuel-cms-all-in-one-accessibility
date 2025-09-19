<?php
require_once(FUEL_PATH.'libraries/Fuel_base_controller.php');

class Allinoneaccessibility extends Fuel_base_controller {

    public $nav_selected = 'tools/allinoneaccessibility|tools/allinoneaccessibility/:any';

    public function __construct()
    {
        parent::__construct();

        // restrict to admins with permission "tools/allinoneaccessibility"
        $this->_validate_user('tools/allinoneaccessibility');

        // load the module library (see below)
        $this->load->module_library(ALLINONEACCESSIBILITY_FOLDER, 'fuel_allinoneaccessibility');

        // form helper
        $this->load->helper('form');

        // load module CSS/JS registration (if needed)
        $this->load->vars(array('css' => array('allinoneaccessibility' => array('allinoneaccessibility'))));
    }

    // show the settings page
    public function index()
    {
        $vars = array();

        // Get your module settings
        $vars['settings'] = $this->fuel->allinoneaccessibility->get_settings();
        // Set the form action for the settings page (optional)
        $vars['form_action'] = 'allinoneaccessibility/save'; // change to your save method if any
        // Set the page title using the admin helper
        $vars['page_title'] = $this->fuel->admin->page_title(
            array(lang('section_tools'), lang('module_allinoneaccessibility')),
            FALSE
        );
        // Set breadcrumbs for navigation
        $crumbs = array(
            'tools' => lang('section_tools'),
            lang('module_allinoneaccessibility')
        );
        $this->fuel->admin->set_titlebar($crumbs, 'ico_tools_allinoneaccessibility');
        // Render the admin view
        $this->fuel->admin->render('_admin/allinoneaccessibility', $vars, Fuel_admin::DISPLAY_NO_ACTION);
    }


    // AJAX endpoint / form POST to save settings
    public function save_settings()
    {
        if (!$this->input->is_ajax_request() && $this->input->server('REQUEST_METHOD') !== 'POST')
        {
            show_404();
        }

        $data = $this->input->post(NULL, TRUE); // sanitize
        $ok = $this->fuel->allinoneaccessibility->save_settings($data);

        $response = array('success' => (bool)$ok);
        if (!$ok) $response['error'] = lang('aioa_save_error');

        echo json_encode($response);
    }


}
