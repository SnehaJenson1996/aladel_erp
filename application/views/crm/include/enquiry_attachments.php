<?php // Saved location link and files of an enquiry. $can_remove adds a "Remove" tick box per file. ?>
<div class="form-group">
    <label>Location Link</label><br>
    <?php if (!empty($enquiry_data['location_link'])): ?>
        <a href="<?= html_escape($enquiry_data['location_link']) ?>" target="_blank" rel="noopener noreferrer">
            <i class="fa fa-map-marker"></i> Open Map
        </a>
    <?php else: ?>
        <span class="text-muted">Not added</span>
    <?php endif; ?>
</div>
<div class="form-group">
    <label>Files</label>
    <?php if (empty($enquiry_files)): ?>
        <br><span class="text-muted">No files uploaded</span>
    <?php else: ?>
        <ul class="list-unstyled">
            <?php foreach ($enquiry_files as $f): ?>
                <li>
                    <a href="<?= base_url('public/enquiry_files/' . $f->file_path) ?>" target="_blank">
                        <i class="fa fa-paperclip"></i> <?= html_escape($f->file_title) ?>
                    </a>
                    <?php if (!empty($can_remove)): ?>
                        <label class="ml-3 text-danger">
                            <input type="checkbox" name="remove_files[]" value="<?= (int) $f->attachment_id ?>"> Remove
                        </label>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
