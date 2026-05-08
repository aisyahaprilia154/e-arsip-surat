<?php 
/**
 * Nota_dinas_masuk Page Controller
 * @category  Controller
 */
class Nota_dinas_masukController extends SecureController{
	/**
     * Load Record Action 
     * $arg1 Field Name
     * $arg2 Field Value 
     * $param $arg1 string
     * $param $arg1 string
     * @return View
     */
	function index($fieldname = null , $fieldvalue = null){
		$db = $this->GetModel();
		$tablename = $this->tablename = 'nota_dinas_masuk';
		$fields = array('id_nota_dinas', 'dari', 'kepada', 'lampiran_disposisi', 'nomor_nota_dinas', 'tanggal_nota_dinas', 'perihal', 'tanggal_terima', 'file_nota_dinas', 'diterima_oleh');
		$limit = $this->get_page_limit(MAX_RECORD_COUNT); // return pagination from BaseModel Class e.g array(5,20)
		if(!empty($this->search)){
			$text = $this->search;
			$db->orWhere('id_nota_dinas',"%$text%",'LIKE');
			$db->orWhere('dari',"%$text%",'LIKE');
			$db->orWhere('kepada',"%$text%",'LIKE');
			$db->orWhere('lampiran_disposisi',"%$text%",'LIKE');
			$db->orWhere('nomor_nota_dinas',"%$text%",'LIKE');
			$db->orWhere('tanggal_nota_dinas',"%$text%",'LIKE');
			$db->orWhere('perihal',"%$text%",'LIKE');
			$db->orWhere('tanggal_terima',"%$text%",'LIKE');
			$db->orWhere('file_nota_dinas',"%$text%",'LIKE');
			$db->orWhere('diterima_oleh',"%$text%",'LIKE');
		}
		if(!empty($this->orderby)){ // when order by request fields (from $_GET param)
			$db->orderBy($this->orderby,$this->ordertype);
		}
		else{
			$db->orderBy('id_nota_dinas', ORDER_TYPE);
		}
		if( !empty($fieldname) ){
			$db->where($fieldname , $fieldvalue);
		}
		//page filter command
		$tc = $db->withTotalCount();
		$records = $db->get($tablename, $limit, $fields);
		$data = new stdClass;
		$data->records = $records;
		$data->record_count = count($records);
		$data->total_records = intval($tc->totalCount);
		if($db->getLastError()){
			$page_error = $db->getLastError();
			$this->view->page_error = $page_error;
		}
		$this->view->page_title ="Nota Dinas Masuk";
		$this->view->render('nota_dinas_masuk/list.php' , $data ,'main_layout.php');
	}
	/**
     * Load csv|json data
     * @return data
     */
	function import_data(){
		if(!empty($_FILES['file'])){
			$finfo = pathinfo($_FILES['file']['name']);
			$ext = strtolower($finfo['extension']);
			if(!in_array($ext , array('csv','json'))){
				set_flash_msg("File format not supported",'danger');
			}
			else{
			$file_path = $_FILES['file']['tmp_name'];
				if(!empty($file_path)){
					$db = $this->GetModel();
					$tablename = $this->tablename = 'nota_dinas_masuk';
					if($ext == 'csv'){
						$options = array('table' => $tablename, 'fields' => '', 'delimiter' => ',', 'quote' => '"');
						$data = $db->loadCsvData( $file_path , $options , false );
					}
					else{
						$data = $db->loadJsonData( $file_path, $tablename , false );
					}
					if($db->getLastError()){
						set_flash_msg($db->getLastError(),'danger');
					}
					else{
						set_flash_msg("Data imported successfully",'success');
					}
				}
				else{
					set_flash_msg("Error uploading file",'success');
				}
			}
		}
		else{
			set_flash_msg("No file selected for upload",'warning');
		}
		$list_page = (!empty($_POST['redirect']) ? $_POST['redirect'] : 'nota_dinas_masuk/list');
		redirect_to_page($list_page);
	}
	/**
     * View Record Action 
     * @return View
     */
	function view( $rec_id = null , $value = null){
		$db = $this->GetModel();
		$this->rec_id = $rec_id;
		$tablename = $this->tablename = 'nota_dinas_masuk';
		$fields = array('id_nota_dinas', 'dari', 'kepada', 'nomor_nota_dinas', 'tanggal_nota_dinas', 'perihal', 'tanggal_terima', 'file_nota_dinas', 'diterima_oleh', 'lampiran_disposisi');
		if( !empty($value) ){
			$db->where($rec_id, urldecode($value));
		}
		else{
			$db->where('id_nota_dinas' , $rec_id);
		}
		$record = $db->getOne($tablename, $fields );
		if(!empty($record)){
			$this->view->page_title ="View  Nota Dinas Masuk";
			$this->view->render('nota_dinas_masuk/view.php' , $record ,'main_layout.php');
		}
		else{
			$page_error = null;
			if($db->getLastError()){
				$page_error = $db->getLastError();
			}
			else{
				$page_error = "No record found";
			}
			$this->view->page_error = $page_error;
			$this->view->render('nota_dinas_masuk/view.php' , $record , 'main_layout.php');
		}
	}
	/**
     * Add New Record Action 
     * If Not $_POST Request, Display Add Record Form View
     * @return View
     */
	function add(){
		if(is_post_request()){
			Csrf :: cross_check();
			$db = $this->GetModel();
			$tablename = $this->tablename = 'nota_dinas_masuk';
			$fields = $this->fields = array('dari','kepada','lampiran_disposisi','nomor_nota_dinas','tanggal_nota_dinas','perihal','tanggal_terima','file_nota_dinas','diterima_oleh'); //insert fields
			$postdata = $this->transform_request_data($_POST);
			$this->rules_array = array(
				'dari' => 'required',
				'kepada' => 'required',
				'lampiran_disposisi' => 'required',
				'nomor_nota_dinas' => 'required',
				'tanggal_nota_dinas' => 'required',
				'perihal' => 'required',
				'tanggal_terima' => 'required',
				'file_nota_dinas' => 'required',
				'diterima_oleh' => 'required',
			);
			$this->sanitize_array = array(
				'dari' => 'sanitize_string',
				'kepada' => 'sanitize_string',
				'lampiran_disposisi' => 'sanitize_string',
				'nomor_nota_dinas' => 'sanitize_string',
				'tanggal_nota_dinas' => 'sanitize_string',
				'perihal' => 'sanitize_string',
				'tanggal_terima' => 'sanitize_string',
				'file_nota_dinas' => 'sanitize_string',
				'diterima_oleh' => 'sanitize_string',
			);
			$modeldata = $this -> modeldata = $this->validate_form($postdata);
			if(empty($this->view->page_error)){
				$rec_id = $this->rec_id = $db->insert($tablename, $modeldata);
				if(!empty($rec_id)){
					set_flash_msg('','');
					redirect_to_page("nota_dinas_masuk");
					return;
				}
				else{
					$page_error = null;
					if($db->getLastError()){
						$page_error = $db->getLastError();
					}
					else{
						$page_error = "Error inserting record";
					}
					$this->view->page_error[] = $page_error;
				}
			}
		}
		$this->view->page_title ="Add New Nota Dinas Masuk";
		$this->view->render('nota_dinas_masuk/add.php' ,null,'main_layout.php');
	}
	/**
     * Edit Record Action 
     * If Not $_POST Request, Display Edit Record Form View
     * @return View
     */
	function edit($rec_id = null){
		$db = $this->GetModel();
		$this->rec_id = $rec_id;
		$tablename = $this->tablename = 'nota_dinas_masuk';
		$fields = $this->fields = array('id_nota_dinas','dari','kepada','lampiran_disposisi','nomor_nota_dinas','tanggal_nota_dinas','perihal','tanggal_terima','file_nota_dinas','diterima_oleh'); //editable fields
		if(is_post_request()){
			Csrf :: cross_check();
			$postdata = $this->transform_request_data($_POST);
			$this->rules_array = array(
				'dari' => 'required',
				'kepada' => 'required',
				'lampiran_disposisi' => 'required',
				'nomor_nota_dinas' => 'required',
				'tanggal_nota_dinas' => 'required',
				'perihal' => 'required',
				'tanggal_terima' => 'required',
				'file_nota_dinas' => 'required',
				'diterima_oleh' => 'required',
			);
			$this->sanitize_array = array(
				'dari' => 'sanitize_string',
				'kepada' => 'sanitize_string',
				'lampiran_disposisi' => 'sanitize_string',
				'nomor_nota_dinas' => 'sanitize_string',
				'tanggal_nota_dinas' => 'sanitize_string',
				'perihal' => 'sanitize_string',
				'tanggal_terima' => 'sanitize_string',
				'file_nota_dinas' => 'sanitize_string',
				'diterima_oleh' => 'sanitize_string',
			);
			$modeldata = $this -> modeldata = $this->validate_form($postdata);
			if(empty($this->view->page_error)){
				$db->where('id_nota_dinas' , $rec_id);
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount();
				if($bool && $numRows){
					set_flash_msg('','');
					redirect_to_page("nota_dinas_masuk");
					return;
				}
				else{
					$page_error = null;
					if($db->getLastError()){
						$page_error = $db->getLastError();
					}
					elseif(!$numRows){
						$page_error = "No record updated";
					}
					else{
						$page_error = "No record found";
					}
					$this->view->page_error[] = $page_error;
				}
			}
		}
		$db->where('id_nota_dinas' , $rec_id);
		$data = $db->getOne($tablename, $fields);
		$this->view->page_title ="Edit  Nota Dinas Masuk";
		if(!empty($data)){
			$this->view->render('nota_dinas_masuk/edit.php' , $data, 'main_layout.php');
		}
		else{
			if($db->getLastError()){
				$this->view->page_error[] = $db->getLastError();
			}
			else{
				$this->view->page_error[] = "No record found";
			}
			$this->view->render('nota_dinas_masuk/edit.php' , $data , 'main_layout.php');
		}
	}
	/**
     * Edit single field Action 
     * Return record id
     * @return View
     */
	function editfield($rec_id = null){
		$db = $this->GetModel();
		$this->rec_id = $rec_id;
		$tablename = $this->tablename = 'nota_dinas_masuk';
		$fields = $this->fields = array('id_nota_dinas','dari','kepada','lampiran_disposisi','nomor_nota_dinas','tanggal_nota_dinas','perihal','tanggal_terima','file_nota_dinas','diterima_oleh'); //editable fields
		if(is_post_request()){
			Csrf :: cross_check();
			$postdata = array();
			if(isset($_POST['name']) && isset($_POST['value'])){
				$fieldname = $_POST['name'];
				$fieldvalue = $_POST['value'];
				$postdata[$fieldname] = $fieldvalue;
				$postdata = $this->transform_request_data($postdata);
			}
			else{
				$this->view->page_error = "invalid post data";
			}
			$this->rules_array = array(
				'dari' => 'required',
				'kepada' => 'required',
				'lampiran_disposisi' => 'required',
				'nomor_nota_dinas' => 'required',
				'tanggal_nota_dinas' => 'required',
				'perihal' => 'required',
				'tanggal_terima' => 'required',
				'file_nota_dinas' => 'required',
				'diterima_oleh' => 'required',
			);
			$this->sanitize_array = array(
				'dari' => 'sanitize_string',
				'kepada' => 'sanitize_string',
				'lampiran_disposisi' => 'sanitize_string',
				'nomor_nota_dinas' => 'sanitize_string',
				'tanggal_nota_dinas' => 'sanitize_string',
				'perihal' => 'sanitize_string',
				'tanggal_terima' => 'sanitize_string',
				'file_nota_dinas' => 'sanitize_string',
				'diterima_oleh' => 'sanitize_string',
			);
			$modeldata = $this -> modeldata = $this->validate_form($postdata, true);
			if(empty($this->view->page_error)){
				$db->where('id_nota_dinas' , $rec_id);
				try{
					$bool = $db->update($tablename, $modeldata);
					$numRows = $db->getRowCount();
					if($bool && $numRows){
						render_json(
							array(
								'num_rows' =>$numRows,
								'rec_id' =>$rec_id,
							)
						);
					}
					else{
						$page_error = null;
						if($db->getLastError()){
							$page_error = $db->getLastError();
						}
						elseif(!$numRows){
							$page_error = "No record updated";
						}
						else{
							$page_error = "No record found";
						}
						render_error($page_error);
					}
				}
				catch(Exception $e){
					render_error($e->getMessage());
				}
			}
			else{
				render_error($this->view->page_error);
			}
		}
		else{
			render_error("Request type not accepted");
		}
	}
	/**
     * Delete Record Action 
     * @return View
     */
	function delete( $rec_ids = null ){
		Csrf :: cross_check();
		$db = $this->GetModel();
		$this->rec_id = $rec_ids;
		$tablename = $this->tablename = 'nota_dinas_masuk';
		//split record id separated by comma into array
		$arr_id = explode(',', $rec_ids);
		//set query conditions for all records that will be deleted
		foreach($arr_id as $rec_id){
			$db->where('id_nota_dinas' , $rec_id,"=",'OR');
		}
		$bool = $db->delete($tablename);
		if($bool){
			set_flash_msg('','');
		}
		else{
			$page_error = "";
			if($db->getLastError()){
				$page_error = $db->getLastError();
			}
			else{
				$page_error = "Error deleting the record. please make sure that the record exit";
			}
			set_flash_msg($page_error,'danger');
		}
		redirect_to_page("nota_dinas_masuk");
	}
}
