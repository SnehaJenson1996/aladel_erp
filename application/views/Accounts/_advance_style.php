<style>
  /* shared by advance_entry, advance_register and advance_apply */
  .adv { font-size: 13px; color: #343a40; }
  .adv h2 { margin: 0 0 2px; font-size: 18px; font-weight: 700; }
  .adv .adv-sub { margin: 0 0 14px; color: #6c757d; }
  .adv .adv-head { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 10px; }
  .adv .adv-sec { margin: 16px 0 8px; font-weight: 700; color: #1f4e79; border-bottom: 1px solid #dee2e6; padding-bottom: 4px; }
  .adv .adv-tabs { display: flex; gap: 6px; margin: 0 0 16px; border-bottom: 1px solid #dee2e6; }
  .adv .adv-tabs a { padding: 8px 16px; color: #495057; text-decoration: none; border: 1px solid transparent; border-bottom: 0; border-radius: 4px 4px 0 0; }
  .adv .adv-tabs a.on { background: #fff; border-color: #dee2e6; color: #1f4e79; font-weight: 700; margin-bottom: -1px; }
  .adv .adv-box { margin: 0 0 16px; padding: 10px 14px; background: #f4f8fc; border: 1px solid #d6e4f0; border-radius: 4px; }
  .adv label { font-weight: 600; margin-bottom: 4px; }
  .adv .req { color: #dc3545; }
  .adv table.adv-table { width: 100%; border-collapse: collapse; min-width: 860px; }
  .adv .adv-table th, .adv .adv-table td { border: 1px solid #dee2e6; padding: 6px 8px; vertical-align: middle; }
  .adv .adv-table thead th { background: #f1f3f5; text-align: center; white-space: nowrap; }
  .adv .adv-table td.num { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
  .adv .adv-table td.ctr { text-align: center; }
  .adv .adv-table tfoot td { font-weight: 700; background: #f1f3f5; }
  .adv .adv-table small { display: block; color: #6c757d; }
  .adv .adv-table tr.rev td { color: #adb5bd; text-decoration: line-through; }
  .adv .adv-table input.amt { text-align: right; min-width: 110px; }
  .adv .adv-pill { display: inline-block; padding: 1px 8px; border-radius: 10px; background: #e9ecef; font-size: 12px; white-space: nowrap; }
  .adv .adv-pill.open { background: #fff3cd; color: #664d03; }
  .adv .adv-pill.done { background: #d1e7dd; color: #0f5132; }
  .adv .adv-act { margin: 1px 0; }
  .adv form.inline { display: inline; }
  .adv .adv-sum { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 10px 18px; margin: 0 0 8px; }
  @media (max-width: 767px) { .adv .adv-sum { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  .adv .adv-sum dt { font-size: 12px; font-weight: 400; color: #6c757d; }
  .adv .adv-sum dd { margin: 2px 0 0; font-size: 14px; font-variant-numeric: tabular-nums; }
  .adv .adv-sum dd.big { font-size: 16px; font-weight: 700; color: #1f4e79; }
  .adv .adv-left { margin-top: 8px; color: #495057; }
  .adv .adv-left.bad { color: #b02a37; font-weight: 700; }
</style>
<?php if ($this->session->flashdata('success')) { ?>
  <div class="alert alert-success"><?php echo htmlspecialchars((string) $this->session->flashdata('success')); ?></div>
<?php } ?>
<?php if ($this->session->flashdata('error')) { ?>
  <div class="alert alert-danger"><?php echo htmlspecialchars((string) $this->session->flashdata('error')); ?></div>
<?php } ?>
