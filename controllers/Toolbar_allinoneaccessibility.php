<?php
require_once(FUEL_PATH.'/libraries/Fuel_base_controller.php');

class Toolbar_allinoneaccessibility extends Fuel_base_controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->vars(array('css' => array('allinoneaccessibility' => array('allinoneaccessibility', 'allinoneaccessibility_results'))));
    }

    public function index()
    {
        $this->html();
    }

    public function html()
    {
        $vars['output'] = '';
        $this->fuel->admin->set_inline(TRUE);
        $this->fuel->admin->render('_admin/toolbar_allinoneaccessibility', $vars, Fuel_admin::DISPLAY_COMPACT_TITLEBAR);
    }
}
