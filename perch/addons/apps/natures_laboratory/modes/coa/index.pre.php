<?php
	
	if (!$CurrentUser->has_priv('natures_laboratory.coa')) exit;
    
    $NaturesLaboratoryCOA = new Natures_Laboratory_COAs($API);
    $NaturesLaboratoryCOASpec = new Natures_Laboratory_COA_Specs($API);
    $NaturesLaboratoryGoodsIn = new Natures_Laboratory_Goods_Ins($API);
    
    $HTML = $API->get('HTML');
    $Form = $API->get('Form');
    
    $coa = array();
    $coa = $NaturesLaboratoryCOA->getCOAs($_GET['q']);
    
    if($Form->submitted()){
	   	$postvars = array('coa');	   
    	$data = $Form->receive($postvars);   
    	$coa = $data['coa'];
    	
    	$coaData = $NaturesLaboratoryCOA->find($coa,true);
    	$details = $coaData->to_array();
    	
    	$specDetails = $NaturesLaboratoryCOASpec->byCode($details['productCode']);
    	
    	$batch = $NaturesLaboratoryGoodsIn->getBatchData($details['ourBatch']);
    	
    	require_once __DIR__.'/../../Natures_Laboratory.coa.pdf.php';

		$pdf = natlab_coa_pdf($details, $specDetails, $batch);
		$pdf->Output('D',"Natures Laboratory COA - $specDetails[commonName].pdf");
		exit();
		
    }