<?php  $this->load->helper('menu_helper.php');?>

<style>
    td{
        font-style:italic;
    }
  .top-line{
   
    border-top: 2px solid black; 
    border-bottom: 2px solid black; 
    border-left: none; 
    border-right: none;"
  }
 
</style>


<html>
	<head>
		<title>
			Sample Request Form
		</title>
	</head>
	<body style="margin-left: 5px; margin-top:5px; font-family:Arial;">
		<center>
			<main>	
				
			<table cellpadding=5 border=1 width=100% style='border-collapse: collapse;font-size: 10px;'>
				<thead>
				
				</thead>
				<tbody>
                    <tr style='text-align:center;'>
                        <td colspan=3>
                           Sample Request Form
                        </td>
                    </tr>
					<tr>
						<td width=100%>
							<img src="<?php echo base_url().'public/header/pi_header.png'?>" alt='logo.png'>
						</td>
					</tr>
                    <tr><td width=100%></td></tr>
					<tr>
						<td>Document Number</td><td><?php //echo $sales_order['pi_code']; ?></td>
						<td>Document Date</td><td><?php //echo $sales_order['pi_date']; ?></td>
					</tr>
					<tr>
						<td>Customer Name</td><td><?php //echo $sales_order['pi_code']; ?></td>
						<td>Sample status</td><td><?php //echo $sales_order['pi_date']; ?></td>
					</tr>
                    <tr>
						<td>Customer Contact</td><td><?php //echo $sales_order['pi_code']; ?></td>
						<td>Agreed Return date</td><td><?php //echo $sales_order['pi_date']; ?></td>
					</tr>				
				</table>
				<table border=1 width=100% style='border-collapse: collapse;font-size: 10px'>
					<thead>
                         <tr  style='text-align:center'>
                                    <td style='width:2%'>Sl No</td>
                                     <td style='width:8.3%'>Brand</td>
                                    <td style='width:21%'>Description of Goods and Services</td>
                                    <td style='width:5.3%'>Qty</td>
                                    <td style='width:8.3%'>Item Code/Serial No</td>
                            </tr>
						
					</thead>
					<tbody>
                        <?php $sl_no=1;$i=1;
                        foreach($pi_details as $detail){?>
							    <tr valign='top'>
                                    <td><?php echo $sl_no; ?></td>
                                    <td><?php echo $detail->brand_name; ?></td>
                                    <td style="font-weight:bold;font-style:normal"><?php echo $detail->item_model.'-'.$detail->item_description; ?></td>
                                    <td><?php echo $detail->quantity; ?></td>
                                    <td><?php// echo number_format($total,2); ?></td>
                                    
                                </tr>
						<?php $sl_no++;} ?>
						<tr>
                            <td colspan=2>REQUESTED BY</td><td rowspan=9></td><td colspan=2>DIVISION MANAGER APPROVAL</td>
                        </tr>
                        <tr>
                            <td>Name : </td><td></td><td>Name : </td><td>DIVISION MANAGER APPROVAL</td>
                        </tr>
                         <tr>
                            <td>Date : </td><td></td><td>Date : </td><td></td>
                        </tr>
					</tbody>
			
				</table>
				<table width=100% border=1 style='border-collapse:collapse;font-size:10px;'>
					<tr>
					<td>
                        <table cellpadding=5 border=0 width=100% style='border-collapse: collapse;border:0;'>
                            <tr>
                                <td width='50%'>
                                    <table width=100%>
                                        <tr>
                                            <td>Amount chargeable in words:<br><b><?php echo convert_number_to_words($grand_total); ?></b></td>
                                        </tr>
                                        <tr>
                                           <td>Vat Amount in words:<br><b><?php echo convert_number_to_words($total_vat); ?></b></td>
                                        </tr>
                                        <tr>
                                           <td></td>
                                        </tr>	
                                         <tr height=120px>
                                           <td></td>
                                        </tr>					
                                    </table>
                                </td>
                                
                                <td width='50%'>
                                    <table width=100%>
                                        <tr>
                                            </td><td width=20%></td><td style='text-align:center' width=60%><br>Taxable Value(AED)</td><td width=20%></td><td width=20%><br><?php echo number_format($total_taxable,2); ?></td>
                                        </tr>
                                        <tr>
                                           </td><td width=20%></td><td style='text-align:center' width=60%>Vat (AED):</td><td width=20%></td><td width=20%><?php echo number_format($total_vat,2); ?></td>
                                        </tr>
                                        <tr>
                                           <td width=20% ></td><td style='text-align:center' class='top-line' width=60%>Total (AED):</td><td width=20% class='top-line'></td><td width=20% class='top-line'><?php echo number_format($grand_total,2); ?></td>
                                        </tr>
                                        <tr>
                                            <td width=20%></td><td colspan=2><br>Company's bank detail:<br>
                                                Bank Name:<br>
                                                Account Name:<br>
                                                Account No:<br>
                                                IBAN:<br>
                                                Branch&Swift Code:<br>
                                            </td><td width=20%></td><td width=20%></td>
                                        </tr>
                                       
                                            
                                    </table>
                                </td>
                            </tr>
                        </table>						
					</td>
				</tr>
				</table>
			</main>
		</center>
	</body>
</html>






