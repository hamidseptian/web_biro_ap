<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class M_data extends CI_Model{
    function data($tabel,$number,$offset, $where='', $order=''){
        // $tabel = 'dokumen_publik';?

        if ($order=='') {
        }else{
            $order;

        }
        if ($where=='') {
	        return $query = $this->db->get($tabel,$number,$offset)->result_array();       
        	# code...
        }else{
        	$this->db->where($where);
        	$query = $this->db->get($tabel,$number,$offset)->result_array();
	        return $query;       

        }
    }
 
    function jumlah_data($tabel){
        return $this->db->get($tabel)->num_rows();
    }
}


  
