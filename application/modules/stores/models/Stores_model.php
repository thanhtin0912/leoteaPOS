<?php
class Stores_model extends CI_Model {
	private $module = 'stores';
	private $table = 'stores';
	private $table_common = 'common';
	private $table_pro = 'products';
	private $table_inven = 'inventory';
	private $table_quo = 'quote';

	function getsearchContent($limit,$page){
		$this->db->select('*');
		$this->db->limit($limit,$page);
		$this->db->order_by('delete','ASC');
		$this->db->order_by($this->input->post('func_order_by'),$this->input->post('order_by'));
		if($this->input->post('title')!=''){
			$this->db->like('name', $this->input->post('title'));
		}

		if($this->input->post('status')!= 2){
			$this->db->where('status', $this->input->post('status'));
		}
		if($this->input->post('showData') != 2) {
			$this->db->where('delete', $this->input->post('showData'));
		}
		
		$this->db->from(PREFIX.$this->table);
		$query = $this->db->get();

		if($query->result()){
			return $query->result();
		}else{
			return false;
		}
	}
	
	function getTotalsearchContent(){
		$this->db->select('*');
		if($this->input->post('title')!=''){
			$this->db->like('name', $this->input->post('title'));
		}
		if($this->input->post('status')!= 2){
			$this->db->where('status', $this->input->post('status'));
		}
		if($this->input->post('showData') != 2) {
			$this->db->where('delete', $this->input->post('showData'));
		}
		
		$this->db->from(PREFIX.$this->table);
		$query = $this->db->count_all_results();

		if($query > 0){
			return $query;
		}else{
			return false;
		}
	}
	
	function getDetailManagement($id){
		$this->db->select('*');
		$this->db->where('id',$id);
		$query = $this->db->get(PREFIX.$this->table);
		if($query->result()){
			return $query->result();
		}else{
			return false;
		}
	}
	
	function saveManagement($fileName=''){
		if($this->input->post('hiddenIdAdmincp')==0){
			$data = array(
				'name'=> trim($this->input->post('nameAdmincp', true)),
				'slug'=> trim($this->input->post('slugAdmincp', true)),
				'content'=> trim($this->input->post('contentAdmincp', true)),
				'order'=> trim($this->input->post('orderAdmincp', true)),
				'address'=> trim($this->input->post('addressAdmincp', true)),
				'code'=> trim($this->input->post('codeAdmincp', true)),
				'condition'=> trim($this->input->post('conditionAdmincp', true)),
				'shippingfee'=> trim($this->input->post('shippingfeeAdmincp', true)),
				'bank_number'=> trim($this->input->post('bank_numberAdmincp', true)),
				'bank_name'=> trim($this->input->post('bank_nameAdmincp', true)),
				'bank_code'=> trim($this->input->post('bank_codeAdmincp', true)),
				'bank_branch'=> trim($this->input->post('bank_branchAdmincp', true)),
				'status'=> $this->input->post('statusAdmincp'),
				'created'=> date('Y-m-d H:i:s',time()),
			);
			if($this->db->insert(PREFIX.$this->table,$data)){
				$storeId = $this->db->insert_id();
				modules::run('admincp/saveLog',$this->module,$this->db->insert_id(),'Add new','Add new');
				$products = $this->getAllProduct();
				foreach ($products as $key => $p) {
					$newData = array(
						'productId'=> $p->id,
						'storeId'=> $storeId,
						'value'=> 0,
						'created'=> date('Y-m-d H:i:s',time()),
					);
					$this->db->insert(PREFIX.$this->table_inven,$newData);
					$this->db->insert(PREFIX.$this->table_quo,$newData);
				}

				return true;
			}
		}else{
			$result = $this->getDetailManagement($this->input->post('hiddenIdAdmincp'));
			$data = array(
				'name'=> trim($this->input->post('nameAdmincp', true)),
				'slug'=> trim($this->input->post('slugAdmincp', true)),
				'content'=> trim($this->input->post('contentAdmincp', true)),
				'order'=> trim($this->input->post('orderAdmincp', true)),
				'code'=> trim($this->input->post('codeAdmincp', true)),
				'address'=> trim($this->input->post('addressAdmincp', true)),
				'condition'=> trim($this->input->post('conditionAdmincp', true)),
				'shippingfee'=> trim($this->input->post('shippingfeeAdmincp', true)),
				'bank_number'=> trim($this->input->post('bank_numberAdmincp', true)),
				'bank_name'=> trim($this->input->post('bank_nameAdmincp', true)),
				'bank_code'=> trim($this->input->post('bank_codeAdmincp', true)),
				'bank_branch'=> trim($this->input->post('bank_branchAdmincp', true)),
				'status'=> $this->input->post('statusAdmincp'),
			);
			modules::run('admincp/saveLog',$this->module,$this->input->post('hiddenIdAdmincp'),'','Update',$result,$data);
			$this->db->where('id',$this->input->post('hiddenIdAdmincp'));
			if($this->db->update(PREFIX.$this->table,$data)){
				return true;
			}
		}
		return false;
	}
	
	/*----------------------FRONTEND----------------------*/
	function getData(){
		$this->db->select('*');
		$this->db->where('status',1);
		$this->db->order_by('order','DESC');
		$query = $this->db->get(PREFIX.$this->table);

		if($query->result()){
			return $query->result();
		}else{
			return false;
		}
	}

	function getAllProduct(){
		$this->db->select('*');
		$this->db->where('status',1);
		$this->db->where('delete',0);
		$query = $this->db->get(PREFIX.$this->table_pro);

		if($query->result()){
			return $query->result();
		}else{
			return false;
		}
	}

	function getDataToSelect(){
		$this->db->select('*');
		$this->db->where('status',1);
		$query = $this->db->get(PREFIX.$this->table);
		if($query->result()){
			return $query->result();
		}else{
			return false;
		}
	}

	function getDataAll(){
		$this->db->select('1');
		$query = $this->db->count_all_results(PREFIX.$this->table);
		if($query>0){
			return $query;
		}
		else{
			return 0;
		}
	}
	function getDataPublish(){
		$this->db->select('1');
		
		$this->db->where('delete',0);
		$query = $this->db->count_all_results(PREFIX.$this->table);

		if($query>0){
			return $query;
		}
		else{
			return 0;
		}
	}

	function checkName($name,$id=0){
		$this->db->select('id');
		$this->db->where('name',$name);
		
		if($id!=0){
			$this->db->where_not_in('id',array($id));
		}
		$this->db->limit(1);
		$query = $this->db->get(PREFIX.$this->table);

		if($query->result()){
			return true;
		}else{
			return false;
		}
	}
	
	function checkSlug($slug,$id=0){
		$this->db->select('id');
		$this->db->where('slug',$slug);
		
		if($id!=0){
			$this->db->where_not_in('id',array($id));
		}
		$this->db->limit(1);
		$query = $this->db->get(PREFIX.$this->table);

		if($query->result()){
			return true;
		}else{
			return false;
		}
	}

	function getDataCommonCode($type){
		$this->db->select('n.*');
		$this->db->where('c.code',$type);
		$this->db->where('n.status',1);
		$this->db->where('n.delete',0);
		$this->db->from(PREFIX.$this->table." n");
		$this->db->join(PREFIX.$this->table_common." c", 'c.id = n.commonId', "left");
		$query = $this->db->get();

		if($query->result()){
			return $query->result();
		}else{
			return false;
		}
	}
	
	/*--------------------END FRONTEND--------------------*/
}