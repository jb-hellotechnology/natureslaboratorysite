<?php

require_once __DIR__.'/Natures_Laboratory.coa.search.php';

class Natures_Laboratory_COA_Oils extends PerchAPI_Factory
{
    use Natures_Laboratory_COA_Search;

    protected $table     = 'natures_laboratory_coa_oils';
	protected $pk        = 'natures_laboratory_coa_oilsID';
	protected $singular_classname = 'Natures_Laboratory_COA_Oil';
	
	protected $default_sort_column = 'natures_laboratory_coa_oilID';
	
	public $static_fields = array('natures_laboratory_coa_productID','spec','dateEntered','ourBatch','countryOfOrigin','colour','odour','appearance','specificGravity','refractiveIndex', 'opticalRotation', 'natures_laboratory_coa_productDynamicFields');	
	
	public function getCOAs($q){

		return $this->searchCOAs($q, 'perch3_natures_laboratory_coa_oils', 'spec', 'perch3_natures_laboratory_coa_oils_spec', true);

	}

	public function updateCOAs(){
		$sql = 'SELECT * FROM perch3_natures_laboratory_coa_oils WHERE dateEntered>="'.$date.'" ORDER BY natures_laboratory_coa_oilID DESC';
		$data = $this->db->get_rows($sql);
		foreach($data as $item){
			$date = $item['dateEntered'];
			$dates = explode("/",$date);
			$newDate = "$dates[2]-$dates[1]-$dates[0]";
			$sql = 'UPDATE perch3_natures_laboratory_coa_oils SET dateEntered="'.$newDate.'" WHERE natures_laboratory_coa_oilID='.$item['natures_laboratory_coaID'];
			echo $sql;
			$update = $this->db->execute($sql);
		}
	}
	
	public function byBatch($batch){
		
		$sql = 'SELECT * FROM perch3_natures_laboratory_coa_oils WHERE ourBatch='.$this->db->pdb((string)$batch);
		$data = $this->db->get_row($sql);
		return $data;
		
	}
	
}