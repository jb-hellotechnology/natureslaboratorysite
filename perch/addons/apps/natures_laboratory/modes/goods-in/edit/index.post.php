 <?php
    echo $HTML->side_panel_start();
    
    echo $HTML->side_panel_end();
    
    echo $HTML->title_panel([
    'heading' => 'Goods In > Edit',
    'button'  => [
            'text' => $Lang->get('Print Labels'),
            'link' => $API->app_nav().'/goods-in/edit/?print=1&id='.$_GET['id'],
            'icon' => 'core/plus',
        ],
    ], $CurrentUser);

    $Smartbar = new PerchSmartbar($CurrentUser, $HTML, $Lang);

	$Smartbar->add_item([
	    'active' => true,
	    'title' => 'Goods In',
	    'link'  => $API->app_nav().'/goods-in/',
	]);
	
/*
	$Smartbar->add_item([
	    'active' => false,
	    'title' => 'Stock',
	    'link'  => $API->app_nav().'/goods-in/stock/',
	]);
*/
	
	$Smartbar->add_item([
	    'active' => false,
	    'title' => 'Suppliers',
	    'link'  => $API->app_nav().'/goods-in/suppliers/',
	]);
	
	echo $Smartbar->render();

    echo $HTML->main_panel_start();
    
    if (isset($message)){ 
	    
	    echo $message;
	    
	}else{
		
		echo $Form->form_start();
		
		echo "<h2>Batch: ".$details['ourBatch']."</h2>";

		echo $Form->hidden('staff',$_SESSION['userID']);
		$stockList[] = array('label'=>'Please Select', 'value'=>0);
		foreach($stock as $Stock){
			$stockList[] = array('label'=>$Stock['STOCK_CODE']." | ".$Stock['DESCRIPTION'], 'value'=>$Stock['STOCK_CODE']);
		}
		// Keep a code that has since left the stock list, so saving doesn't blank it.
		if($details['productCode'] && !in_array($details['productCode'], array_column($stockList, 'value'))){
			$stockList[] = array('label'=>$details['productCode']." | ".$details['productDescription'], 'value'=>$details['productCode']);
		}
		echo $Form->select_field("productCode","Product Code",$stockList,$details['productCode']);
		
		echo $Form->date_field("dateIn","Date In",$details['dateIn']);
		
		$supplierList[] = array('label'=>'Please Select', 'value'=>0);
		foreach($supplier as $Supplier){
			$supplierList[] = array('label'=>$Supplier->name(), 'value'=>$Supplier->natures_laboratory_goods_suppliersID());
		}
		echo $Form->select_field("supplier","Supplier",$supplierList,$details['supplier']);
		
		$countryList[] = array('label'=>'Please Select', 'value'=>0);
		foreach($country as $Country){
			$countryList[] = array('label'=>$Country->country(), 'value'=>$Country->country());
		}
		if($details['countryOfOrigin'] && !in_array($details['countryOfOrigin'], array_column($countryList, 'value'))){
			$countryList[] = array('label'=>$details['countryOfOrigin'], 'value'=>$details['countryOfOrigin']);
		}
		echo $Form->select_field("countryOfOrigin","Country Of Origin",$countryList,$details['countryOfOrigin']);
		
		echo $Form->text_field("qty","Quantity",$details['qty']);
		
		$units[] = array('label'=>"KG", 'value'=>'KG');
		$units[] = array('label'=>"G", 'value'=>'G');
		$units[] = array('label'=>"L", 'value'=>'L');
		$units[] = array('label'=>"ML", 'value'=>'ML');
		$units[] = array('label'=>"1000 CAPSULES", 'value'=>'1000 CAPSULES');
		$units[] = array('label'=>"Units", 'value'=>'Units');
		echo $Form->select_field('unit','Unit',$units,$details['unit']);
		
		echo $Form->text_field("bags","Bags",$details['bags']);
		
		echo $Form->text_field("bagsList","Bags List (Comma Seperated, like 10,3,5)",$details['bagsList']);
		
		echo $Form->text_field("suppliersBatch","Supplier's Batch",$details['suppliersBatch']);
		
		echo $Form->date_field("bbe","BBE",$details['bbe']);
		if($details['bbe']=='1970-01-01'){
			echo $Form->checkbox_field("noBBE","No BBE",'skip','skip');
		}else{
			echo $Form->checkbox_field("noBBE","No BBE",'skip','');
		}
		
		echo $Form->checkbox_field("noCOA","COA Not Required",'TRUE',$details['noCOA']);
		
		$qa[] = array('label'=>"No", 'value'=>'FALSE');
		$qa[] = array('label'=>"Yes", 'value'=>'TRUE');
		$qa[] = array('label'=>"Not Required", 'value'=>'NOT REQUIRED');
		$qa[] = array('label'=>"Rejected", 'value'=>'Rejected');
		$qa[] = array('label'=>"Quarantine", 'value'=>'Quarantine');
		echo $Form->select_field('qa','QA Check',$qa,$details['qa']);
		
		echo $Form->text_field("notes","Notes",$details['notes']);
		    
		echo $Form->submit_field('btnSubmit', 'Update Goods In', $API->app_path());
		
		echo $Form->form_end();
	
	}

    echo $HTML->main_panel_end();