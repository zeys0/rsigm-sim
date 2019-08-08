<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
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

class Apps {

    var $name = "RSIGM Sultan Agung";
    var $title = "RSIGM Sultan Agung";
    var $logintitle = "RSIGM Sultan Agung";
    var $logindesc = "Silahkan login untuk mengakses aplikasi";
    var $logintag = "";
    var $release = "Version Beta 1.0.0";
    var $ver = "Version Beta 1.0.0";
    var $modname = "";
    var $moddesc = "";
    var $copyright = "RSIGM Sultan Agung Web Apps";
    var $dept = "ICT - Dept";
    var $statnav = "active";
    var $companyname = "Rumah Sakit Islam Gigi dan Mulut<br>Sultan Agung Semarang";
    var $companyaddr = "Jl. Raya Kaligawe KM.4 Semarang, Jawa Tengah";
    var $companyinfo = "Telp.(024) 6581803, Email : rsigm@unissula.ac.id ";
    var $ssoapp = "";
    var $appid = "";
    var $tmpdir = "";
    var $kd_cabang = "";
    var $kd_div = "";
    var $kepala_administrasi = "";
    var $kepala_cabang = "";
    var $admin_penjualan = "";
    private $ci = "";

    public function __construct() {
        $this->tmpdir = FCPATH . 'apps/cache/';
        $this->ci = & get_instance();
    }

    public function load_pict($location = null) {
        if ($location) {
            header("Content-type: image/jpg");
            $data = fopen($location, 'rb');
            $size = filesize($location);
            $contents = fread($data, $size);
            fclose($data);
            return $contents;
        } else {
            return "No data";
        }
    }

    public function err_code($msg) {
        // return $msg;
        // Customize error code here;
        $param = html_escape(str_replace("\n", "", str_replace('"', "|", $msg)));
        if (strpos($param, 'foreign key constraint fails')) {
            return "Data tidak dapat dihapus karena terelasi dengan data lain <br> Msg : " . substr($param, 0, strpos($param, '(') - 1);
        } elseif (strpos(strtolower($param), 'value violates unique constraint')) {
            return "Data tidak boleh sama <br> Msg : " . $param;
        } elseif (strpos(strtolower($param), 'plicate entry')) {
            return "Data tidak boleh sama <br> Msg : " . $param;
        } else {
            return $param;
        }
    }

    function curPageURL() {
        $pageURL = 'http';
        if (isset($_SERVER["HTTPS"])) {
            if ($_SERVER["HTTPS"] == "on") {
                $pageURL .= "s";
            }
        }
        $pageURL .= "://";
        if ($_SERVER["SERVER_PORT"] != "80") {
            $pageURL .= $_SERVER["SERVER_NAME"] . ":" . $_SERVER["SERVER_PORT"] . $_SERVER["REQUEST_URI"];
        } else {
            $pageURL .= $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
        }
        return $pageURL;
    }

    function curPageAddr() {
        $pageURL = 'http';
        $uri_parts = explode('?', $_SERVER['REQUEST_URI'], 2);
        if (isset($_SERVER["HTTPS"])) {
            if ($_SERVER["HTTPS"] == "on") {
                $pageURL .= "s";
            }
        }
        $pageURL .= "://";
        if ($_SERVER["SERVER_PORT"] != "80") {
            $pageURL .= $_SERVER["SERVER_NAME"] . ":" . $_SERVER["SERVER_PORT"] . $uri_parts[0];
        } else {
            $pageURL .= $_SERVER["SERVER_NAME"] . $uri_parts[0];
        }
        return $pageURL;
    }

    function dateMask($param) {
        if (!empty($param)) {
            $dd = substr($param, 0, 2);
            $mm = substr($param, 2, 2);
            $yyyy = substr($param, 4, 4);
            return $yyyy . '-' . $mm . '-' . $dd;
        } else {
            return false;
        }
    }

    function dateConvert($param) {
        if (!empty($param)) {
            $date_id = explode('-', $param);
            return $date_id[2] . '-' . $date_id[1] . '-' . $date_id[0];
        } else {
            return false;
        }
    }

    function monthConvert($param) {
        if (!empty($param)) {
            $date_id = explode('-', $param);
            return $date_id[1] . '-' . $date_id[0];
        } else {
            return false;
        }
    }

    function generate_token($len = 32) {
        // Array of potential characters, shuffled.
        $chars = array(
            'a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm',
            'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z',
            'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M',
            'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z',
            '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'
        );
        shuffle($chars);
        $num_chars = count($chars) - 1;
        $token = '';
        // Create random token at the specified length.
        for ($i = 0; $i < $len; $i++) {
            $token .= $chars[mt_rand(0, $num_chars)];
        }
        return $token;
    }

}
