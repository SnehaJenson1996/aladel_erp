<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Shared rules for posting vouchers in foreign currency.
 *
 * Rate convention (same as GRN, receipt, payment, journal forms): exchange_rate = AED for 1 unit
 * of the voucher currency, so  AED amount = FC amount x rate.
 *
 * For a foreign-currency voucher the FC amounts are the source of truth: every AED amount is
 * recomputed here as round(FC x rate, 2), whatever the browser sent. Rounding each line can leave
 * the AED debits and credits a few fils apart even though the FC sides balance; that difference
 * is put on the largest line so the voucher always balances in AED too.
 */
class Voucher_post_model extends CI_Model
{
    private $_base_id = null;

    // currency_id of the base currency (AED)
    public function base_currency_id()
    {
        if ($this->_base_id === null) {
            $row = $this->db->select('currency_id')->where('currency_abbr', 'AED')->get('currency_master')->row();
            $this->_base_id = $row ? (int) $row->currency_id : 1;
        }
        return $this->_base_id;
    }

    /**
     * Currency + rate for a voucher. Returns array(currency_id, rate, is_base) or a string error.
     * An empty currency means AED.
     */
    public function currency($currency_id, $rate)
    {
        $currency_id = (int) $currency_id;
        if ($currency_id <= 0) $currency_id = $this->base_currency_id();
        $cur = $this->db->get_where('currency_master', array('currency_id' => $currency_id))->row();
        if (!$cur) return 'Unknown currency.';

        $is_base = ($currency_id === $this->base_currency_id());
        if ($is_base) return array($currency_id, 1.0, true);

        $rate = round((float) $rate, 6);
        if ($rate <= 0) return 'Enter the exchange rate (AED for 1 ' . $cur->currency_abbr . ').';
        return array($currency_id, $rate, false);
    }

    /**
     * Reads one side of a voucher from the form.
     * $accounts, $amounts (AED), $fc_amounts (voucher currency) are the posted arrays.
     * For a base-currency voucher FC = AED. For a foreign voucher FC is required on each line
     * (when only AED was typed, FC is derived as AED / rate) and AED is recomputed from FC.
     * Returns array of ['account_id','fc','amount'] (empty rows skipped) or a string error.
     */
    public function read_lines($accounts, $amounts, $fc_amounts, $rate, $is_base)
    {
        $lines = array();
        foreach ((array) $accounts as $i => $acc) {
            $acc = (int) $acc;
            $amt = isset($amounts[$i]) ? (float) $amounts[$i] : 0;
            $fc  = isset($fc_amounts[$i]) ? (float) $fc_amounts[$i] : 0;
            if ($acc <= 0 && $amt == 0 && $fc == 0) continue;            // blank row
            if ($acc <= 0) return 'Select the account on every line that has an amount.';
            if ($amt < 0 || $fc < 0) return 'Amounts can not be negative.';

            if ($is_base) {
                $fc = $amt = round($amt > 0 ? $amt : $fc, 2);
            } else {
                if ($fc <= 0 && $amt > 0) $fc = round($amt / $rate, 2);
                $fc  = round($fc, 2);
                $amt = round($fc * $rate, 2);
            }
            if ($fc <= 0) continue;
            $lines[] = array('account_id' => $acc, 'fc' => $fc, 'amount' => $amt);
        }
        return $lines;
    }

    public function total($lines, $key = 'amount')
    {
        $t = 0.0;
        foreach ($lines as $l) $t += $l[$key];
        return round($t, 2);
    }

    /**
     * Checks Dr = Cr in the voucher currency and makes the AED sides equal.
     * Returns '' or an error message. $dr / $cr are changed in place.
     */
    public function balance(&$dr, &$cr)
    {
        if (empty($dr) || empty($cr)) return 'Enter at least one debit and one credit line.';
        $fc_diff = round($this->total($dr, 'fc') - $this->total($cr, 'fc'), 2);
        if (abs($fc_diff) >= 0.01) {
            return 'Debit (' . number_format($this->total($dr, 'fc'), 2) . ') and credit ('
                 . number_format($this->total($cr, 'fc'), 2) . ') do not match.';
        }
        $diff = round($this->total($dr) - $this->total($cr), 2);
        if (abs($diff) >= 0.01) {
            if (abs($diff) > 0.05 * max(count($dr), count($cr))) {
                return 'Debit and credit differ by ' . number_format(abs($diff), 2) . ' AED.';
            }
            // rounding only: adjust the largest line on the bigger side
            if ($diff > 0) $this->_adjust_largest($dr, -$diff); else $this->_adjust_largest($cr, $diff);
        }
        return '';
    }

    private function _adjust_largest(&$lines, $delta)
    {
        $k = 0;
        foreach ($lines as $i => $l) if ($l['amount'] > $lines[$k]['amount']) $k = $i;
        $lines[$k]['amount'] = round($lines[$k]['amount'] + $delta, 2);
    }

    /**
     * After a voucher is saved: if rounding each line to fils left AED debits and credits up to
     * 0.05 apart (while the FC sides balance), move the difference onto the largest line.
     * Returns the difference that was corrected (0 when none).
     */
    public function fix_rounding($voucher_code, $voucher_type)
    {
        $rows = $this->db->query(
            "SELECT voucher_id, drcr_type, amount, fc_amount FROM voucher_transaction
             WHERE voucher_code = ? AND voucher_type = ? AND cancel = 0", array($voucher_code, $voucher_type))->result();
        if (empty($rows)) return 0;
        $d = 0.0; $fd = 0.0;
        foreach ($rows as $r) {
            $s = (strtolower($r->drcr_type) === 'dr') ? 1 : -1;
            $d += $s * (float) $r->amount;
            $fd += $s * (float) $r->fc_amount;
        }
        $d = round($d, 2);
        if (abs($d) < 0.005 || abs($d) > 0.05 || abs(round($fd, 2)) >= 0.01) return 0;   // balanced, real error, or FC itself unbalanced
        $side = $d > 0 ? 'dr' : 'cr';                                                      // reduce the heavier side
        $pick = null;
        foreach ($rows as $r) {
            if (strtolower($r->drcr_type) === $side && ($pick === null || (float) $r->amount > (float) $pick->amount)) $pick = $r;
        }
        if (!$pick) return 0;
        $this->db->where('voucher_id', (int) $pick->voucher_id)
                 ->update('voucher_transaction', array('amount' => round((float) $pick->amount - abs($d), 2)));
        return $d;
    }

    /**
     * Makes the posted AED amounts agree with FC x rate for a foreign-currency voucher form
     * that posts dr_amount[] / dr_fc_amount[] / cr_amount[] / cr_fc_amount[] (journal, contra).
     * FC is the source of truth; when a line has no FC, FC is derived from AED.
     * Changes $_POST in place so the existing save code stores consistent figures.
     */
    public function normalise_fx_post()
    {
        $cur = $this->currency(isset($_POST['currency_id']) ? $_POST['currency_id'] : 0, isset($_POST['exchange_rate']) ? $_POST['exchange_rate'] : 0);
        if (is_string($cur)) return $cur;
        list(, $rate, $is_base) = $cur;
        $_POST['exchange_rate'] = $rate;
        foreach (array('dr', 'cr') as $side) {
            $amt = isset($_POST[$side . '_amount']) ? (array) $_POST[$side . '_amount'] : array();
            $fc  = isset($_POST[$side . '_fc_amount']) ? (array) $_POST[$side . '_fc_amount'] : array();
            foreach (array_unique(array_merge(array_keys($amt), array_keys($fc))) as $i) {
                $a = isset($amt[$i]) ? (float) $amt[$i] : 0;
                $f = isset($fc[$i]) ? (float) $fc[$i] : 0;
                if ($is_base) { $f = $a = round($a > 0 ? $a : $f, 2); }
                else {
                    if ($f <= 0 && $a > 0) $f = round($a / $rate, 2);
                    $f = round($f, 2);
                    $a = round($f * $rate, 2);
                }
                $amt[$i] = $a; $fc[$i] = $f;
            }
            $_POST[$side . '_amount'] = $amt;
            $_POST[$side . '_fc_amount'] = $fc;
        }
        // the balance check must hold in the voucher currency
        $dr = array_sum(isset($_POST['dr_fc_amount']) ? $_POST['dr_fc_amount'] : array());
        $cr = array_sum(isset($_POST['cr_fc_amount']) ? $_POST['cr_fc_amount'] : array());
        if (abs(round($dr - $cr, 2)) >= 0.01) return 'Debit (' . number_format($dr, 2) . ') and credit (' . number_format($cr, 2) . ') do not match.';
        // keep the AED sides equal for the existing "Dr = Cr" checks: put any rounding fils on the largest credit
        $d = round(array_sum($_POST['dr_amount']) - array_sum($_POST['cr_amount']), 2);
        if (abs($d) >= 0.005 && abs($d) <= 0.05 && !empty($_POST['cr_amount'])) {
            $k = array_search(max($_POST['cr_amount']), $_POST['cr_amount']);
            $_POST['cr_amount'][$k] = round($_POST['cr_amount'][$k] + $d, 2);
        }
        return '';
    }

    // next free voucher number for a prefix (call inside the posting transaction)
    public function next_code($prefix, $voucher_type)
    {
        $len = strlen($prefix);
        $row = $this->db->query(
            "SELECT COALESCE(MAX(CAST(SUBSTR(voucher_code, ?) AS UNSIGNED)), 0) AS n
             FROM voucher_transaction WHERE voucher_code LIKE ? AND voucher_type = ?",
            array($len + 1, $this->db->escape_like_str($prefix) . '%', $voucher_type))->row();
        return $prefix . sprintf('%05d', (int) $row->n + 1);
    }

    /** Inserts one side of a voucher. $common holds the header columns. */
    public function insert_lines($lines, $drcr, $common)
    {
        foreach ($lines as $l) {
            $this->db->insert('voucher_transaction', $common + array(
                'account_id' => (int) $l['account_id'],
                'amount'     => $l['amount'],
                'fc_amount'  => $l['fc'],
                'drcr_type'  => $drcr,
            ));
        }
    }

    // ledgers whose name marks them as Input / Output VAT
    public function vat_ledger($kind)
    {
        $row = $this->db->where('account_name', $kind === 'input' ? 'INPUT VAT' : 'OUTPUT VAT')->get('general_ledger')->row();
        if (!$row) {
            $row = $this->db->like('account_name', $kind, 'both')->like('account_name', 'vat', 'both')
                            ->order_by('account_id', 'ASC')->get('general_ledger')->row();
        }
        return $row ? (int) $row->account_id : 0;
    }

    public function vat_rate($date)
    {
        $row = $this->db->select('vat_percent')->where('applicable_date <=', $date)
                        ->order_by('applicable_date', 'DESC')->limit(1)->get('vat_master')->row();
        return ($row && (float) $row->vat_percent > 0) ? (float) $row->vat_percent : 5.0;
    }
}
