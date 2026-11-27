<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * UAE FTA VAT Return (Form VAT 201).
 *
 * Box layout (as on the EmaraTax VAT 201 form):
 *   VAT on sales and all other outputs   1a-1g standard rated supplies per emirate, 2 tourist refunds,
 *                                         3 reverse charge supplies, 4 zero rated, 5 exempt,
 *                                         6 goods imported into the UAE, 7 adjustments to imports, 8 totals
 *   VAT on expenses and all other inputs  9 standard rated expenses, 10 reverse charge supplies, 11 totals
 *   Net VAT due                           12 total due tax, 13 total recoverable tax, 14 payable / (refundable)
 *
 * Where the figures come from:
 *   Sales invoices (invoice_master)        Box 1 (VAT charged) or Box 4 (no VAT charged)
 *   Purchase GRNs (purchase_grn_master)    Box 9 (VAT charged by the supplier);
 *                                          Overseas supplier without VAT -> Box 6 + Box 10 (reverse charge)
 *   Every other voucher that posts to an Input / Output VAT ledger (credit notes, debit notes, payments,
 *   expense entries, contra, receipts): its VAT movement, with the taxable value taken from the
 *   non-VAT lines on the same side. Journal vouchers (J) go to the Adjustment column.
 *   Sales invoice (S) and GRN (G) vouchers are skipped there because the documents above already count them.
 *   Vouchers that only move VAT to a settlement / bank ledger (VAT paid to FTA) are left out and listed.
 */
class Vat_return_model extends CI_Model
{
    const EMIRATES = array(
        '1a' => 'Abu Dhabi',
        '1b' => 'Dubai',
        '1c' => 'Sharjah',
        '1d' => 'Ajman',
        '1e' => 'Umm Al Quwain',
        '1f' => 'Ras Al Khaimah',
        '1g' => 'Fujairah',
    );

    /** Emirate name (any spelling) -> box code 1a..1g, or '' when not recognised. */
    public function emirate_box($name)
    {
        $n = strtolower(preg_replace('/[^a-z]/i', '', (string) $name));
        if ($n === '') return '';
        $map = array(
            '1a' => array('abudhabi', 'abudabi', 'auh', 'alain'),
            '1b' => array('dubai', 'dxb'),
            '1c' => array('sharjah', 'shj', 'sharja'),
            '1d' => array('ajman'),
            '1e' => array('ummalquwain', 'ummalqaiwain', 'uaq', 'ummalquwein'),
            '1f' => array('rasalkhaimah', 'rak', 'rasalkhaima'),
            '1g' => array('fujairah', 'fujeirah', 'fujaira'),
        );
        foreach ($map as $box => $keys) {
            foreach ($keys as $k) {
                if ($n === $k || strpos($n, $k) !== false) return $box;
            }
        }
        return '';
    }

    /** VAT rate in force on $date (vat_master), default 5%. */
    public function vat_rate($date)
    {
        $row = $this->db->select('vat_percent')->where('applicable_date <=', $date)
            ->order_by('applicable_date', 'DESC')->limit(1)->get('vat_master')->row();
        return ($row && (float) $row->vat_percent > 0) ? (float) $row->vat_percent : 5.0;
    }

    /** Input / Output VAT control ledgers: ['input' => [ids], 'output' => [ids]]. */
    public function vat_ledgers()
    {
        $rows = $this->db->select('account_id, account_name')
            ->like('account_name', 'vat', 'both')->get('general_ledger')->result();
        $out = array('input' => array(), 'output' => array());
        foreach ($rows as $r) {
            $n = strtolower($r->account_name);
            if (strpos($n, 'input') !== false)  $out['input'][]  = (int) $r->account_id;
            if (strpos($n, 'output') !== false) $out['output'][] = (int) $r->account_id;
        }
        return $out;
    }

    /** Return header: legal name, TRN and establishment emirate for the branch (or the company). */
    public function get_header($branch_id = 0)
    {
        $company = $this->db->get('company_master', 1)->row();
        $h = array(
            'name'     => $company ? $company->company_name : '',
            'trn'      => $company ? (string) $company->company_trn : '',
            'address'  => $company ? trim($company->company_address . ', ' . $company->company_city) : '',
            'emirate'  => $company ? (string) $company->company_state : '',
            'branch'   => '',
            'header'   => '',
            'footer'   => '',
        );
        if ((int) $branch_id > 0) {
            $b = $this->db->get_where('branch_master', array('branch_id' => (int) $branch_id))->row();
            if ($b) {
                $h['branch']  = $b->branch_name;
                $h['name']    = $b->branch_name;
                $h['trn']     = $b->branch_trn ?: $h['trn'];
                $h['address'] = $b->branch_address ?: $h['address'];
                $h['emirate'] = $b->branch_location ?: $h['emirate'];
                $h['header']  = $b->branch_header;
                $h['footer']  = $b->branch_footer;
            }
        } else {
            // no branch chosen: print with the head office (lowest id) banner
            $b = $this->db->order_by('branch_id', 'ASC')->limit(1)->get('branch_master')->row();
            if ($b) {
                $h['header'] = $b->branch_header;
                $h['footer'] = $b->branch_footer;
                if ($h['trn'] === '') $h['trn'] = (string) $b->branch_trn;
            }
        }
        return $h;
    }

    /**
     * Builds the VAT 201 return.
     *
     * @param string $from     Y-m-d
     * @param string $to       Y-m-d
     * @param int    $branch_id 0 = all branches
     * @param string $basis    'branch' (emirate of the branch making the supply - FTA guidance) or 'customer'
     */
    public function get_vat201($from, $to, $branch_id = 0, $basis = 'branch')
    {
        $branch_id = (int) $branch_id;
        $basis     = ($basis === 'customer') ? 'customer' : 'branch';
        $rate      = $this->vat_rate($to);
        $header    = $this->get_header($branch_id);

        $branch_emirate = array();
        foreach ($this->db->select('branch_id, branch_location')->get('branch_master')->result() as $b) {
            $branch_emirate[(int) $b->branch_id] = $this->emirate_box($b->branch_location);
        }
        $default_box = $this->emirate_box($header['emirate']);

        // pick the emirate box for a supply, falling back the other way, then to the company emirate
        $pick = function ($branch, $customer_emirate) use ($basis, $branch_emirate, $default_box) {
            $b = isset($branch_emirate[(int) $branch]) ? $branch_emirate[(int) $branch] : '';
            $c = $this->emirate_box($customer_emirate);
            $first  = ($basis === 'branch') ? $b : $c;
            $second = ($basis === 'branch') ? $c : $b;
            return $first ?: ($second ?: $default_box);
        };

        $boxes = $this->_empty_boxes();
        $details = array();
        $warnings = array();
        $excluded = array();
        $unassigned = array('amount' => 0, 'vat' => 0, 'adj' => 0);

        $add = function ($box, $amount, $vat, $adj, $row) use (&$boxes, &$details, &$unassigned) {
            if ($box === '') {
                $unassigned['amount'] += $amount;
                $unassigned['vat']    += $vat;
                $unassigned['adj']    += $adj;
                $row['box'] = '1?';
            } else {
                $boxes[$box]['amount'] += $amount;
                $boxes[$box]['vat']    += $vat;
                $boxes[$box]['adj']    += $adj;
                $row['box'] = $box;
            }
            $row['amount'] = round($amount, 2);
            $row['vat']    = round($vat, 2);
            $row['adj']    = round($adj, 2);
            $details[] = $row;
        };

        /* ---------- 1. Sales invoices -> Box 1 / Box 4 ---------- */
        $sql = "SELECT i.invoice_id, i.invoice_code, i.invoice_date, i.branch_id, i.vat_amount, i.grand_total,
                       c.customer_name, c.customer_TR_no, c.emirate
                FROM invoice_master i
                LEFT JOIN customer_master c ON c.customer_id = i.invoice_customer
                WHERE COALESCE(i.cancelled, 0) = 0
                  AND COALESCE(i.invoice_status, '') <> 'Cancel'
                  AND i.invoice_date BETWEEN ? AND ?";
        $params = array($from, $to);
        if ($branch_id > 0) { $sql .= " AND i.branch_id = ?"; $params[] = $branch_id; }
        $sql .= " ORDER BY i.invoice_date, i.invoice_code";

        foreach ($this->db->query($sql, $params)->result() as $r) {
            $vat     = (float) $r->vat_amount;
            $taxable = (float) $r->grand_total - $vat;   // grand_total - VAT is the value VAT was charged on
            $row = array(
                'source' => 'Sales Invoice', 'doc' => $r->invoice_code, 'date' => $r->invoice_date,
                'party' => $r->customer_name, 'trn' => $r->customer_TR_no, 'emirate' => $r->emirate,
            );
            if (abs($vat) >= 0.005) {
                $add($pick($r->branch_id, $r->emirate), $taxable, $vat, 0, $row);
            } else {
                $add('4', $taxable, 0, 0, $row);
            }
        }

        /* ---------- 2. Purchase GRNs -> Box 9, or Box 6 + Box 10 for overseas suppliers ---------- */
        $sql = "SELECT g.grn_id, g.grn_code, g.grn_date, g.invoice_no, g.branch_id, g.vat_amt, g.grand_total,
                       g.currency, COALESCE(NULLIF(g.currency_rate, 0), 1) AS fx,
                       s.supplier_name, s.trn_no, s.supplier_type
                FROM purchase_grn_master g
                LEFT JOIN supplier_master s ON s.supplier_id = g.supplier_id
                WHERE g.grn_date BETWEEN ? AND ?";
        $params = array($from, $to);
        if ($branch_id > 0) { $sql .= " AND g.branch_id = ?"; $params[] = $branch_id; }
        $sql .= " ORDER BY g.grn_date, g.grn_code";

        foreach ($this->db->query($sql, $params)->result() as $g) {
            $fx      = (float) $g->fx;
            $vat     = (float) $g->vat_amt * $fx;
            $taxable = ((float) $g->grand_total - (float) $g->vat_amt) * $fx;
            $row = array(
                'source' => 'Purchase GRN', 'doc' => $g->grn_code . ($g->invoice_no ? ' (Inv ' . $g->invoice_no . ')' : ''),
                'date' => $g->grn_date, 'party' => $g->supplier_name, 'trn' => $g->trn_no, 'emirate' => '',
            );
            if (abs($vat) >= 0.005) {
                $add('9', $taxable, $vat, 0, $row);
            } elseif (strtolower(trim((string) $g->supplier_type)) === 'overseas') {
                // import: VAT is self-accounted (due in Box 6) and recovered in Box 10
                $rc = round($taxable * $rate / 100, 2);
                $add('6', $taxable, $rc, 0, $row);
                $add('10', $taxable, $rc, 0, $row);
            }
            // local purchases without VAT (unregistered supplier, zero rated, exempt) are not reported
        }

        /* ---------- 3. Other vouchers posting to the VAT ledgers ---------- */
        $vl = $this->vat_ledgers();
        $vat_ids = array_merge($vl['input'], $vl['output']);
        if (empty($vl['output'])) $warnings[] = 'No OUTPUT VAT ledger was found in the chart of accounts.';
        if (empty($vl['input']))  $warnings[] = 'No INPUT VAT ledger was found in the chart of accounts.';

        if (!empty($vat_ids)) {
            $in_list = implode(',', array_map('intval', $vat_ids));
            $vouchers = $this->db->query(
                "SELECT DISTINCT voucher_code, voucher_type
                 FROM voucher_transaction
                 WHERE cancel = 0 AND account_id IN ($in_list)
                   AND COALESCE(voucher_type, '') NOT IN ('S', 'G', 'YE')
                   AND DATE(voucher_date) BETWEEN ? AND ?",
                array($from, $to)
            )->result();

            foreach ($vouchers as $v) {
                $res = $this->_voucher_vat($v->voucher_code, $v->voucher_type, $vl);
                if ($res === null) continue;

                if ($branch_id > 0 && (int) $res['branch_id'] !== $branch_id) {
                    if ((int) $res['branch_id'] === 0) {
                        $excluded[] = $res + array('reason' => 'No branch on the voucher');
                    }
                    continue;
                }
                if ($res['settlement']) {
                    $excluded[] = $res + array('reason' => 'VAT settlement / transfer (no taxable line)');
                    continue;
                }

                $row = array(
                    'source' => $res['label'], 'doc' => $res['voucher_code'], 'date' => $res['date'],
                    'party' => $res['party'], 'trn' => $res['party_trn'], 'emirate' => $res['party_emirate'],
                );
                $is_adj = ($res['voucher_type'] === 'J');

                if (abs($res['out_vat']) >= 0.005) {
                    $box = $pick($res['branch_id'], $res['party_emirate']);
                    if ($is_adj) $add($box, 0, 0, $res['out_vat'], $row);
                    else         $add($box, $res['out_base'], $res['out_vat'], 0, $row);
                }
                if (abs($res['in_vat']) >= 0.005) {
                    if ($is_adj) $add('9', 0, 0, $res['in_vat'], $row);
                    else         $add('9', $res['in_base'], $res['in_vat'], 0, $row);
                }
            }
        }

        /* ---------- totals ---------- */
        foreach ($boxes as $k => $b) {
            $boxes[$k]['amount'] = round($b['amount'], 2);
            $boxes[$k]['vat']    = round($b['vat'], 2);
            $boxes[$k]['adj']    = round($b['adj'], 2);
        }
        foreach (array('amount', 'vat', 'adj') as $f) $unassigned[$f] = round($unassigned[$f], 2);

        $out_keys = array('1a', '1b', '1c', '1d', '1e', '1f', '1g', '2', '3', '4', '5', '6', '7');
        foreach (array('amount', 'vat', 'adj') as $f) {
            $t = $unassigned[$f];
            foreach ($out_keys as $k) $t += ($k === '2' && $f !== 'adj') ? -$boxes[$k][$f] : $boxes[$k][$f];
            $boxes['8'][$f] = round($t, 2);
        }
        foreach (array('amount', 'vat', 'adj') as $f) {
            $boxes['11'][$f] = round($boxes['9'][$f] + $boxes['10'][$f], 2);
        }

        $due         = round($boxes['8']['vat'] + $boxes['8']['adj'], 2);
        $recoverable = round($boxes['11']['vat'] + $boxes['11']['adj'], 2);
        $net = array(
            '12' => $due,
            '13' => $recoverable,
            '14' => round($due - $recoverable, 2),
        );

        /* ---------- checks ---------- */
        if (abs($unassigned['amount']) + abs($unassigned['vat']) >= 0.01) {
            $warnings[] = 'Some standard rated supplies have no recognisable emirate (customer emirate / branch location). '
                . 'They are counted in Box 8 but not in 1a-1g. Fix the emirate on those customers or branches.';
        }
        $warnings = array_merge($warnings, $this->_return_warnings($from, $to, $branch_id));

        return array(
            'header'     => $header,
            'from'       => $from,
            'to'         => $to,
            'branch_id'  => $branch_id,
            'basis'      => $basis,
            'rate'       => $rate,
            'boxes'      => $boxes,
            'unassigned' => $unassigned,
            'net'        => $net,
            'details'    => $details,
            'excluded'   => $excluded,
            'gl'         => $this->_gl_check($from, $to, $branch_id, $vl, $boxes),
            'warnings'   => $warnings,
        );
    }

    private function _empty_boxes()
    {
        $labels = array(
            '2'  => 'Tax refunds provided to tourists under the Tax Refunds for Tourists Scheme',
            '3'  => 'Supplies subject to the reverse charge provisions',
            '4'  => 'Zero rated supplies',
            '5'  => 'Exempt supplies',
            '6'  => 'Goods imported into the UAE',
            '7'  => 'Adjustments to goods imported into the UAE',
            '8'  => 'Totals',
            '9'  => 'Standard rated expenses',
            '10' => 'Supplies subject to the reverse charge provisions',
            '11' => 'Totals',
        );
        $boxes = array();
        foreach (self::EMIRATES as $k => $e) {
            $boxes[$k] = array('label' => 'Standard rated supplies in ' . $e, 'amount' => 0, 'vat' => 0, 'adj' => 0);
        }
        foreach ($labels as $k => $l) {
            $boxes[$k] = array('label' => $l, 'amount' => 0, 'vat' => 0, 'adj' => 0);
        }
        return $boxes;
    }

    /**
     * VAT effect of one voucher.
     * out_vat  > 0 = output VAT charged, < 0 = output VAT reduced (credit note)
     * in_vat   > 0 = input VAT claimed,  < 0 = input VAT reduced (debit note)
     * *_base   taxable value from the non-VAT lines on the same side as the VAT line, same sign as the VAT.
     */
    private function _voucher_vat($code, $type, $vl)
    {
        $lines = $this->db->query(
            "SELECT vt.account_id, vt.drcr_type, vt.amount, vt.voucher_date, vt.branch_id, vt.narration,
                    gl.account_name, gl.customer_id, gl.supplier_id
             FROM voucher_transaction vt
             LEFT JOIN general_ledger gl ON gl.account_id = vt.account_id
             WHERE vt.voucher_code = ? AND vt.voucher_type = ? AND vt.cancel = 0",
            array($code, $type)
        )->result();
        if (empty($lines)) return null;

        $in  = array_flip($vl['input']);
        $outl = array_flip($vl['output']);
        $out_vat = 0; $in_vat = 0;
        $side_tot = array('Dr' => 0, 'Cr' => 0);   // non-VAT lines per side
        $branch = 0; $date = null;
        $party_ledger = null;

        foreach ($lines as $l) {
            $amt = (float) $l->amount;
            $dc  = (strtolower($l->drcr_type) === 'dr' || strtolower($l->drcr_type) === 'debit') ? 'Dr' : 'Cr';
            $aid = (int) $l->account_id;
            if (isset($outl[$aid]))      $out_vat += ($dc === 'Cr') ? $amt : -$amt;
            elseif (isset($in[$aid]))    $in_vat  += ($dc === 'Dr') ? $amt : -$amt;
            else                         $side_tot[$dc] += $amt;

            if ((int) $l->branch_id > 0) $branch = (int) $l->branch_id;
            if ($date === null) $date = date('Y-m-d', strtotime($l->voucher_date));
            if ($party_ledger === null && ((int) $l->customer_id > 0 || (int) $l->supplier_id > 0)) $party_ledger = $l;
        }

        $label = array(
            'C' => 'Contra / Credit Note', 'D' => 'Debit Note', 'N' => 'Contra', 'J' => 'Journal',
            'P' => 'Payment', 'R' => 'Receipt', 'EX' => 'Expense Entry',
        );
        $label = isset($label[$type]) ? $label[$type] : 'Voucher ' . $type;

        // credit / debit note masters carry the branch and the original document
        $party = ''; $party_trn = ''; $party_emirate = '';
        if ($type === 'C') {
            $cn = $this->db->query(
                "SELECT cn.branch_id, i.branch_id AS inv_branch, c.customer_name, c.customer_TR_no, c.emirate
                 FROM credit_note_master cn
                 LEFT JOIN invoice_master i ON i.invoice_id = cn.invoice_id
                 LEFT JOIN customer_master c ON c.customer_id = i.invoice_customer
                 WHERE cn.voucher_code = ? ORDER BY cn.id DESC LIMIT 1", array($code))->row();
            if ($cn) {
                $label = 'Credit Note';
                $branch = (int) $cn->branch_id ?: ((int) $cn->inv_branch ?: $branch);
                $party = $cn->customer_name; $party_trn = $cn->customer_TR_no; $party_emirate = $cn->emirate;
            } else {
                $label = 'Contra';
            }
        } elseif ($type === 'D') {
            $dn = $this->db->query(
                "SELECT dn.branch_id, s.supplier_name, s.trn_no
                 FROM debit_note_master dn
                 LEFT JOIN purchase_grn_master g ON g.grn_id = dn.grn_id
                 LEFT JOIN supplier_master s ON s.supplier_id = g.supplier_id
                 WHERE dn.voucher_code = ? ORDER BY dn.id DESC LIMIT 1", array($code))->row();
            if ($dn) {
                $branch = (int) $dn->branch_id ?: $branch;
                $party = $dn->supplier_name; $party_trn = $dn->trn_no;
            }
        }
        if ($party === '' && $party_ledger) {
            $party = $party_ledger->account_name;
            if ((int) $party_ledger->customer_id > 0) {
                $c = $this->db->select('customer_TR_no, emirate')->get_where('customer_master', array('customer_id' => (int) $party_ledger->customer_id))->row();
                if ($c) { $party_trn = $c->customer_TR_no; $party_emirate = $c->emirate; }
            } elseif ((int) $party_ledger->supplier_id > 0) {
                $s = $this->db->select('trn_no')->get_where('supplier_master', array('supplier_id' => (int) $party_ledger->supplier_id))->row();
                if ($s) $party_trn = $s->trn_no;
            }
        }

        // taxable value: non-VAT lines on the side the VAT sits on
        $out_side = ($out_vat >= 0) ? 'Cr' : 'Dr';
        $in_side  = ($in_vat >= 0) ? 'Dr' : 'Cr';
        $out_base = (abs($out_vat) >= 0.005) ? ($out_vat >= 0 ? 1 : -1) * $side_tot[$out_side] : 0;
        $in_base  = (abs($in_vat) >= 0.005)  ? ($in_vat >= 0 ? 1 : -1)  * $side_tot[$in_side]  : 0;

        // VAT moved against a bank / FTA ledger with nothing taxable beside it = settlement, not a supply
        $settlement = false;
        if (abs($out_vat) >= 0.005 && abs($in_vat) >= 0.005 && ($out_vat > 0) !== ($in_vat > 0)) {
            $settlement = true;                                   // output and input set off against each other
        } elseif ($out_vat <= -0.005 && $side_tot['Dr'] < 0.005) {
            $settlement = true;                                   // output VAT debited, nothing else debited
        } elseif ($in_vat <= -0.005 && $side_tot['Cr'] - abs($in_vat) < 0.005 && $side_tot['Dr'] < 0.005) {
            $settlement = true;                                   // input VAT credited straight to bank / FTA
        }

        return array(
            'voucher_code'  => $code,
            'voucher_type'  => $type,
            'label'         => $label,
            'date'          => $date,
            'branch_id'     => $branch,
            'party'         => $party,
            'party_trn'     => $party_trn,
            'party_emirate' => $party_emirate,
            'out_vat'       => round($out_vat, 2),
            'in_vat'        => round($in_vat, 2),
            'out_base'      => round($out_base, 2),
            'in_base'       => round($in_base, 2),
            'settlement'    => $settlement,
        );
    }

    /** Compares the return with the VAT ledgers so un-posted documents show up. */
    private function _gl_check($from, $to, $branch_id, $vl, $boxes)
    {
        $res = array('output_ledger' => 0, 'input_ledger' => 0);
        foreach (array('output' => 'Cr', 'input' => 'Dr') as $k => $side) {
            if (empty($vl[$k])) continue;
            $sql = "SELECT COALESCE(SUM(CASE WHEN drcr_type = '$side' THEN amount ELSE -amount END), 0) AS net
                    FROM voucher_transaction
                    WHERE cancel = 0 AND account_id IN (" . implode(',', array_map('intval', $vl[$k])) . ")
                      AND COALESCE(voucher_type, '') <> 'YE'
                      AND DATE(voucher_date) BETWEEN ? AND ?";
            $params = array($from, $to);
            if ($branch_id > 0) { $sql .= " AND branch_id = ?"; $params[] = $branch_id; }
            $res[$k . '_ledger'] = round((float) $this->db->query($sql, $params)->row()->net, 2);
        }
        // reverse charge VAT is usually not posted to the ledgers, so compare without it
        $res['output_return'] = round($boxes['8']['vat'] + $boxes['8']['adj'] - $boxes['6']['vat'] - $boxes['3']['vat'], 2);
        $res['input_return']  = round($boxes['11']['vat'] + $boxes['11']['adj'] - $boxes['10']['vat'], 2);
        $res['output_diff']   = round($res['output_return'] - $res['output_ledger'], 2);
        $res['input_diff']    = round($res['input_return'] - $res['input_ledger'], 2);
        return $res;
    }

    /** Data problems that change what should be filed. */
    private function _return_warnings($from, $to, $branch_id)
    {
        $w = array();
        $bsql = $branch_id > 0 ? ' AND i.branch_id = ' . (int) $branch_id : '';

        // sales returns without a tax credit note do not reduce output VAT
        $n = $this->db->query(
            "SELECT COUNT(*) AS n, COALESCE(SUM(sr.vat_amount), 0) AS vat
             FROM sales_return_master sr
             JOIN invoice_master i ON i.invoice_id = sr.invoice_id
             WHERE DATE(sr.sales_return_date) BETWEEN ? AND ? AND sr.vat_amount > 0 $bsql
               AND NOT EXISTS (SELECT 1 FROM credit_note_master cn WHERE cn.invoice_id = sr.invoice_id AND cn.apply_vat = 1)",
            array($from, $to))->row();
        if ((int) $n->n > 0) {
            $w[] = (int) $n->n . ' sales return(s) in this period (VAT ' . number_format((float) $n->vat, 2)
                . ') have no tax credit note. Output VAT is only reduced once a tax credit note is issued.';
        }

        // VAT on an invoice that is not 5% of its value usually means a keying error on the invoice
        $rate = $this->vat_rate($to);
        $bad = $this->db->query(
            "SELECT i.invoice_code FROM invoice_master i
             WHERE COALESCE(i.cancelled, 0) = 0 AND COALESCE(i.invoice_status, '') <> 'Cancel'
               AND i.invoice_date BETWEEN ? AND ? AND i.vat_amount > 0 $bsql
               AND ABS(i.vat_amount - (i.grand_total - i.vat_amount) * ? / 100) > 1
             ORDER BY i.invoice_date", array($from, $to, $rate))->result();
        if (!empty($bad)) {
            $codes = array_map(function ($r) { return $r->invoice_code; }, array_slice($bad, 0, 8));
            $w[] = count($bad) . ' invoice(s) charge VAT that is not ' . rtrim(rtrim(number_format($rate, 2), '0'), '.')
                . '% of the taxable value: ' . implode(', ', $codes) . (count($bad) > 8 ? ', ...' : '') . '. Check them before filing.';
        }
        return $w;
    }
}
