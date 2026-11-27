<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Credit notes (C, to customers) and debit notes (D, to suppliers).
 *
 * A note can be raised
 *   - against a return   (sales return / purchase return): items come from the return and are required;
 *   - against a document (invoice / GRN) without a return: items optional (value-only note allowed);
 *   - on its own          (no document): a pure value note, e.g. a rebate or price adjustment.
 *
 * Posting (all amounts in the note currency, AED = FC x rate, see Voucher_post_model):
 *   Credit note   Dr <against accounts>  Dr Output VAT (optional)   Cr customer
 *   Debit note    Dr supplier            Cr <against accounts>      Cr Input VAT (optional)
 *
 * Quantities already noted only count notes whose voucher is not cancelled.
 */
class Notes_model extends CI_Model
{
    private function cfg($kind)
    {
        return ($kind === 'D')
            ? array('vtype' => 'D', 'master' => 'debit_note_master', 'details' => 'debit_note_details', 'fk' => 'debit_note_id',
                    'doc_col' => 'grn_id', 'ret_col' => 'purchase_return_id', 'prefix' => 'ADL/D/', 'vat' => 'input',
                    'party_side' => 'Dr', 'name' => 'Debit note', 'party_word' => 'supplier', 'doc_word' => 'GRN', 'ret_word' => 'purchase return')
            : array('vtype' => 'C', 'master' => 'credit_note_master', 'details' => 'credit_note_details', 'fk' => 'credit_note_id',
                    'doc_col' => 'invoice_id', 'ret_col' => 'sales_return_id', 'prefix' => 'ADL/C/', 'vat' => 'output',
                    'party_side' => 'Cr', 'name' => 'Credit note', 'party_word' => 'customer', 'doc_word' => 'invoice', 'ret_word' => 'sales return');
    }

    /* ------------------------------------------------------------------ lookups */

    // sales returns / purchase returns that still have quantity left to note
    public function get_open_returns($kind, $include_id = 0)
    {
        $c = $this->cfg($kind);
        if ($kind === 'D') {
            $sql = "SELECT pr.return_id AS id, pr.return_code AS code, pr.return_date AS date, pr.grn_id AS doc_id,
                           g.grn_code AS doc_code, s.supplier_name AS party
                    FROM purchase_return_master pr
                    LEFT JOIN purchase_grn_master g ON g.grn_id = pr.grn_id
                    LEFT JOIN supplier_master s ON s.supplier_id = COALESCE(pr.supplier_id, g.supplier_id)
                    ORDER BY pr.return_id DESC";
        } else {
            $sql = "SELECT sr.sales_return_id AS id, CONCAT('SR-', LPAD(sr.sales_return_id, 4, '0')) AS code,
                           DATE(sr.sales_return_date) AS date, sr.invoice_id AS doc_id, i.invoice_code AS doc_code,
                           c.customer_name AS party
                    FROM sales_return_master sr
                    LEFT JOIN invoice_master i ON i.invoice_id = sr.invoice_id
                    LEFT JOIN customer_master c ON c.customer_id = i.invoice_customer
                    ORDER BY sr.sales_return_id DESC";
        }
        $out = array();
        foreach ($this->db->query($sql)->result() as $r) {
            $left = 0;
            foreach ($this->get_items($kind, (int) $r->id, 0, 0) as $it) $left += $it->available;
            if ($left > 0.0001 || (int) $r->id === (int) $include_id) $out[] = $r;
        }
        return $out;
    }

    // invoices (C) or GRNs (D) a note can be raised against
    public function get_documents($kind)
    {
        if ($kind === 'D') {
            return $this->db->query(
                "SELECT g.grn_id AS id, g.grn_code AS code, g.grn_date AS date, s.supplier_name AS party, g.currency,
                        g.grand_total AS total
                 FROM purchase_grn_master g LEFT JOIN supplier_master s ON s.supplier_id = g.supplier_id
                 ORDER BY g.grn_id DESC")->result();
        }
        return $this->db->query(
            "SELECT i.invoice_id AS id, i.invoice_code AS code, i.invoice_date AS date, c.customer_name AS party,
                    'AED' AS currency, i.grand_total AS total
             FROM invoice_master i LEFT JOIN customer_master c ON c.customer_id = i.invoice_customer
             WHERE COALESCE(i.cancelled, 0) = 0 AND COALESCE(i.invoice_status, '') <> 'Cancel'
             ORDER BY i.invoice_id DESC")->result();
    }

    /**
     * What a return / document links to: doc id, party ledger, currency + rate.
     * Returns null when not found.
     */
    public function get_source($kind, $return_id, $doc_id)
    {
        $return_id = (int) $return_id;
        $doc_id    = (int) $doc_id;
        if ($kind === 'D') {
            if ($return_id > 0) {
                $pr = $this->db->get_where('purchase_return_master', array('return_id' => $return_id))->row();
                if (!$pr) return null;
                $doc_id = (int) $pr->grn_id;
            }
            $g = $doc_id > 0 ? $this->db->get_where('purchase_grn_master', array('grn_id' => $doc_id))->row() : null;
            if (!$g) return $return_id > 0 ? (object) array('doc_id' => 0, 'party_account_id' => 0, 'currency_id' => 0, 'rate' => 1, 'doc_total' => 0) : null;
            $cur = $this->db->get_where('currency_master', array('currency_abbr' => trim((string) $g->currency)))->row();
            $gl  = $this->db->select('account_id')->order_by('account_id')->get_where('general_ledger', array('supplier_id' => (int) $g->supplier_id))->row();
            return (object) array(
                'doc_id'           => (int) $g->grn_id,
                'party_master_id'  => (int) $g->supplier_id,
                'party_account_id' => $gl ? (int) $gl->account_id : 0,
                'currency_id'      => $cur ? (int) $cur->currency_id : 0,
                'rate'             => (float) $g->currency_rate > 0 ? (float) $g->currency_rate : 1,
                'doc_total'        => (float) $g->grand_total,          // in the GRN currency
            );
        }
        if ($return_id > 0) {
            $sr = $this->db->get_where('sales_return_master', array('sales_return_id' => $return_id))->row();
            if (!$sr) return null;
            $doc_id = (int) $sr->invoice_id;
        }
        $i = $doc_id > 0 ? $this->db->get_where('invoice_master', array('invoice_id' => $doc_id))->row() : null;
        if (!$i) return null;
        $gl = $this->db->select('account_id')->order_by('account_id')->get_where('general_ledger', array('customer_id' => (int) $i->invoice_customer))->row();
        return (object) array(
            'doc_id'           => (int) $i->invoice_id,
            'party_master_id'  => (int) $i->invoice_customer,
            'party_account_id' => $gl ? (int) $gl->account_id : 0,
            'currency_id'      => 0,                                  // invoices are in AED
            'rate'             => 1,
            'doc_total'        => (float) $i->grand_total,
        );
    }

    /**
     * Items a note can carry: from the return when $return_id is given, else from the document.
     * available = source qty - qty on other live notes for the same return (or document).
     */
    public function get_items($kind, $return_id, $doc_id, $exclude_note_id = 0)
    {
        $c = $this->cfg($kind);
        $return_id = (int) $return_id;
        $doc_id    = (int) $doc_id;

        if ($kind === 'D') {
            if ($return_id > 0) {
                $rows = $this->db->query(
                    "SELECT t.product_id, im.item_name, SUM(t.qty) AS src_qty, MAX(t.price) AS price
                     FROM purchase_return_transaction t LEFT JOIN item_master im ON im.item_id = t.product_id
                     WHERE t.return_id = ? GROUP BY t.product_id, im.item_name", array($return_id))->result();
            } elseif ($doc_id > 0) {
                $rows = $this->db->query(
                    "SELECT t.product_id, im.item_name, SUM(t.rec_quantity) AS src_qty, MAX(t.price) AS price
                     FROM purchase_grn_transaction t LEFT JOIN item_master im ON im.item_id = t.product_id
                     WHERE t.grn_master_id = ? GROUP BY t.product_id, im.item_name", array($doc_id))->result();
            } else {
                return array();
            }
        } else {
            if ($return_id > 0) {
                $rows = $this->db->query(
                    "SELECT t.product_id, im.item_name, SUM(t.return_quantity) AS src_qty, MAX(t.unit_price) AS price
                     FROM sales_return_products t LEFT JOIN item_master im ON im.item_id = t.product_id
                     WHERE t.sales_return_id = ? GROUP BY t.product_id, im.item_name", array($return_id))->result();
            } elseif ($doc_id > 0) {
                $rows = $this->db->query(
                    "SELECT t.product_id, COALESCE(im.item_name, t.product_description) AS item_name,
                            SUM(t.deliver_quantity) AS src_qty,
                            MAX(CASE WHEN t.deliver_quantity > 0 THEN COALESCE(NULLIF(t.taxable_amount, 0), t.total_amount) / t.deliver_quantity ELSE t.unit_price END) AS price
                     FROM invoice_product t LEFT JOIN item_master im ON im.item_id = t.product_id
                     WHERE t.invoice_id = ? GROUP BY t.product_id, item_name", array($doc_id))->result();
            } else {
                return array();
            }
        }

        // quantity already on live notes for the same return (or the same document)
        $col = $return_id > 0 ? 'm.' . $c['ret_col'] : 'm.' . $c['doc_col'];
        $key = $return_id > 0 ? $return_id : $doc_id;
        $noted = array();
        $sql = "SELECT d.product_id, SUM(d.qty) AS q
                FROM {$c['details']} d JOIN {$c['master']} m ON m.id = d.{$c['fk']}
                WHERE $col = ? AND m.id <> ?
                  AND EXISTS (SELECT 1 FROM voucher_transaction vt
                              WHERE vt.voucher_code COLLATE utf8mb4_unicode_ci = m.voucher_code AND vt.voucher_type = ? AND vt.cancel = 0)
                GROUP BY d.product_id";
        foreach ($this->db->query($sql, array($key, (int) $exclude_note_id, $c['vtype']))->result() as $n) {
            $noted[(int) $n->product_id] = (float) $n->q;
        }

        foreach ($rows as $r) {
            $r->product_id = (int) $r->product_id;
            $r->src_qty    = round((float) $r->src_qty, 3);
            $r->noted_qty  = isset($noted[$r->product_id]) ? round($noted[$r->product_id], 3) : 0;
            $r->available  = max(0, round($r->src_qty - $r->noted_qty, 3));
            $r->price      = round((float) $r->price, 2);
        }
        return $rows;
    }

    // customer (C) or supplier (S) ledgers
    public function get_party_ledgers($kind)
    {
        $this->load->model('Accounts_model');
        return $this->Accounts_model->get_party_ledgers($kind === 'D' ? 'S' : 'C');
    }

    /* ------------------------------------------------------------------ read for edit / print */

    public function get_note($kind, $id)
    {
        $c = $this->cfg($kind);
        $m = $this->db->get_where($c['master'], array('id' => (int) $id))->row();
        if (!$m) return null;
        $m->lines = $this->db->order_by('voucher_id')->get_where('voucher_transaction',
            array('voucher_code' => $m->voucher_code, 'voucher_type' => $c['vtype']))->result();
        $m->items = $this->db->get_where($c['details'], array($c['fk'] => (int) $id))->result();
        $m->cancelled = !empty($m->lines) && (int) $m->lines[0]->cancel === 1;
        $m->date = !empty($m->lines) ? date('Y-m-d', strtotime($m->lines[0]->voucher_date)) : date('Y-m-d', strtotime($m->created_date));

        // split lines back into party / against / VAT for the form
        $vat_id = $this->_vp()->vat_ledger($c['vat']);
        $m->party_account_id = (int) ($m->party_account_id ?? 0);
        $m->against = array();
        foreach ($m->lines as $l) {
            if ((int) $l->account_id === $vat_id && (int) $m->apply_vat === 1) continue;
            if ($l->drcr_type === $c['party_side']) {
                if (!$m->party_account_id) $m->party_account_id = (int) $l->account_id;
                if ((int) $l->account_id === $m->party_account_id) continue;
            }
            $m->against[] = $l;
        }
        return $m;
    }

    private function _vp()
    {
        $this->load->model('Voucher_post_model');
        return $this->Voucher_post_model;
    }

    /* ------------------------------------------------------------------ save */

    /**
     * Creates ($note_id = 0) or replaces a note from $p (the posted form).
     * Returns array('ok' => bool, 'msg' => string, 'id' => int, 'voucher_code' => string).
     */
    public function save($kind, $p, $note_id = 0)
    {
        $kind = ($kind === 'D') ? 'D' : 'C';
        $c    = $this->cfg($kind);
        $vp   = $this->_vp();
        $this->load->helper('account');
        $fail = function ($m) { return array('ok' => false, 'msg' => $m); };

        $old = null;
        if ($note_id > 0) {
            $old = $this->get_note($kind, $note_id);
            if (!$old)            return $fail($c['name'] . ' not found.');
            if ($old->cancelled)  return $fail('This ' . strtolower($c['name']) . ' is cancelled and can not be edited.');
        }

        // ---- header
        $date = acc_parse_date(isset($p['v_date']) ? $p['v_date'] : '');
        if ($date === '') return $fail('Enter a valid date.');
        $branch_id = (int) (isset($p['branch_id']) ? $p['branch_id'] : 0);
        if ($branch_id <= 0) return $fail('Select the branch.');
        $err = voucher_period_error($date, $branch_id, $old ? $old->voucher_code : null, $old ? $c['vtype'] : null);
        if ($err !== '') return $fail($err);

        $cur = $vp->currency(isset($p['currency_id']) ? $p['currency_id'] : 0, isset($p['exchange_rate']) ? $p['exchange_rate'] : 0);
        if (is_string($cur)) return $fail($cur);
        list($currency_id, $rate, $is_base) = $cur;

        // ---- link to a return / document (both optional)
        $return_id = (int) (isset($p['return_id']) ? $p['return_id'] : 0);
        $doc_id    = (int) (isset($p['doc_id']) ? $p['doc_id'] : 0);
        $src = null;
        if ($return_id > 0 || $doc_id > 0) {
            $src = $this->get_source($kind, $return_id, $return_id > 0 ? 0 : $doc_id);
            if (!$src) return $fail('The selected ' . ($return_id > 0 ? $c['ret_word'] : $c['doc_word']) . ' was not found.');
            if ($return_id > 0 && $doc_id > 0 && $src->doc_id && $doc_id !== (int) $src->doc_id) {
                return $fail('The ' . $c['ret_word'] . ' belongs to a different ' . $c['doc_word'] . '.');
            }
            if ($src->doc_id) $doc_id = (int) $src->doc_id;
        }

        // ---- party
        $party_id = (int) (isset($p['party_id']) ? $p['party_id'] : 0);
        $this->load->model('Accounts_model');
        if ($this->Accounts_model->get_party_type($party_id) !== ($kind === 'D' ? 'S' : 'C')) {
            return $fail('Select the ' . $c['party_word'] . ' ledger.');
        }
        $pgl = $this->db->select('customer_id, supplier_id')->get_where('general_ledger', array('account_id' => $party_id))->row();
        $party_master = $pgl ? (int) ($kind === 'D' ? $pgl->supplier_id : $pgl->customer_id) : 0;
        if ($src && !empty($src->party_master_id) && $party_master !== (int) $src->party_master_id) {
            return $fail('The ' . $c['party_word'] . ' does not match the selected ' . ($return_id > 0 ? $c['ret_word'] : $c['doc_word']) . '.');
        }

        // ---- against lines (one amount column, in the note currency)
        $vat_id = $vp->vat_ledger($c['vat']);
        $apply_vat = !empty($p['apply_vat']);
        $against = $vp->read_lines(isset($p['line_account']) ? $p['line_account'] : array(), array(),
                                   isset($p['line_amount']) ? $p['line_amount'] : array(), $rate, $is_base);
        if (is_string($against)) return $fail($against);
        if (empty($against)) return $fail('Enter at least one ' . ($kind === 'D' ? 'credit' : 'debit') . ' account with an amount.');
        foreach ($against as $l) {
            if ((int) $l['account_id'] === $party_id) return $fail('The ' . $c['party_word'] . ' ledger can not also be an against account.');
            if ($apply_vat && (int) $l['account_id'] === $vat_id) return $fail('VAT is added automatically; remove the VAT ledger from the lines or untick VAT.');
        }
        $net_fc = $vp->total($against, 'fc');

        // ---- items
        $items = array();
        $item_total = 0.0;
        $avail = array();
        if ($src) {
            foreach ($this->get_items($kind, $return_id, $return_id > 0 ? 0 : $doc_id, $note_id) as $it) $avail[$it->product_id] = $it;
        }
        $qtys   = isset($p['item_qty']) ? (array) $p['item_qty'] : array();
        $prices = isset($p['item_price']) ? (array) $p['item_price'] : array();
        foreach ($qtys as $pid => $q) {
            $pid = (int) $pid;
            $q   = round((float) $q, 3);
            if ($q <= 0) continue;
            if (!isset($avail[$pid])) return $fail('An item does not belong to the selected ' . ($return_id > 0 ? $c['ret_word'] : $c['doc_word']) . '.');
            if ($q > $avail[$pid]->available + 0.0005) {
                return $fail('Quantity for ' . $avail[$pid]->item_name . ' is more than the ' . number_format($avail[$pid]->available, 2) . ' still available.');
            }
            $price = round((float) (isset($prices[$pid]) ? $prices[$pid] : $avail[$pid]->price), 2);
            if ($price < 0) return $fail('Item prices can not be negative.');
            $line = round($q * $price, 2);
            $item_total += $line;
            $items[] = array('product_id' => $pid, 'qty' => $q, 'price' => $price, 'total' => $line);
        }
        $item_total = round($item_total, 2);
        if ($return_id > 0 && empty($items)) return $fail('Enter the returned quantity for at least one item.');
        if (!empty($items) && abs($item_total - $net_fc) >= 0.01) {
            return $fail('The items total ' . number_format($item_total, 2) . ' must equal the note amount before VAT ' . number_format($net_fc, 2) . '.');
        }

        // ---- VAT and the party line
        $vat_rate = $vp->vat_rate($date);
        $vat_fc   = $apply_vat ? round($net_fc * $vat_rate / 100, 2) : 0.0;
        if ($apply_vat && !$vat_id) return $fail('The ' . strtoupper($c['vat']) . ' VAT ledger is not set up.');
        $vat_lines = $vat_fc > 0 ? array(array('account_id' => $vat_id, 'fc' => $vat_fc, 'amount' => round($vat_fc * $rate, 2))) : array();
        $gross_fc  = round($net_fc + $vat_fc, 2);
        $party     = array(array('account_id' => $party_id, 'fc' => $gross_fc, 'amount' => round($gross_fc * $rate, 2)));

        if ($kind === 'C') { $dr = array_merge($against, $vat_lines); $cr = $party; }
        else               { $dr = $party; $cr = array_merge($against, $vat_lines); }
        if (($e = $vp->balance($dr, $cr)) !== '') return $fail($e);

        $gross_aed = ($kind === 'C') ? $vp->total($cr) : $vp->total($dr);
        $vat_aed   = $vat_fc > 0 ? $vp->total($vat_lines) : 0.0;
        // pick the VAT line's adjusted amount if the rounding fix moved it
        foreach (($kind === 'C' ? $dr : $cr) as $l) if ($vat_fc > 0 && (int) $l['account_id'] === $vat_id) $vat_aed = $l['amount'];
        $net_aed = round($gross_aed - $vat_aed, 2);

        // ---- the note can not credit / debit more than the document is worth
        if ($src && $src->doc_total > 0) {
            // everything is compared in the document's currency: a note in that currency by its FC total,
            // any other note by its AED total converted at the document's rate
            $doc_cur  = $src->currency_id ?: $vp->base_currency_id();
            $doc_rate = $src->rate > 0 ? (float) $src->rate : 1.0;
            $other = $this->db->query(
                "SELECT COALESCE(SUM(CASE WHEN m.currency_id = ? THEN COALESCE(m.fc_grand_total, m.grand_total)
                                          ELSE m.grand_total / ? END), 0) AS t
                 FROM {$c['master']} m
                 WHERE m.{$c['doc_col']} = ? AND m.id <> ?
                   AND EXISTS (SELECT 1 FROM voucher_transaction vt WHERE vt.voucher_code COLLATE utf8mb4_unicode_ci = m.voucher_code AND vt.voucher_type = ? AND vt.cancel = 0)",
                array($doc_cur, $doc_rate, $doc_id, (int) $note_id, $c['vtype']))->row()->t;
            $mine = ((int) $currency_id === (int) $doc_cur) ? $gross_fc : round($gross_aed / $doc_rate, 2);
            if ($mine + (float) $other > $src->doc_total + 0.01) {
                return $fail('Notes against this ' . $c['doc_word'] . ' would total ' . number_format($mine + (float) $other, 2)
                    . ', more than its value ' . number_format($src->doc_total, 2) . '.');
            }
        }

        // ---- write
        $uid   = (int) $this->session->userdata('user_id');
        $vtime = isset($p['vtime']) && preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', $p['vtime']) ? date('H:i:s', strtotime($p['vtime'])) : date('H:i:s');
        $cost_center = !empty($p['cost_center_id']) && $p['cost_center_id'] !== 'NULL' ? (int) $p['cost_center_id'] : null;

        $this->db->trans_start();
        $code = $old ? $old->voucher_code : $vp->next_code($c['prefix'] . date('y', strtotime($date)) . '/', $c['vtype']);
        if ($old) {
            $this->db->where('voucher_code', $code)->where('voucher_type', $c['vtype'])->delete('voucher_transaction');
            $this->db->where($c['fk'], (int) $note_id)->delete($c['details']);
        }

        $master = array(
            'voucher_code'     => $code,
            $c['doc_col']      => $doc_id ?: null,
            $c['ret_col']      => $return_id ?: null,
            'party_account_id' => $party_id,
            'branch_id'        => $branch_id,
            'currency_id'      => $currency_id,
            'exchange_rate'    => $rate,
            'cost_center_id'   => $cost_center ?: 0,          // NOT NULL in credit_note_master
            'apply_vat'        => $apply_vat ? 1 : 0,
            'vat_rate'         => $apply_vat ? $vat_rate : null,
            'vat_amount'       => $vat_aed,
            'base_amount'      => $net_aed,
            'grand_total'      => $gross_aed,
            'fc_grand_total'   => $gross_fc,
            'narration'        => isset($p['narration']) ? trim((string) $p['narration']) : '',
        );
        if ($old) {
            $this->db->where('id', (int) $note_id)->update($c['master'], $master);
            $id = (int) $note_id;
        } else {
            $master['created_date'] = date('Y-m-d H:i:s');
            $master['created_by']   = $uid;
            $this->db->insert($c['master'], $master);
            $id = (int) $this->db->insert_id();
        }

        $common = array(
            'voucher_code'    => $code,
            'voucher_date'    => $date . ' ' . $vtime,
            'voucher_type'    => $c['vtype'],
            'trans_type'      => $c['vtype'],
            'trans_id'        => $doc_id ?: null,
            'narration'       => $master['narration'],
            'recordCreatedBy' => $uid,
            'branch_id'       => $branch_id,
            'currency_id'     => $currency_id,
            'exchange_rate'   => $rate,
            'cost_center_id'  => $cost_center,
            'cancel'          => 0,
        );
        $vp->insert_lines($dr, 'Dr', $common);
        $vp->insert_lines($cr, 'Cr', $common);

        foreach ($items as $it) {
            $row = array($c['fk'] => $id, $c['ret_col'] => $return_id ?: null,
                         'product_id' => $it['product_id'], 'qty' => $it['qty'], 'price' => $it['price'], 'total' => $it['total']);
            $row[$c['doc_col']] = $doc_id ?: 0;               // NOT NULL in the detail tables
            $this->db->insert($c['details'], $row);
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) return $fail('The ' . strtolower($c['name']) . ' could not be saved. Nothing was changed.');
        return array('ok' => true, 'id' => $id, 'voucher_code' => $code,
                     'msg' => $c['name'] . ' ' . $code . ($old ? ' updated' : ' saved') . ' for ' . number_format($gross_aed, 2) . ' AED.');
    }
}
