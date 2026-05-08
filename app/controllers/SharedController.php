<?php 

/**
 * SharedController Controller
 * @category  Controller / Model
 */
class SharedController extends BaseController{
	
	/**
     * surat_masuk_disposisi1_option_list Model Action
     * @return array
     */
	function surat_masuk_disposisi1_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT disposisi AS value,disposisi AS label FROM disposisi";
		$arr = $db->rawQuery($sqltext);
		return $arr;
	}

	/**
     * surat_masuk_kategori_option_list Model Action
     * @return array
     */
	function surat_masuk_kategori_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT kategori AS value,kategori AS label FROM kategori";
		$arr = $db->rawQuery($sqltext);
		return $arr;
	}

	/**
     * user_username_value_exist Model Action
     * @return array
     */
	function user_username_value_exist($val){
		$db = $this->GetModel();
		$db->where('username', $val);
		$exist = $db->has('user');
		return $exist;
	}

}
