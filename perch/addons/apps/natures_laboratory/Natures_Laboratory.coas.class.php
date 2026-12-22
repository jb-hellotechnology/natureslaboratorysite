<?php

require_once __DIR__.'/Natures_Laboratory.coa.search.php';

class Natures_Laboratory_COAs extends PerchAPI_Factory
{
    use Natures_Laboratory_COA_Search;

    protected $table     = 'natures_laboratory_coa';
	protected $pk        = 'natures_laboratory_coaID';
	protected $singular_classname = 'Natures_Laboratory_COA';
	
	protected $default_sort_column = 'natures_laboratory_coaID';
	
	public $static_fields = array('natures_laboratory_coaID,','staff','productCode','productDescription','dateIn','supplier','qty','suppliersBatch','ourBatch','bbe','qa','goods_inDynamicFields');	
	
	public function getCOAs($q){

		$data = $this->searchCOAs($q, 'perch3_natures_laboratory_coa', 'productCode', 'perch3_natures_laboratory_coa_spec', true);
		return $this->addProductNames($data);

	}

	// Fill in the name for the list: Sage stock first, then the spec, then goods in.
	private function addProductNames($rows){
		if(!$rows) return $rows;

		$codes = $this->sqlList(array_column($rows, 'productCode'));
		$batches = $this->sqlList(array_column($rows, 'ourBatch'));

		$lookup = function($sql){
			$found = $this->db->get_rows($sql);
			return array_column($found ? $found : array(), 'name', 'k');
		};

		$stock = $lookup('SELECT STOCK_CODE AS k, DESCRIPTION AS name FROM perch3_natureslaboratory_stock WHERE STOCK_CODE IN ('.$codes.')');
		$specs = $lookup('SELECT productCode AS k, commonName AS name FROM perch3_natures_laboratory_coa_spec WHERE productCode IN ('.$codes.')');
		$goods = $lookup('SELECT ourBatch AS k, productDescription AS name FROM perch3_natures_laboratory_goods_in WHERE ourBatch IN ('.$batches.')');

		foreach($rows as &$row){
			$code = $row['productCode'];
			$batch = $row['ourBatch'];
			if(!empty($stock[$code])){
				$row['DESCRIPTION'] = $stock[$code];
			}elseif(!empty($specs[$code])){
				$row['DESCRIPTION'] = $specs[$code];
			}else{
				$row['DESCRIPTION'] = isset($goods[$batch]) ? $goods[$batch] : '';
			}
		}
		unset($row);

		return $rows;
	}

	public function updateCOAs(){
		$sql = 'SELECT * FROM perch3_natures_laboratory_coa WHERE dateEntered>="'.$date.'" ORDER BY natures_laboratory_coaID DESC';
		$data = $this->db->get_rows($sql);
		foreach($data as $item){
			$date = $item['dateEntered'];
			$dates = explode("/",$date);
			$newDate = "$dates[2]-$dates[1]-$dates[0]";
			$sql = 'UPDATE perch3_natures_laboratory_coa SET dateEntered="'.$newDate.'" WHERE natures_laboratory_coaID='.$item['natures_laboratory_coaID'];
			echo $sql;
			$update = $this->db->execute($sql);
		}
	}
	
	public function byBatch($batch){
		
		$sql = 'SELECT * FROM perch3_natures_laboratory_coa WHERE ourBatch='.$this->db->pdb((string)$batch);
		$data = $this->db->get_row($sql);
		return $data;
		
	}
	
	public function storageConditions($area, $time){
		$timestamp = date("Y-m-d H:i:s", mktime(date('H'), date('i'), date('s'), date('m'), date('d')-$time, date('Y')));
		$sql = "SELECT CAST(AVG(temperature) AS DECIMAL(10)) AS temperature, CAST(AVG(humidity) AS DECIMAL(10)) AS humidity FROM perch3_natures_laboratory_environment WHERE location='".$area."' AND timeStamp>'$timestamp'";
		$data = $this->db->get_row($sql);
		echo "$data[temperature]&deg;C $data[humidity]%";
	}
	
	public function downloadEnvData($date){
		$sql = "SELECT * FROM perch3_natures_laboratory_environment WHERE LEFT (timeStamp,7)='$date'";
		$data = $this->db->get_rows($sql);
		
		header('Content-Type: text/csv; charset=utf-8');
		header('Content-Disposition: attachment; filename=csv_export.csv');
		
		$header_args = array( 'timestamp', 'Location', 'Temperature', 'Humidity' );
		ob_end_clean();
		$output = fopen( 'php://output', 'w' );
		fputcsv( $output, $header_args );
		foreach($data as $data_item){
		    fputcsv( $output, array($data_item['timeStamp'], $data_item['location'], $data_item['temperature'], $data_item['humidity']) );
		}
		fclose( $output );
		exit;
	}
	
}