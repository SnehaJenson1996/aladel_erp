<div class="mt-4 mb-3">
    <div class="border p-2">
        <table class="table table-bordered qtn_productTable mb-0" cellspacing="0" width="100%">
            <thead>
                <tr style="background-color:#f8f9fa;">
                    <th style="width:220px;">Product Code</th>
                    <th style="width:130px;">Brand</th>
                    <th style="width:90px;">Quantity</th>
                    <th style="width:90px;">Unit</th>
                    <th style="width:90px;">Packing</th>
                    <th style="width:110px;">Price</th>
                    <th style="width:110px;">Total</th>
                </tr>
            </thead>
    <tbody>
    <?php 
    $i=5000;$up=0;$itot=0;$subtot=0;$ivat=0; foreach($records2 as $r) { ?>
        <tr>
        <td>
            <input type="text" class="form-control" name="item_model[]" value="<?php echo $r->item_name; ?>"/>
            <input type="hidden" class="form-control" name="item_id[]" value="<?php echo $r->item_id; ?>"/>
            <br>
            <textarea id="item_desc_<?php echo $i; ?>" class="form-control item_description_editor" name="item_description[]"><?php echo htmlspecialchars($r->item_description, ENT_QUOTES, 'UTF-8'); ?></textarea>
        </td>
        <td><input type="text" class="form-control" name="item_brand[]" value="<?php echo $r->brand_name; ?>"/></td>
        <td><input type="number" class="form-control qty" name="item_quantity[]" id="item_quantity<?php echo $i; ?>" value="<?php echo $r->quantity; ?>"/></td>
        <td>
            <select class="form-control" name="item_unit[]">
                <option value="Nos" selected>nos</option>
                <option value="KG">pcs</option>
                <option value="KG">kg</option>
            </select>
        </td>
        <td><select class="form-control" name="item_packing[]"><option>CTN</option></select></td>
        
        <td><input type="number" class="form-control unit_price" name="unit_price[]" step='any' id="unit_price<?php echo $i; ?>" value="<?php echo $r->price; ?>"/></td>
        <!-- <td><input type="number" class="form-control dis_per" id="discount_per<?php echo $i; ?>" step='any' name="dis_per[]" value="<?php echo $r->dis_per; ?>"/></td> -->
        <!-- <td><input type="number" class="form-control dis_amt" id="discount_amt<?php echo $i; ?>" step='any' name="dis_amt[]" value="<?php echo $r->dis_amt; ?>"/></td> -->
        <!-- <td><input type="number" class="form-control dis_per2" id="discount_per2<?php echo $i; ?>" step='any' name="dis_per2[]" value="<?php echo $r->dis_per2; ?>"/></td> -->
        <!-- <td><input type="number" class="form-control dis_amt2" id="discount_amt2<?php echo $i; ?>" step='any' name="dis_amt2[]" value="<?php echo $r->dis_amt2; ?>"/></td> -->
        <!-- <td><input type="number" class="form-control final_unit_price" name="final_unit_price[]" step='any' id="final_unit_price<?php echo $i; ?>" value="<?php echo $r->unit_price; ?>"/></td> -->
       
        <td><input type="number" class="form-control total_price" id="total_price<?php echo $i; ?>" step='any' name="total_price[]" value="<?php echo $r->total; ?>"/></td>
        
        </tr>
    <?php  $i++; } ?> 
    </tbody>
        </table>
    </div>
</div>
                        