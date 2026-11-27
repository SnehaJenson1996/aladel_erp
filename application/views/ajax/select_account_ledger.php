<option value="">Select Ledger Account</option>

<?php if (!empty($ledger_records)): ?>
    <?php foreach ($ledger_records as $row): ?>
        <option value="<?php echo $row->account_id; ?>">
            <?php echo htmlspecialchars($row->account_name); ?>
        </option>
    <?php endforeach; ?>
<?php endif; ?>