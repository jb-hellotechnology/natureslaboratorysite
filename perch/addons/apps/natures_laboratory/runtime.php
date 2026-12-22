<?php


	// ini_set('display_errors', 1);
	// ini_set('display_startup_errors', 1);
	// error_reporting(E_ALL);


	include('fpdf/fpdf.php');
	
	include('Natures_Laboratory.class.php');
	include('Natures_Laboratorys.class.php');
	include('Natures_Laboratory.staffmember.class.php');
	include('Natures_Laboratory.staffmembers.class.php');
	include('Natures_Laboratory.staffmember.time.class.php');
	include('Natures_Laboratory.staffmember.times.class.php');
	include('Natures_Laboratory.coa.spec.class.php');
	include('Natures_Laboratory.coa.specs.class.php');
	include('Natures_Laboratory.coa.class.php');
	include('Natures_Laboratory.coas.class.php');
	include('Natures_Laboratory.coa.products.spec.class.php');
	include('Natures_Laboratory.coa.products.specs.class.php');
	include('Natures_Laboratory.coa.products.class.php');
	include('Natures_Laboratory.coas.products.class.php');
	include('Natures_Laboratory.coa.oils.spec.class.php');
	include('Natures_Laboratory.coa.oils.specs.class.php');
	include('Natures_Laboratory.coa.oils.class.php');
	include('Natures_Laboratory.coas.oils.class.php');
	include('Natures_Laboratory.coa.capsules.spec.class.php');
	include('Natures_Laboratory.coa.capsules.specs.class.php');
	include('Natures_Laboratory.coa.capsules.class.php');
	include('Natures_Laboratory.coas.capsules.class.php');
	include('Natures_Laboratory.goodsin.class.php');
	include('Natures_Laboratory.goodsins.class.php');
	include('Natures_Laboratory.shopify.class.php');
	include('Natures_Laboratory.shopifys.class.php');
	include('Natures_Laboratory.order.class.php');
	include('Natures_Laboratory.orders.class.php');
	include('Natures_Laboratory.production.class.php');
	include('Natures_Laboratory.productions.class.php');
	
	function logItem($batch, $size, $bbe, $bbe_month, $bbe_year, $order){
		
		$orders = new Natures_Laboratory_Orders();
		$production = new Natures_Laboratory_Productions();
		$goods = new Natures_Laboratory_Goods_Ins();
		
		$product = $production->getByBatch($batch);
		$goods = $goods->getByBatch($batch);
		
		if(!$bbe){
			$bbe = "$bbe_year-$bbe_month-01";
		}else{
			$parts = explode("/", $bbe);
			$bbe = "$parts[1]-$parts[0]-01";
		}
		
		// Kind of product?
		if($product){
			$orders->logOrderItem($product['sku'],$batch, $size, $bbe, $order);
			$message = "<p class=\"error\">Product</p>";
		}elseif($goods){
			$orders->logOrderItem($goods['productCode'], $batch, $size, $bbe, $order);
			$message = "<p class=\"error\">Goods</p>";
		}else{
			$message = "<p class=\"error\">Can't find product</p>";
		}
		
		return $message;
	}
	
	function orderDetails($order){

		$orders = new Natures_Laboratory_Orders();
		
		$orders = $orders->getOrderDetails($order);
		
		return $orders;
	   
	}
	
	function orderItems($order, $sku){

		$orders = new Natures_Laboratory_Orders();
		
		$orders = $orders->getOrderItems($order, $sku);
		
		return $orders;
	   
	}
	
	function pendingOrders(){

		$orders = new Natures_Laboratory_Orders();
		
		$orders = $orders->getOrders('pending');
		
		return $orders;
	   
	}
	
	function importStock(){

		$stock = new Natures_Laboratory_Shopifys();
		
		$stock->importStock();
	   
	}
	
	function importOrders(){

		$orders = new Natures_Laboratory_Orders();
		
		$orders->importOrders();
	   
	}
	
	function timemoto_log($name,$timeLoggedRounded,$attendanceStatus,$data){

		$Time = new Natures_Laboratory_Staff_Member_Times();
		
		$Time->timemoto_log($name,$timeLoggedRounded,$attendanceStatus,$data);
	   
	}
	
	function clockedIn(){
		
		$Time = new Natures_Laboratory_Staff_Member_Times();
		
		$Time->clockedIn();
		
	}
	
	function productImage($sku){
		
		$NaturesLaboratoryShopify = new Natures_Laboratory_Shopifys($API);
		
		$NaturesLaboratoryShopify->productImage($sku);
		
	}
	
	function specExists($productCode){
		
		$NaturesLaboratoryCOASpec = new Natures_Laboratory_COA_Specs();
		
		$specDetails = $NaturesLaboratoryCOASpec->byCode(strip_tags($_GET['productCode']));
		
		if($specDetails['commonName']<>''){
			echo 1;
		}else{
			echo 2;
		}
		
	}
	
	// Looks for a batch number in each kind of certificate. Herbs are checked first.
	// Returns the type and the COA record, or null.
	function natlab_find_coa($batch){
		
		$batch = trim((string)$batch);
		if($batch==='') return null;
		
		$types = array(
			'herbs' => 'Natures_Laboratory_COAs',
			'products' => 'Natures_Laboratory_COA_Products',
			'oils' => 'Natures_Laboratory_COA_Oils',
			'capsules' => 'Natures_Laboratory_COA_Capsules',
		);
		
		foreach($types as $type=>$class){
			$COAs = new $class();
			$row = $COAs->byBatch($batch);
			if($row) return array($type, $COAs, $row);
		}
		
		return null;
		
	}
	
	function coaExists($batch){
		
		echo natlab_find_coa($batch) ? true : false;
		
	}
	
	function getCOA($batch){
		
		$found = natlab_find_coa($batch);
		if(!$found){
			http_response_code(404);
			echo 'No certificate of analysis was found for that batch number.';
			return;
		}
		list($type, $COAs, $row) = $found;
		
		$keys = array(
			'herbs' => 'natures_laboratory_coaID',
			'products' => 'natures_laboratory_coa_productID',
			'oils' => 'natures_laboratory_coa_oilsID',
			'capsules' => 'natures_laboratory_coa_capsuleID',
		);
		$details = $COAs->find($row[$keys[$type]],true)->to_array();
		
		if($type=='herbs'){
			$Specs = new Natures_Laboratory_COA_Specs();
			$specDetails = $Specs->byCode($details['productCode']);
			$GoodsIn = new Natures_Laboratory_Goods_Ins();
			require_once __DIR__.'/Natures_Laboratory.coa.pdf.php';
			$pdf = natlab_coa_pdf($details, $specDetails, $GoodsIn->getBatchData($details['ourBatch']));
			$name = $specDetails['commonName'];
		}elseif($type=='products'){
			$Specs = new Natures_Laboratory_COA_Products_Specs();
			$specDetails = $Specs->byCode($details['spec']);
			require_once __DIR__.'/Natures_Laboratory.coa.products.pdf.php';
			$pdf = natlab_coa_products_pdf($details, $specDetails);
			$name = $specDetails['commonName'];
		}elseif($type=='oils'){
			$Specs = new Natures_Laboratory_COA_Oils_Specs();
			$specDetails = $Specs->byCode($details['spec']);
			require_once __DIR__.'/Natures_Laboratory.coa.oils.pdf.php';
			$pdf = natlab_coa_oils_pdf($details, $specDetails);
			$name = $specDetails['commonName'];
		}else{
			$Specs = new Natures_Laboratory_COA_Capsules_Specs();
			$specDetails = $Specs->byCode($details['spec']);
			require_once __DIR__.'/Natures_Laboratory.coa.capsules.pdf.php';
			$pdf = natlab_coa_capsules_pdf($details, $specDetails, new Natures_Laboratory_COA_Specs());
			// Perch names capsule certificates by batch number.
			$name = $details['ourBatch'];
		}
		
		$pdf->Output('D',"Natures Laboratory COA - $name.pdf");
		exit();
		
	}
	
	function getSpec($productCode){
		
		$NaturesLaboratoryCOASpec = new Natures_Laboratory_COA_Specs();
		
		$specDetails = $NaturesLaboratoryCOASpec->byCode(strip_tags($_GET['productCode']));
		$json = json_decode($specDetails['natures_laboratory_coa_specDynamicFields'],true);
		$image = 'https://natureslaboratory.co.uk'.$json['image']['_default'];
	
		class PDF extends FPDF
		{
			// Page header
			function Header()
			{
			    
			}
			
			function Footer()
			{
				$this->Line(0,276,300,276);
			    $this->SetY(-24);
			    $this->Image('https://natureslaboratory.co.uk/perch/addons/apps/natures_laboratory/organic.png',10,280,0,12);
			    $this->Image('https://natureslaboratory.co.uk/perch/addons/apps/natures_laboratory/9001.jpg',30,280,0,12);
			    $this->SetY(-17);$this->SetX(-10);
			    $this->SetFont('Arial','',6);
			    $this->Cell(0,3,"Nature's Laboratory Ltd",0,1,'R');
			    $this->SetY(-14);$this->SetX(-10);
				$this->Cell(0,3,"Unit 3B, Enterprise Way",0,1,'R');
				$this->SetY(-11);$this->SetX(-10);
				$this->Cell(0,3,"Whitby, North Yorkshire",0,1,'R');
				$this->SetY(-8);$this->SetX(-10);
				$this->Cell(0,3,"YO22 4NH",0,1,'R');
				
				$this->SetY(-17);$this->SetX(45);
				$this->Cell(60,3,"natureslaboratory.co.uk",0,0,'L');
				$this->SetY(-14);$this->SetX(45);
				$this->Cell(60,3,"herbalapothecaryuk.com",0,0,'L');
				$this->SetY(-11);$this->SetX(45);
				$this->Cell(60,3,"sweetcecilys.com",0,0,'L');
				$this->SetY(-8);$this->SetX(45);
				$this->Cell(60,3,"beevitalpropolis.com",0,1,'L');
				
				$this->SetY(-17);$this->SetX(90);
				$this->Cell(60,3,"Vat No.: 789 4316 78",0,0,'L');
				$this->SetY(-14);$this->SetX(90);
				$this->Cell(60,3,"Company Reg. No.: 4375564",0,0,'L');
				$this->SetY(-11);$this->SetX(90);
				$this->Cell(60,3,"01947 602346",0,0,'L');
				$this->SetY(-8);$this->SetX(90);
				$this->Cell(60,3,"info@natureslaboratory.co.uk",0,1,'L');

			}
			
			protected $B = 0;
			protected $I = 0;
			protected $U = 0;
			protected $HREF = '';
			
			function WriteHTML($html)
			{
			    // HTML parser
			    $html = str_replace("\n",' ',$html);
			    $a = preg_split('/<(.*)>/U',$html,-1,PREG_SPLIT_DELIM_CAPTURE);
			    foreach($a as $i=>$e)
			    {
			        if($i%2==0)
			        {
			            // Text
			            if($this->HREF)
			                $this->PutLink($this->HREF,$e);
			            else
			                $this->Write(5,$e);
			        }
			        else
			        {
			            // Tag
			            if($e[0]=='/')
			                $this->CloseTag(strtoupper(substr($e,1)));
			            else
			            {
			                // Extract attributes
			                $a2 = explode(' ',$e);
			                $tag = strtoupper(array_shift($a2));
			                $attr = array();
			                foreach($a2 as $v)
			                {
			                    if(preg_match('/([^=]*)=["\']?([^"\']*)/',$v,$a3))
			                        $attr[strtoupper($a3[1])] = $a3[2];
			                }
			                $this->OpenTag($tag,$attr);
			            }
			        }
			    }
			}
			
			function OpenTag($tag, $attr)
			{
			    // Opening tag
			    if($tag=='B' || $tag=='I' || $tag=='U')
			        $this->SetStyle($tag,true);
			    if($tag=='A')
			        $this->HREF = $attr['HREF'];
			    if($tag=='BR')
			        $this->Ln(5);
			}
			
			function CloseTag($tag)
			{
			    // Closing tag
			    if($tag=='B' || $tag=='I' || $tag=='U')
			        $this->SetStyle($tag,false);
			    if($tag=='A')
			        $this->HREF = '';
			}
			
			function SetStyle($tag, $enable)
			{
			    // Modify style and select corresponding font
			    $this->$tag += ($enable ? 1 : -1);
			    $style = '';
			    foreach(array('B', 'I', 'U') as $s)
			    {
			        if($this->$s>0)
			            $style .= $s;
			    }
			    $this->SetFont('',$style);
			}
			
			function PutLink($URL, $txt)
			{
			    // Put a hyperlink
			    $this->SetTextColor(0,0,255);
			    $this->SetStyle('U',true);
			    $this->Write(5,$txt,$URL);
			    $this->SetStyle('U',false);
			    $this->SetTextColor(0);
			}
			
			function BasicTable($header, $data)
			{
			    // Colors, line width and bold font
			    $this->SetFillColor(62,111,94);
			    $this->SetTextColor(255);
			    $this->SetDrawColor(0,0,0);
			    $this->SetLineWidth(.3);
			    $this->SetFont('','B');
			    // Header
			    $w = array(70, 50);
			    for($i=0;$i<count($header);$i++)
			        $this->Cell($w[$i],7,$header[$i],1,0,'L',true);
			    $this->Ln();
			    // Color and font restoration
			    $this->SetFillColor(247,247,247);
			    $this->SetTextColor(0);
			    $this->SetFont('');
			    // Data
			    $fill = false;
			    $data2 = explode(";",$data);
			    foreach($data2 as $row)
			    {
				    $row = explode(",",$row);
			        $this->Cell($w[0],6,$row[0],'LR',0,'L',$fill);
			        $this->Cell($w[1],6,$row[1],'LR',0,'L',$fill);
			        $this->Ln();
			        $fill = !$fill;
			    }
			    // Closing line
			    $this->Cell(array_sum($w),0,'','T');
			}
	
		}
		
		$pdf = new PDF();
		$pdf->AddPage();
		$pdf->Image('https://natureslaboratory.co.uk/perch/addons/apps/natures_laboratory/nl_logo.jpg',10,10,0,20);
		$pdf->Line(0,35,300,35);
		$pdf->SetFont('Arial','',9);
		$pdf->Cell(0,3,"Nature's Laboratory",0,1,'R');
		$pdf->Cell(0,3,"Unit 3B, Enterprise Way",0,1,'R');
		$pdf->Cell(0,3,"Whitby",0,1,'R');
		$pdf->Cell(0,3,"North Yorkshire",0,1,'R');
		$pdf->Cell(0,3,"YO22 4NH",0,1,'R');
		$pdf->Cell(0,6,iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE','01947 602346  |  info@natureslaboratory.co.uk  |  natureslaboratory.co.uk'),0,1,'R');
		
		$pdf->SetXY(10, 35);
		$pdf->SetFont('Arial','B',16);
		$pdf->Cell(0,10,'Specification: '.$specDetails['commonName'],0,1);
		$pdf->Line(0,44,300,44);
		
		if($image<>'https://natureslaboratory.co.uk'){
			$pdf->Image($image,150,50,0,50);
		}
		
		$dateParts = explode("-",$json['dateCreated']);
		$dateCreated = "$dateParts[2]/$dateParts[1]/$dateParts[0]";
		
		$pdf->SetFont('Arial','',9);
		if($json['dateCreated']<>''){$pdf->SetFont('Arial','B',9);$pdf->Cell(60,5,'Date: ',0,0);$pdf->SetFont('Arial','',9);$pdf->Cell(100,5,$dateCreated,0,1);}
		if($json['version']<>''){$pdf->SetFont('Arial','B',9);$pdf->Cell(60,5,'Version: ',0,0);$pdf->SetFont('Arial','',9);$pdf->Cell(100,5,$json['version'],0,1);}
		if($specDetails['productDescription']<>''){$pdf->SetFont('Arial','B',9);$pdf->Cell(60,5,'Product Description: ',0,0);$pdf->SetFont('Arial','',9);$pdf->Cell(100,5,$specDetails['productDescription'],0,1);}
		if($specDetails['biologicalSource']<>''){$pdf->SetFont('Arial','B',9);$pdf->Cell(60,5,'Biological Source: ',0,0);$pdf->SetFont('Arial','',9);$pdf->SetFont('Arial','I',9);$pdf->Cell(0,5,$specDetails['biologicalSource'],0,1);$pdf->SetFont('Arial','',9);}
		if($specDetails['productCode']<>''){$pdf->SetFont('Arial','B',9);$pdf->Cell(60,5,'Product Code:  ',0,0);$pdf->SetFont('Arial','',9);$pdf->Cell(0,5,$specDetails['productCode'],0,1);}
		if($specDetails['plantPart']<>''){$pdf->SetFont('Arial','B',9);$pdf->Cell(60,5,'Plant Part: ',0,0);$pdf->SetFont('Arial','',9);$pdf->Cell(0,5,$specDetails['plantPart'],0,1);}
		$pdf->SetFont('Arial','B',11);
		$pdf->Cell(0,10,'Product Description',0,1);
		$pdf->SetFont('Arial','',9);
		if($specDetails['colour']<>''){$pdf->SetFont('Arial','B',9);$pdf->Cell(60,5,'Colour:  ',0,0);$pdf->SetFont('Arial','',9);$pdf->Cell(0,5,$specDetails['colour'],0,1);}
		if($specDetails['odor']<>''){$pdf->SetFont('Arial','B',9);$pdf->Cell(60,5,'Odour:  ',0,0);$pdf->SetFont('Arial','',9);$pdf->Cell(0,5,$specDetails['odor'],0,1);}
		if($specDetails['taste']<>''){$pdf->SetFont('Arial','B',9);$pdf->Cell(60,5,'Taste:  ',0,0);$pdf->SetFont('Arial','',9);$pdf->Cell(0,5,$specDetails['taste'],0,1);}
		$pdf->SetFont('Arial','B',11);
		$pdf->Cell(0,10,'Identification',0,1);
		$pdf->SetFont('Arial','',9);
		if($specDetails['macroscopicCharactersLong']<>''){$pdf->WriteHTML('<b>Macroscopic Characters</b><br>'.$specDetails['macroscopicCharactersLong'].'<br>');}
		if($specDetails['microscopicCharactersLong']<>''){$pdf->WriteHTML('<b>Microscopic Characters</b><br>'.$specDetails['microscopicCharactersLong'].'<br>');}
		if($specDetails['description']<>''){$pdf->WriteHTML('<b>Description<b><br>'.$specDetails['description'].'<br>');}
		if($specDetails['description']<>''){$pdf->WriteHTML($specDetails['description'].'<br>');}
		$pdf->Cell(0,3,'',0,1);
		
		if($specDetails['foreignMatter']<>'' AND $specDetails['lossOnDrying']<>'' AND $specDetails['totalAsh']<>''){	
			$pdf->SetFont('Arial','B',11);
			$pdf->Cell(0,10,'Tests',0,1);
			$pdf->SetFont('Arial','',9);	
			$header = array('Test','Specification');
			$data = '';
			if($specDetails['foreignMatter']<>'' AND $specDetails['foreignMatter']<>'Not reported'){
				$data = $data."Foreign Matter,$specDetails[foreignMatter];";
			}
			if($specDetails['lossOnDrying']<>'' AND $specDetails['lossOnDrying']<>'Not reported'){
				$data = $data."Loss On Drying,$specDetails[lossOnDrying];";
			}
			if($specDetails['totalAsh']<>'' AND $specDetails['totalAsh']<>'Not reported'){
				$data = $data."Total Ash,$specDetails[totalAsh];";
			}
			if($specDetails['ashInsolubleInHCl']<>'' AND $specDetails['ashInsolubleInHCl']<>'Not reported'){
				$data = $data."Ash Insoluble in Hydrochloric Acid,$specDetails[ashInsolubleInHCl];";
			}
			$data = substr($data,0,-1);
			$pdf->BasicTable($header,$data);
			$pdf->Cell(0,3,'',0,1);
		}
		
		$pdf->SetFont('Arial','B',11);
		$pdf->Cell(0,10,'Contaminants/Impurities',0,1);
		$pdf->SetFont('Arial','',9);
		$pdf->WriteHTML("Testing for inorganic impurities, toxic (heavy) metals, microbial limits, mycotoxins and pesticides are carried out on a batch by batch basis according to specific customer requirements. These will normally be in line with British Pharmacopoeia limits. Nature's Laboratory Ltd do not knowingly supply material containing pesticide residues above the legal maximum residue levels.<br>");
		
		if($specDetails['assayContent']<>'Not reported'){
			$pdf->SetFont('Arial','B',11);
			$pdf->Cell(0,10,'Assay',0,1);
			$pdf->SetFont('Arial','',9);
			$pdf->Cell(0,5,$specDetails['assayContent'],0,1);
		}
		
		$pdf->SetFont('Arial','B',11);
		$pdf->Cell(0,10,'Storage and Shelf Life',0,1);
		$pdf->SetFont('Arial','',9);
		$pdf->WriteHTML("Store in cool and dry condition. Keep away from direct sunlight and heat. Shelf life is 36 months from manufacture if stored unopened and under storage conditions stated above.<br>");
		$pdf->Cell(0,3,'',0,1);

		$pdf->SetFont('Arial','B',11);
		$pdf->Cell(0,10,'Labels',0,1);
		$pdf->SetFont('Arial','',9);
		
		$pdf->WriteHTML("Label contains following information:<br>1. Manufacturing company name<br>2. Type of product and product code<br>3. Product Latin and common name<br>4. Product strength<br>5. Pack size<br>6. Best before date<br>7. Contact information<br>");
		$pdf->Cell(0,3,'',0,1);
		
		$pdf->SetFont('Arial','B',11);
		$pdf->Cell(0,10,'Allergens',0,1);
		$pdf->SetFont('Arial','',9);
			
		$header = array('Allergen Type','Present');
		$data = 'Cereal/Wheat Products,No;Seafood and Shellfish,No;Egg Products,No;Fish and Fish Products,No;Lupin (i.e. leguminous plants/lupin flour),No;Milk and Dairy Products,No;Molluscs including Squid and Octopus,No;Nut and Nut Products,No;Peanuts and Products Thereof,No;Soybean and Products Thereof,No;Sesame Seed and Products Thereof,No;Celery and Products Thereof,No;Mustard and Products Thereof,No;Animal Products,No;';
		$data = substr($data,0,-1);
		$pdf->BasicTable($header,$data);
		$pdf->Cell(0,3,'',0,1);
		
		$pdf->SetFont('Arial','B',11);
		$pdf->Cell(0,10,'Allergen Statement',0,1);
		$pdf->SetFont('Arial','',9);
		
		$pdf->WriteHTML("Unless otherwise stated, the products supplied are to the best of our knowledge free from nut, nut derivatives and allergens. Herbal Apothecary does handle some nut and allergen products but follows careful handling and segregation procedures. However, due to the nature of the products supplied, it is impossible for the Company to absolutely guarantee that no cross contamination has taken place at some point in the supply chain prior to delivery at our premises.Non-GM Statement: This product is produced or derived from ingredients supplied from non-GM sources. This is verified by our suppliers' statements and IP certificates where applicable.<br>");
		$pdf->Cell(0,3,'',0,1);
		
		$pdf->SetFont('Arial','B',11);
		$pdf->Cell(0,10,'Irradiation Statement',0,1);
		$pdf->SetFont('Arial','',9);
		
		$pdf->WriteHTML("To address the concerns of the consumer and to ensure compliance with the legislation, Nature's Laboratory do not trade herbs have been irradiated. Purchasing specifications stipulate that irradiated herbs and spices are not acceptable, and this is checked during supplier audits at origin and processing plants.Use in Production: If the goods or any part thereof supplied under the contract are processed, altered, or tampered with in any way by the buyer or receiver of the goods or any other person, the quality of the goods shall be deemed to be acceptable by the buyer. All customers' quality checks are to be completed on the entire load prior to production and use.<br>");
		$pdf->Cell(0,3,'',0,1);
		
		$pdf->SetFont('Arial','B',11);
		$pdf->Cell(0,10,'Additional Information',0,1);
		$pdf->SetFont('Arial','',9);
		
		$pdf->WriteHTML("1. Our product does not contain any restricted ingredients such as preservatives, additives etc.<br>2. Product consumed by general public after prescribed by herbalist or suitably qualified person.<br>3. All statements contained in this specification reflect our current state of knowledge and experience, and are intended - and to be viewed - as information about this respective product only. As such, they do not constitute an exempt from any customer obligation to conduct own testing. Also, compliance with all regulations legally relevant to further processing shall be incumbent upon the customer and/or user of this product.<br><br>Prepared By<br><b><i>Shankar Katekhaye</i></b><br>Quality Manager");
		$pdf->Cell(0,3,'',0,1);
		
		$pdf->Output('D',"Natures Laboratory Specification - $specDetails[commonName].pdf");
		exit();
		
	}