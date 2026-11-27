<?php 

function get_total_for_balance_sheet_with_date($id,$from)
{
    $CI =& get_instance();
    
    $from=date('Y-m-d',strtotime($from));
     $query=$CI->db->query("select sum(if(drcr_type='Dr',amount,-amount)) as amount from general_ledger gl, voucher_transaction lt,account_group ag where ag.group_no=gl.group_no and gl.account_id=lt.account_id and ag.sno='$id' and date(voucher_date) <'$from'  and cancel=0");
    return $query->row('amount');
}
function get_total_for_balance_sheet($id)
{
    $CI =& get_instance();
    
     $query=$CI->db->query("select sum(if(drcr_type='Dr',amount,-amount)) as amount from general_ledger gl, voucher_transaction lt,account_group ag where ag.group_no=gl.group_no and gl.account_id=lt.account_id and ag.sno='$id'  and cancel=0 group by sno");
    return $query->row('amount');
}
function get_group_details($pandl, $parent)
{
    $CI =& get_instance();
    
     $query=$CI->db->query("select ag.group_name,ag.group_no,sno from account_group ag where pandl=$pandl and ag.parent_group = '$parent' order by sequenceintb");
     return $query->result();
}
function get_group_details1($curgno,$from,$to)
{
    $CI =& get_instance();
    $from=date('Y-m-d',strtotime($from));
    $to=date('Y-m-d',strtotime($to));
     $query=$CI->db->query("select gl.group_no,lt.account_id, gl.account_name, sum(if(drcr_type='DR',amount,-amount)) as ltamount from general_ledger gl, voucher_transaction lt where gl.account_id=lt.account_id and gl.group_no='$curgno' and date(voucher_date) between '$from' and '$to' and cancel=0 group by lt.account_id");
     return $query->result();
}

function get_group_nos($group_no)
{
    $CI =& get_instance();
    
     $query=$CI->db->query("select group_concat(group_no)as gno  from account_group where parent_group in ($group_no)");
     return $query->row('gno');
}
function get_subgroup_details($group_no)
{
    $CI =& get_instance();
    
     $query=$CI->db->query("select *  from general_ledger where group_no in($group_no)");
     return $query->result();
}

function get_group_total($pandl,$group_no,$from,$to)
{
    $CI =& get_instance();
    
    $from=date('Y-m-d',strtotime($from));
    $to=date('Y-m-d',strtotime($to));
    $query=$CI->db->query("select ag.group_no,sum(if(drcr_type='DR',amount,-amount)) as amount from account_group ag,voucher_transaction lt, general_ledger gl  where ag.group_no=gl.group_no and lt.account_id=gl.account_id and pandl=$pandl and ag.parent_group in($group_no) and date(voucher_date) between '$from' and '$to' and cancel=0");
     return $query->row('amount');
}
function get_group_total1($group_no,$from,$to)
{
    $CI =& get_instance();
    
    $from=date('Y-m-d',strtotime($from));
    $to=date('Y-m-d',strtotime($to));
     $query=$CI->db->query("select coalesce(sum(if(drcr_type='Dr',amount,-amount)),0) as ltamount from general_ledger gl, voucher_transaction lt where gl.account_id=lt.account_id and gl.group_no in($group_no) and date(voucher_date) between '$from' and '$to' and cancel=0 ");
     return $query->row('ltamount');
}

function get_voucher_by_trans_id($trans_id, $vtype, $crdr, $accId)
{
    $CI =& get_instance();
    
     $query=$CI->db->query("select amount from voucher_transaction where trans_id=$trans_id and voucher_type='$vtype' and drcr_type='$crdr' and account_id='$accId' and cancel=0");
     return $query->row('amount');
}
function get_ledger_total1($account_id,$from,$to)
{
    $CI =& get_instance();
    
    $from=date('Y-m-d',strtotime($from));
    $to=date('Y-m-d',strtotime($to));
     $query=$CI->db->query("select coalesce(sum(if(drcr_type='Dr',amount,-amount)),0) as ltamount from general_ledger gl, voucher_transaction lt
    where gl.account_id=lt.account_id and gl.account_id in($account_id) and date(voucher_date) between '$from' and '$to' and cancel=0 ");
     return $query->row('ltamount');
}

 function get_pnl_opening_stock_amt($from)
 {
	$CI =& get_instance();
	$from=date('Y-m-d',strtotime($from));

	$query=$CI->db->query("select coalesce(sum(price*quantity),0)as totamt from stock_details where stock_date <'$from' and stock_type='IN' and status=0");
	return $query->row('totamt');
 }
 function get_pnl_closing_stock_amt($from, $to)
 {
	$CI =& get_instance();
	$from=date('Y-m-d',strtotime($from));
    	$to=date('Y-m-d',strtotime($to));

	$query=$CI->db->query(" select coalesce(sum(price*quantity),0) as totamt from stock_details where stock_date between '$from' and '$to' and stock_type='IN' and status=0");
	return $query->row('totamt');
 }

 
if (!function_exists('acc_parse_date')) {
    /**
     * Voucher date from a form or the database -> 'Y-m-d', or '' when it can not be read.
     * Forms in this module post d-m-Y, d/m/Y or Y-m-d. strtotime() alone reads 05/11/2026 as
     * 11 May and 17/11/2026 as 1970, so the formats are tried explicitly.
     */
    function acc_parse_date($value)
    {
        $value = trim((string) $value);
        if ($value === '') return '';
        $value = preg_replace('/\s+\d{1,2}:\d{2}(:\d{2})?.*$/', '', $value);   // drop a time part
        foreach (array('Y-m-d', 'd-m-Y', 'd/m/Y', 'Y/m/d', 'd.m.Y') as $fmt) {
            $d = DateTime::createFromFormat('!' . $fmt, $value);
            if ($d && $d->format($fmt) === $value) return $d->format('Y-m-d');
        }
        // single-digit day / month (5-1-2026, 5/1/2026)
        if (preg_match('/^(\d{1,2})[\/\-.](\d{1,2})[\/\-.](\d{4})$/', $value, $m) && checkdate((int) $m[2], (int) $m[1], (int) $m[3])) {
            return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
        }
        return '';
    }
}

if (!function_exists('is_year_closed')) {
    /**
     * TRUE when the date falls inside a closed financial year.
     * A year with branch_id 0 covers every branch; a branch year covers only that branch.
     * With no branch given, any closed year covering the date counts (fail safe).
     * A date that can not be read counts as closed, so a bad date never slips through.
     */
    function is_year_closed($voucher_date, $branch_id = null)
    {
        $CI =& get_instance();
        $date = acc_parse_date($voucher_date);
        if ($date === '') return true;

        $CI->db->from('financial_years');
        $CI->db->where('start_date <=', $date);
        $CI->db->where('end_date >=', $date);
        $CI->db->where('status', 'closed');
        if (!empty($branch_id)) {
            $CI->db->group_start();
                $CI->db->where('branch_id', (int) $branch_id);
                $CI->db->or_where('branch_id', 0);
            $CI->db->group_end();
        }
        return $CI->db->count_all_results() > 0;
    }
}

if (!function_exists('voucher_period_error')) {
    /**
     * Single check used by every accounting save / edit / delete.
     * Returns '' when the change is allowed, otherwise the message to show.
     *
     * $new_date      date the voucher will carry ('' for a delete)
     * $branch_id     branch the voucher will carry
     * $voucher_code  existing voucher being edited / deleted (its current dates are checked too,
     *                so a voucher can not be moved out of, or deleted from, a closed year)
     * $voucher_type  narrows $voucher_code when codes repeat across types
     */
    function voucher_period_error($new_date, $branch_id = null, $voucher_code = null, $voucher_type = null)
    {
        $CI =& get_instance();

        if ($new_date !== '' && $new_date !== null) {
            if (acc_parse_date($new_date) === '') {
                return 'The voucher date "' . $new_date . '" is not a valid date.';
            }
            if (is_year_closed($new_date, $branch_id)) {
                return 'The financial year for ' . date('d-m-Y', strtotime(acc_parse_date($new_date))) . ' is closed. Entries can not be added or changed in a closed year.';
            }
        }

        if (!empty($voucher_code)) {
            $CI->db->select('DATE(voucher_date) AS d, branch_id')->distinct()
                   ->from('voucher_transaction')->where('voucher_code', $voucher_code);
            if (!empty($voucher_type)) $CI->db->where('voucher_type', $voucher_type);
            foreach ($CI->db->get()->result() as $old) {
                if (is_year_closed($old->d, $old->branch_id ?: $branch_id)) {
                    return 'Voucher ' . $voucher_code . ' is dated ' . date('d-m-Y', strtotime($old->d))
                         . ', which is in a closed financial year. It can not be changed or deleted.';
                }
            }
        }
        return '';
    }
}

if (!function_exists('closed_year_exists')) {
    // TRUE when any financial year is closed (used to protect opening balances)
    function closed_year_exists()
    {
        $CI =& get_instance();
        return $CI->db->where('status', 'closed')->count_all_results('financial_years') > 0;
    }
}
?>
