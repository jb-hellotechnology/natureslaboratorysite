<?php

// Search shared by the four certificate of analysis (COA) list pages.
// A search term can be part of a product code, a batch number or a product name,
// and every match is returned whatever its age.
trait Natures_Laboratory_COA_Search
{
	// $table       COA table to search
	// $codeColumn  column on that table holding the product code
	// $specTable   spec table that holds product names for those codes
	// $useGoodsIn  also match the product name recorded on goods in for the batch
	// $specJson    spec column holding a JSON "commonname" to match as well
	protected function searchCOAs($q, $table, $codeColumn, $specTable, $useGoodsIn=false, $specJson=null)
	{
		$q = is_string($q) ? trim($q) : '';
		$sql = 'SELECT * FROM '.$table;

		if($q!==''){
			$term = $this->db->pdb($q);
			$where = array('LOCATE('.$term.', '.$codeColumn.')>0', 'LOCATE('.$term.', ourBatch)>0');

			// Product codes whose name matches, from the Sage stock list or the spec.
			// Looked up separately so a COA is never hidden just because its code has left Sage.
			$codes = array_merge(
				$this->searchValues('SELECT STOCK_CODE AS v FROM perch3_natureslaboratory_stock WHERE '.$this->allWords($q, 'DESCRIPTION')),
				$this->searchValues('SELECT productCode AS v FROM '.$specTable.' WHERE '.$this->allWords($q, 'commonName').' OR '.$this->allWords($q, 'biologicalSource'))
			);

			if($specJson){
				$specs = $this->db->get_rows('SELECT productCode, '.$specJson.' AS v FROM '.$specTable);
				foreach($specs ? $specs : array() as $spec){
					$fields = json_decode((string)$spec['v'], true);
					if(isset($fields['commonname']) && $this->hasAllWords($fields['commonname'], $q)){
						$codes[] = $spec['productCode'];
					}
				}
			}

			if($codes){
				$where[] = $codeColumn.' IN ('.$this->sqlList($codes).')';
			}

			if($useGoodsIn){
				$batches = $this->searchValues('SELECT ourBatch AS v FROM perch3_natures_laboratory_goods_in WHERE '.$this->allWords($q, 'productDescription'));
				if($batches){
					$where[] = 'ourBatch IN ('.$this->sqlList($batches).')';
				}
			}

			$sql .= ' WHERE '.implode(' OR ', $where);
		}

		$sql .= ' ORDER BY '.$this->pk.' DESC';

		// With no search term, just show the latest certificates.
		if($q===''){
			$sql .= ' LIMIT 20';
		}

		$rows = $this->db->get_rows($sql);
		return $rows ? $rows : array();
	}

	// Every word must appear, in any order, so "nettle tincture" finds "Nettle 1:3 Tincture".
	private function allWords($q, $column)
	{
		$conditions = array();
		foreach(preg_split('/\s+/', $q) as $word){
			$conditions[] = 'LOCATE('.$this->db->pdb($word).', '.$column.')>0';
		}
		return '('.implode(' AND ', $conditions).')';
	}

	private function hasAllWords($text, $q)
	{
		foreach(preg_split('/\s+/', $q) as $word){
			if(stripos($text, $word)===false) return false;
		}
		return true;
	}

	// The non-empty, unique values of column "v" from a query.
	protected function searchValues($sql)
	{
		$rows = $this->db->get_rows($sql);
		$values = array_column($rows ? $rows : array(), 'v');
		return array_values(array_unique(array_filter($values, 'strlen')));
	}

	protected function sqlList($values)
	{
		$quoted = array();
		foreach(array_unique($values) as $value){
			$quoted[] = $this->db->pdb((string)$value);
		}
		return implode(',', $quoted);
	}
}
