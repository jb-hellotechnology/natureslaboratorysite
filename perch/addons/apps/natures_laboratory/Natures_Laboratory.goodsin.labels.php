<?php

// Goods in labels. Images are built from the current goods in record, so edits
// show up the next time labels are printed.

require_once __DIR__.'/fpdf/fpdf.php';
require_once __DIR__.'/phpqrcode/qrlib.php';

// Creates the label images (one per bag plus a sample) in goods-in/pngs/<id>/.
// $goodsIn is a Natures_Laboratory_Goods_Ins, $record a goods in database row.
// Returns false, leaving any existing images alone, if the product code is no longer in stock.
function natlab_goodsin_label_images($goodsIn, array $record)
{
	$product = $goodsIn->getByCode($record['productCode']);
	if(!$product) return false;

	$types = array(
		'1'=>'Unclassified', '2'=>'Tincture', '4'=>'Fluid Extract', '5'=>'Cut Herb', '6'=>'Whole Herb',
		'7'=>'Powder', '8'=>'Capsule', '9'=>'Chinese Herb', '10'=>'BeeVital', '11'=>'Cream',
		'12'=>'Essential Oil', '13'=>'Fixed Oil', '14'=>'Packaging', '15'=>'Gums', '16'=>'Misc',
		'17'=>'Detox', '18'=>'Organic', '20'=>'Tea', '21'=>'Supplement', '22'=>"Sweet Cecily's",
		'40'=>'Bespoke Blend', '999'=>'Discontinued',
	);
	$type = isset($types[$product['STOCK_CAT']]) ? $types[$product['STOCK_CAT']] : $product['STOCK_CAT'];

	$restriction = $goodsIn->getRestriction($record['productCode']);
	$background = ($type=='Organic') ? 'label_organic' : 'label_standard';
	if($restriction=='allergen' || $restriction=='poison'){
		$background = ($type=='Organic') ? 'label_organic_'.$restriction : 'label_'.$restriction;
	}

	$bbe = 'N/A';
	if($record['bbe'] && $record['bbe']!='1970-01-01'){
		$parts = explode('-', $record['bbe']);
		if(count($parts)==3) $bbe = $parts[1].'/'.$parts[0];
	}

	$name = str_replace(array('250ml', '500ml', '1000ml', '250g', '500g', '1000g'), '', $product['DESCRIPTION']);
	$nameLines = explode('<br />', wordwrap($name, 20, '<br />'));

	$batch = $record['ourBatch'];
	$bags = (int)$record['bags'];
	$weights = explode(',', (string)$record['bagsList']);

	$dir = __DIR__.'/goods-in/pngs/'.(int)$record['natures_laboratory_goods_inID'];
	if(!is_dir($dir)) mkdir($dir, 0755, true);
	array_map('unlink', glob($dir.'/label_*.png'));

	$fontLight = __DIR__.'/Helvetica.ttf';
	$fontHeavy = __DIR__.'/Helvetica-Bold.ttf';

	// The QR code is the same on every label in the batch.
	$qrFile = tempnam(sys_get_temp_dir(), 'qr');
	QRcode::png('https://natureslaboratory.co.uk/perch/addons/apps/natures_laboratory/goods-in/go/?id='.$batch, $qrFile, QR_ECLEVEL_L, 7);
	$qr = imagecreatefrompng($qrFile);
	unlink($qrFile);

	for($bag=0; $bag<=$bags; $bag++){
		$im = imagecreatetruecolor(1200, 900);
		$green = imagecolorallocate($im, 1, 149, 135);
		imagecopy($im, imagecreatefromjpeg(__DIR__.'/'.$background.'.jpg'), 0, 0, 0, 0, 1200, 900);

		imagettftext($im, 40, 0, 40, 280, $green, $fontHeavy, ucwords($type).'     '.ucwords($product['STOCK_CODE']));

		$lineStart = 380;
		foreach($nameLines as $line){
			imagettftext($im, 40, 0, 40, $lineStart, $green, $fontLight, $line);
			$lineStart += 60;
		}

		imagettftext($im, 20, 0, 40, 790, $green, $fontHeavy, 'Batch');
		imagettftext($im, 28, 0, 40, 850, $green, $fontLight, (string)$batch);

		imagettftext($im, 20, 0, 270, 790, $green, $fontHeavy, 'BBE');
		imagettftext($im, 28, 0, 270, 850, $green, $fontLight, $bbe);

		if($bag==$bags){
			$size = 'SAMPLE';
		}else{
			$size = (isset($weights[$bag]) ? $weights[$bag] : '').$record['unit'];
		}
		imagettftext($im, 20, 0, 500, 790, $green, $fontHeavy, 'Size');
		imagettftext($im, 28, 0, 500, 850, $green, $fontLight, $size);

		imagecopyresized($im, $qr, 860, 214, 0, 0, 310, 310, 300, 300);

		imagepng($im, $dir.'/label_'.$bag.'.png');
	}

	return true;
}

// One PDF holding every label for the given batch numbers: for each batch the
// image labels, then the large text labels. Returns null if there is nothing to print.
function natlab_goodsin_labels_pdf($goodsIn, array $batches)
{
	// 101.6 x 76.2mm is 4 x 3in
	$pdf = new FPDF('L', 'mm', array(101.6, 76.2));
	$pdf->SetAutoPageBreak(false);
	$pages = 0;

	foreach($batches as $number){
		$record = $goodsIn->getBatchData((int)$number);
		if(!$record) continue;

		natlab_goodsin_label_images($goodsIn, $record);

		$bags = (int)$record['bags'];
		$dir = __DIR__.'/goods-in/pngs/'.(int)$record['natures_laboratory_goods_inID'];
		for($i=0; $i<=$bags; $i++){
			$image = $dir.'/label_'.$i.'.png';
			if(!is_file($image)) continue;
			$pdf->AddPage();
			$pdf->Image($image, 0, 0, 101.6, 76.2);
			$pages++;
		}

		$unit = $record['unit'];
		$quantity = number_format($bags>0 ? (float)$record['qty']/$bags : (float)$record['qty'], 2);
		$weights = $record['bagsList']<>'' ? explode(',', $record['bagsList']) : array();

		$parts = explode('-', (string)$record['bbe']);
		$bbe = count($parts)==3 ? $parts[1].'/'.$parts[0] : 'N/A';
		if($bbe=='01/1970') $bbe = 'N/A';

		for($bag=0; $bag<$bags; $bag++){
			$weight = $weights ? (isset($weights[$bag]) ? $weights[$bag] : '') : $quantity;
			if($unit=='1000 CAPSULES') $weight = '';

			$pdf->AddPage();
			$pages++;

			$pdf->SetFont('Arial', 'B', 38);
			$pdf->SetXY(8, 12);
			$pdf->Cell(90, 5, $record['productCode'], 0);

			$pdf->SetFont('Arial', 'B', 28);
			$pdf->SetXY(8, 30);
			$pdf->Cell(90, 5, 'BATCH: '.$record['ourBatch'], 0);
			$pdf->SetXY(8, 40);
			$pdf->Cell(90, 5, 'BBE: '.$bbe, 0);
			$pdf->SetXY(8, 50);
			$pdf->Cell(90, 5, 'WEIGHT: '.$weight.' '.$unit, 0);
		}
	}

	return $pages ? $pdf : null;
}
