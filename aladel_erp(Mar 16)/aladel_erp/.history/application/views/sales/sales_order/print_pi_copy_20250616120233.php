<html>
	<head>
		<title>
			SALES ORDER
		</title>
        <style>
            body {
                    font-family: "Franklin Gothic Book", "Franklin Gothic Medium", Arial, sans-serif;
                    font-size:13px;
                }

            .column-border{
                border:1px solid black;
                border-collapse:collapse;
                margin:0;
                padding:0;
            }
        </style>
	</head>
	<body style="margin-left: 5px; margin-top:5px;text-align:center">
	    <table width=100% >
			<thead>		
				
			</thead>
			<tbody id="table-body">
                <tr  class='calc' style='text-align:center;'>
                    <td class='column-border'>
                        PROFORMA INVOICE
                    </td>
                </tr>
				<tr  class='calc'>
					<td>
                        <table cellpadding=5  width=95% style='font-size:10px'>
                            <tr>
                                <td width='75%'>
                                    <table width=100%>
                                        <tr>
                                            <td class='column-border'>image</td>
                                        </tr>
                                        <tr>
                                            <td class='column-border'>
                                                Buyer:<br>
                                                M/s: ARCO Turnkey Solutions Contracting LLC<br>
                                                Dubai Investment Park II, P.O. Box 5430, Dubai, UAEDubai
                                                Emirate :dubai Email.
                                                Country : UAE Tel.
                                                TRN :100074858000003 Mobile.
                                            </td>
                                        </tr>
                                        					
                                    </table>
                                </td>
                                
                                <td width='25%'>
                                    <table width=100%>
                                            <tr>
                                                <td width=50% class='column-border'>PI No<br><?php echo $sales_order['pi_code']; ?></td><td width=50% class='column-border'>Dated<br><?php echo $sales_order['pi_date']; ?></td>
                                            </tr>
                                            <tr>
                                                <td width=50% class='column-border'>Delivery Note<br><?php //echo $sales_order['pi_code']; ?></td><td width=50% class='column-border'>DO Date<br><?php //echo $sales_order['pi_date']; ?></td>
                                            </tr>
                                            <tr>
                                                <td width=50% class='column-border'>Supplier's Ref<br><?php echo $sales_order['supplier_ref']; ?></td><td width=50% class='column-border'>Other Ref<br><?php echo $sales_order['other_ref']; ?></td>
                                            </tr>
                                            <tr>
                                                <td width=50% class='column-border'>Buyers Order No<br><?php //echo $sales_order['supplier_ref']; ?></td><td width=50% class='column-border'>Dated<br><?php //echo $sales_order['other_ref']; ?></td>
                                            </tr>
                                            <tr>
                                                <td width=50% class='column-border'>Dispatch documnet No<br><?php echo $sales_order['dispatch_document_number']; ?></td><td width=50% class='column-border'>Mode/Terms of Payment<br><?php echo $sales_order['payment_terms']; ?></td>
                                            </tr>
                                            <tr>
                                                <td width=50% class='column-border'>Dispatched through<br><?php echo $sales_order['dispatch_through']; ?></td><td width=50% class='column-border'>Destination<br><?php echo $sales_order['destination']; ?></td>
                                            </tr>
                                            <tr colspan=2>
                                                <td width=50% class='column-border'>Terms of Delivery<br><?php echo $sales_order['delivery_terms']; ?></td>
                                            </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>						
					</td>
				</tr>
                <tr class='calc' height=5px style="background-color: #525453;"><td></td></tr>
                
				<tr>
					<td>
                        <table cellpadding=10 width=100% style='font-size: 10px; border-collapse:collapse;border:2px solid'>
                            <thead>
                                <tr class='calc' style="background-color: #525453;color:e8b41a">
                                    <td style='width:2%'>Sl No</td>
                                    <td style='width:14.6%'>Description of Goods and Services</td>
                                    <td style='width:8.3%'>Qty</td>
                                    <td style='width:8.3%'>Rate(Incl VAT)</td>
                                    <td style='width:8.3%'>Rate</td>
                                    <td style='width:8.3%'>per</td>
                                    <td style='width:8.3%'>Amount</td>
                                    <td style='width:8.3%'>VAT%</td>
                                    <td style='width:8.3%'>Taxable Value (AED)</td>
                                    <td style='width:8.3%'>VAT (AED)</td>
                                    <td style='width:8.3%'>Total Incl VAT (AED)</td>
                                    <td style='width:8.3%'>Availability</td>
                                    
                                </tr>
                            </thead>
                            <tbody style="background-color:#edebe4">
                                <?php $sl_no=1;$subtotal=0;$additional_discount=0;$total_vat=0;$total_qty=0;$total_taxable=0;$grand_total=0;
                                foreach($pi_details as $detail) :

                                $discount1_amount=0;$discount2_amount=0;$unit_price=0;$taxable_amount;$vat_amount=0;$total=0; 
                                $vat_percent = $sales_order['vat_percent']/100;
                                $actual_price = $detail->actual_price;
                                $discount1_percent = $detail->discount1_percent/100;  
                                $discount2_percent = $detail->discount2_percent/100; 
                                $quantity = $detail->pi_quantity; $total_qty += $quantity;
                                if($discount1_percent > 0)
                                    $discount1_amount = ($actual_price * $discount1_percent) * $quantity;
                                if($discount2_percent > 0)
                                    $discount2_amount = (($actual_price * $quantity)-$discount1_amount) * $discount2_percent ;
                                $unit_price = $actual_price - ($actual_price*$discount1_percent);
                                $taxable_amount = $unit_price * $quantity;
                                $total_taxable +=  $taxable_amount;
                                $vat_amount = $taxable_amount * $vat_percent;
                                $total = $taxable_amount + $vat_amount;
                                $subtotal += $taxable_amount;
                                $additional_discount += $discount2_amount;
                                $total_vat+=$vat_amount;
                                $grand_total += $total;


                                ?>
                                <tr class='calc' style="font-weight:bold" valign='top'>
                                    <td><?php echo $sl_no; ?></td>
                                    <td><?php echo $detail->item_model.'-'.$detail->item_description; ?></td>
                                    <td><?php echo $quantity; ?></td>
                                     <td><?php echo $unit_price; ?></td>
                                      <td><?php echo $unit_price; ?></td>
                                    <td><?php echo $detail->unit_name; ?></td>
                                    <td><?php echo $total; ?></td>
                                    <td><?php echo $sales_order['vat_percent']; ?></td>
                                    <td><?php echo $total; ?></td>
                                    <td><?php echo $vat_amount; ?></td>
                                    <td><?php echo $total; ?></td>
                                    <td></td>
                                    
                                </tr>
                                <?php $sl_no++;endforeach; ?>
                                <?php if($additional_discount>0){ ?>
                                    <?php $discount_vat = $additional_discount * $vat_percent; 
                                    $total_taxable -= $additional_discount;
                                    $total_vat -= $discount_vat;
                                    $grand_total -= ($additional_discount+$discount_vat);
                                    ?>
                                    <tr class='calc' style="font-weight:bold" valign='top'>
                                    <td></td>
                                    <td>SPECIAL DISCOUNT</td>
                                    <td>1</td>
                                    <td><?php echo '-'.($additional_discount+$discount_vat); ?></td>
                                    <td><?php echo '-'.$additional_discount; ?></td>
                                    <td></td>
                                    <td><?php echo '-'.$additional_discount; ?></td>
                                    <td><?php echo $sales_order['vat_percent']; ?></td>
                                    <td><?php echo '-'.$additional_discount; ?></td>
                                    <td><?php echo $discount_vat; ?></td>
                                    <td><?php echo '-'.($additional_discount+$discount_vat); ?></td>
                                    <td></td>
                                    
                                </tr>
                                <?php } ?>
                                <tr class='calc' style="font-weight:bold" valign='top'>
                                    <td></td>
                                    <td>Total</td>
                                    <td><?php echo ($total_qty+1); ?></td>
                                     <td></td>
                                      <td></td>
                                    <td></td>
                                    <td><?php echo $total_taxable; ?></td>
                                    <td></td>
                                    <td><?php echo $total_taxable; ?></td>
                                    <td><?php echo $total_vat; ?></td>
                                    <td><?php echo $grand_total; ?></td>
                                    <td></td>
                                    
                                </tr>
                            </tbody>
                        </table>
					</td>
				</tr>
                <tr  class='calc'>
					<td>
                        <table cellpadding=5 border=0 width=95% style='border-collapse: collapse;border:0;font-size:10px'>
                            <tr>
                                <td width='50%'>
                                    <table width=100%>
                                        <tr>
                                            <td>Amount chargeable in words:<br><?php echo $grand_total; ?></td>
                                        </tr>
                                        <tr>
                                           <td>Vat Amount in words:<br><?php echo $total_vat; ?></td>
                                        </tr>
                                        					
                                    </table>
                                </td>
                                
                                <td width='50%'>
                                    <table width=100%>
                                        <tr>
                                            <td>Taxable Value(AED)</td><td><?php echo $total_taxable; ?></td>
                                        </tr>
                                        <tr>
                                           <td>Vat (AED):<br><?php echo $total_vat; ?></td>
                                        </tr>
                                        <tr>
                                           <td>Total (AED):<br><?php echo $grand_total; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Company's bank detail:<br>
                                                Bank Name:<br>
                                                Account Name:<br>
                                                Account No:<br>
                                                IBAN:<br>
                                                Branch&Swift Code:<br>
                                            </td>
                                        </tr>
                                        <tr>
                                           <td>FOR AVENGER ELECTRONICS LLC</td>
                                        </tr>
                                            
                                    </table>
                                </td>
                            </tr>
                        </table>						
					</td>
				</tr>
                
                
                
				
			</tbody>
			<tfoot class='footer'>		
				
			</tfoot>
		</table>
	</body>
</html>








