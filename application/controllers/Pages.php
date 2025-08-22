<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pages extends CI_Controller {

	public function view()
	{
        $page = 'home';
        if (!file_exists(APPPATH.'views/pages/'.$page.'.php'))
        {
            // Whoops, we don't have a page for that!
            show_404();
        }

        $data['title'] = "New Posts";
        $data['posts'] = $this->Posts_model->get_posts();

        $this->load->view('templates/header');
        $this->load->view('pages/'.$page, $data);
        $this->load->view('templates/footer');
	}
    public function dashboard()
    {
        $data['posts'] = $this->Posts_model->get_posts();

        $this->load->view('templates/cms/dashboard_header');
        $this->load->view('pages/dashboard_view', $data);
        $this->load->view('templates/cms/dashboard_footer');
    }
    public function login()
    {
        $this->load->view('templates/cms/login_header');
        $this->load->view('pages/login_view');
        $this->load->view('templates/cms/login_footer');
    }
}
