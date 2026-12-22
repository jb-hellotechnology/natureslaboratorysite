<?php
	
/*
	ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
*/

	if (!$CurrentUser->has_priv('natures_laboratory.labels')) exit;
    
    $NaturesLaboratoryShopify = new Natures_Laboratory_Shopifys($API); 
    
    $HTML = $API->get('HTML');
    $Form = $API->get('Form');
    
    //$lastImport = $NaturesLaboratoryShopify->lastImport();
    
    if($Form->submitted()){
        //print_r($Form);
        $target_dir = "../../../../../sagedata/";
        $target_file = $target_dir . 'stock.csv';
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
        // Check if image file is a actual image or fake image
        if(isset($_POST["submit"])) {
          $check = getimagesize($_FILES["csv"]["tmp_name"]);
          if($check !== false) {
            $msg = "File is an image - " . $check["mime"] . ".";
            $uploadOk = 1;
          } else {
            $msg = "File is not an image.";
            $uploadOk = 0;
          }
        }
        
        // Allow certain file formats
        if($imageFileType != "csv") {
          $msg = "Sorry, only CSV files are allowed.";
          $uploadOk = 0;
        }
        
        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
          $msg = "Sorry, your file was not uploaded.";
        // if everything is ok, try to upload file
        } else {
          if (move_uploaded_file($_FILES["csv"]["tmp_name"], $target_file)) {
            $msg = "The file ". htmlspecialchars( basename( $_FILES["csv"]["name"])). " has been uploaded.";
          } else {
            $msg = "Sorry, there was an error uploading your file.";
          }
        }
        
	    // Import Stock
	    $NaturesLaboratoryShopify->importStock();
	    $message = $HTML->success_message('CSV successfully imported'); 
	}