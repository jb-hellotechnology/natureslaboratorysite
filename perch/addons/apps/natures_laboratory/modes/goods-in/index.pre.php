<?php
/*
	ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL); 
*/   
    if (!$CurrentUser->has_priv('natures_laboratory.goodsin')) exit;
    
    $NaturesLaboratoryGoodsIn = new Natures_Laboratory_Goods_Ins($API); 
    $NaturesLaboratoryGoodsSuppliers = new Natures_Laboratory_Goods_Suppliers($API); 
    $NaturesLaboratoryGoodsStock = new Natures_Laboratory_Goods_Ins($API); 
    
    $HTML = $API->get('HTML');
    $Form = $API->get('Form');
    
    $goodsIn = array();
    $goodsIn = $NaturesLaboratoryGoodsIn->getGoodsIn($_GET['q']);
    
    if($Form->submitted()) {

    	$batches = array();
	    foreach($_POST as $key=>$value){
			if(substr($key, 0, 6)=='batch_'){
				$parts = explode("_", $key);
				array_push($batches, $parts[1]);
			}
		}

		require_once __DIR__.'/../../Natures_Laboratory.goodsin.labels.php';

		$pdf = natlab_goodsin_labels_pdf($NaturesLaboratoryGoodsIn, $batches);

		if($pdf){
			$pdf->Output('F', 'labels.pdf');
			// The time stops the browser showing an earlier copy.
			$message = $HTML->success_message('Labels created. %sClick here%s to download.', '<a href="'.$API->app_path().'/goods-in/labels.pdf?'.time().'" target="_blank">', '</a>');
		}else{
			$message = $HTML->failure_message('No labels to print. Select at least one batch.');
		}

	}
