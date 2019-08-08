<?php

/*
 * ***************************************************************
 * Script : 
 * Version : 
 * Date :
 * Author : Pudyasto Adi W.
 * Email : mr.pudyasto@gmail.com
 * Description : 
 * ***************************************************************
 */

/**
 * Description of MY_Controller
 *
 * @author pudyasto
 */
class MY_Controller extends CI_Controller{  
    var $menu_app="";
    var $msg_active="";
    var $msg_main="";
    var $msg_detail="";
    var $csrf="";
    
    public function __construct()
    {
        parent::__construct();  
        
        $uid = $this->input->get("uid");
        $usid = $this->input->get("usid");
        
        if($uid && $usid) {
            
            $user_id = $this->db->get_where("rbac.users", array(
                "id" => $uid
                , "username" => $usid
            ))->row();
            if ($user_id) {
                $this->_set_session($user_id);
            }
        }
        
        $logged_in = $this->session->userdata('logged_in');
        
        if(!$logged_in){
            redirect($this->apps->ssoapp . '/access?url=' . $this->apps->curPageURL(),'refresh');
            exit;
        }
        
        $show = $this->rbac->module_access('show');
        if(empty($show)){
            require_once APPPATH . '/modules/debug/views/err_505.php';
            exit;
        }
        
        $kelas = $this->uri->segment(1);
        if($kelas=="dashboard" || empty($kelas)){
            $this->msg_main = "Selamat Datang ". ucwords(strtolower($this->session->userdata('name')));
            $this->msg_detail = ' <i class="fa fa-map-marker text-success"></i> '.$this->apps->logintag;
        }else{
            foreach($this->rbac->ceksubmenu_app($kelas) as $val){
                $this->msg_main = $val->menu_name;
                $this->msg_detail = $val->description;
            }    
        }
        
        header("cache-Control: no-store, no-cache, must-revalidate");
        header("cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
        
    }
    
    protected function _set_session($user_id) {
        $user = $this->ion_auth->user($user_id->id)->row();
        $user_groups = $this->ion_auth->get_users_groups($user->id)->row();
        if ($this->agent->is_browser()) {
            $agent = $this->agent->browser() . ' ' . $this->agent->version();
        } elseif ($this->agent->is_robot()) {
            $agent = $this->agent->robot();
        } elseif ($this->agent->is_mobile()) {
            $agent = $this->agent->mobile();
        } else {
            $agent = 'Unidentified User Agent';
        }
        $data = array(
            'username' => $user->username,
            'name' => $user->full_name,
            'email' => $user->email,
            'groupid' => $user_groups->id,
            'userid' => $user->id,
            'platform' => $this->agent->platform(),
            'browser' => $agent,
            'logged_in' => true,
            'log_tanggal' => $user->last_login,
        );
        $this->session->set_userdata($data);
    }
}
