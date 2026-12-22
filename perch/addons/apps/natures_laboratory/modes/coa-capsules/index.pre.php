<?php
/*
	ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
*/
	if (!$CurrentUser->has_priv('natures_laboratory.coa')) exit;
    
    $NaturesLaboratoryCOA = new Natures_Laboratory_COA_Capsules($API);
    $NaturesLaboratoryCOASpec = new Natures_Laboratory_COA_Capsules_Specs($API);
    $NaturesLaboratoryHerbSpec = new Natures_Laboratory_COA_Specs($API);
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
    	
    	$specDetails = $NaturesLaboratoryCOASpec->byCode($details['spec']);
    	
    	require_once __DIR__.'/../../Natures_Laboratory.coa.capsules.pdf.php';

		$pdf = natlab_coa_capsules_pdf($details, $specDetails, $NaturesLaboratoryHerbSpec);
		$pdf->Output('D',"Natures Laboratory COA - $details[ourBatch].pdf");
		exit();
		
    }