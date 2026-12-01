<?php // Expects $file (name inside public/employee/) ?>
<?php if (!empty($file)): $url = base_url('public/employee/' . $file); ?>
    <div style="margin-bottom:8px;">
        <?php if (strtolower(pathinfo($file, PATHINFO_EXTENSION)) !== 'pdf'): ?>
            <a href="<?= $url ?>" target="_blank"><img src="<?= $url ?>" width="80" style="border:1px solid #ddd; padding:3px;"></a><br>
        <?php endif; ?>
        <a href="<?= $url ?>" target="_blank"><i class="fa fa-eye"></i> View</a> &nbsp;
        <a href="<?= $url ?>" download><i class="fa fa-download"></i> Download</a>
    </div>
<?php endif; ?>
