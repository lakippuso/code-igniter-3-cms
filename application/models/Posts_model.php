<?php

class Posts_model extends CI_Model {

    public function __construct()
    {
        $this->load->database();
    }

    public function get_posts()
    {
        $query = $this->db->get('posts');
        return $query->result_array();
    }

//     public function set_posts()
//     {
//         $this->load->helper('url');

//         $data = array(
//             'title' => $this->input->post('title'),
//             'slug' => url_title($this->input->post('title'), 'dash', TRUE),
//             'text' => $this->input->post('text')
//         );

//         return $this->db->insert('posts', $data);
//     }
}