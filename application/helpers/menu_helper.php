<?php
    function get_menu($uid) 
    {
        $CI =& get_instance();
        $CI->db->distinct();
        $CI->db->select('m.menu_sid');
        $CI->db->from('user_access u');
        $CI->db->join('menu_access m', 'u.access_id = m.menu_id', 'left');
        $CI->db->where('u.user_id', $uid);
        $CI->db->where('m.active', 1);
        $CI->db->order_by('m.indexid');
        $main_menu_ids = array_column($CI->db->get()->result_array(), 'menu_sid');
        $main_menu_details = [];
    
        if (!empty($main_menu_ids)) {
            $CI->db->select('*');
            $CI->db->from('menu_access');
            $CI->db->where_in('menu_id', $main_menu_ids);
            $CI->db->order_by('indexid');
        
            $main_menu_details = $CI->db->get()->result();
        }
        return $main_menu_details;
    
    }

    /**
     * Name and logo URL of the logged-in user's branch (via their employee record).
     * Returns null when the user has no branch. 'logo' is null when the branch has
     * no displayable image, so another company's logo is never shown in its place.
     */
    function get_user_branch_brand()
    {
        $CI =& get_instance();
        $employee_id = (int) $CI->session->userdata('employee_id');
        if (!$employee_id) {
            return null;
        }

        $branch = $CI->db->select('b.branch_id, b.branch_name, b.branch_logo')
            ->from('employee_master e')
            ->join('branch_master b', 'b.branch_id = e.branch_id')
            ->where('e.employee_id', $employee_id)
            ->get()->row();
        if (!$branch) {
            return null;
        }

        $path = preg_replace('~^\./~', '', (string) $branch->branch_logo);
        $is_image = preg_match('~\.(png|jpe?g|gif|webp|svg)$~i', $path) && is_file(FCPATH.$path);

        $logo = $is_image ? base_url(implode('/', array_map('rawurlencode', explode('/', $path)))) : null;
        // Branch 1 is the head office, which owns the default logo
        if (!$logo && (int) $branch->branch_id === 1) {
            $logo = base_url('public/assets/images/adellogo.png');
        }

        return array('name' => $branch->branch_name, 'logo' => $logo);
    }

    function get_menu_sid_count($temppid)
    {
        $CI =& get_instance();
        $query=$CI->db->query("select count(*) as mcount from menu_access where menu_sid='$temppid' and active=1 order by indexid ");
        return $query->row('mcount');
    }

    // Only menus with View ticked; Add/Edit/Delete alone don't show a menu
    function get_menu_sid($temppid,$uid)
    {
        $CI =& get_instance();

        return $CI->db->distinct()
            ->select('m.menu_url, m.menu_name, m.indexid')
            ->from('user_access u')
            ->join('menu_access m', 'm.menu_id = u.access_id')
            ->where('m.menu_sid', $temppid)
            ->where('u.user_id', $uid)
            ->where('m.active', 1)
            ->order_by('m.indexid')
            ->get()->result();
    }

    function accesscontrol($id)
    {
        $CI =& get_instance();
        $query=$CI->db->query("select * from menu_access where menu_sid='$id'");
        return $query->result();
    }

    function check_pageaccess_status($user_id,$menu_id,$type)
    {
		$CI =& get_instance();
	    $query=$CI->db->query("select count(*) as count from page_access where user_id='$user_id' and menu_id=$menu_id and attribute='$type'");
	    return $query->row('count');
    }

    function get_add_menu_pageaccess($page_name,$type) {
		
		$CI =& get_instance();
		$CI->db->select('*');
		$CI->db->from('breadcrumb');
		
		$CI->db->where('page_name',$page_name);		
		$CI->db->where('page_type',$type);
		
		
		$query = $CI->db->get();
        return $query->result();
    }

    function has_access($user,$page,$access){
        //echo $user->user_id;
		// Look the menu up before starting this query, or the two get merged
		$menu_id = get_menu_id_for_page($page);

		$CI=&get_instance();
		$CI->db->select('*');
		$CI->db->from('page_access p');
		$CI->db->where('menu_id',$menu_id);
		$CI->db->where('user_id',$user);
		$CI->db->where('attribute',$access);

		if($CI->db->get()->num_rows())
			return true;

		$linked = get_linked_page($page);
		if(!$linked)
			return false;

		// Granting the HR "add" menu itself is enough to add
		if($access == 'A' && has_view_access($user,$linked,false))
			return true;

		$CI->db->where('menu_id',get_menu_id_for_page($linked));
		$CI->db->where('user_id',$user);
		$CI->db->where('attribute',$access);
		return $CI->db->get('page_access')->num_rows() > 0;

	}

    // Page reached from a second menu entry (HR Module) => that menu's URL
    function get_linked_page($page){
        $linked = array(
            'Company/list_employee'    => 'Company/add_employee',
            'Company/list_designation' => 'Company/add_designation',
        );
        return isset($linked[$page]) ? $linked[$page] : null;
    }

    function has_view_access($user,$page,$follow_linked = true){
        $menu_id = get_menu_id_for_page($page);

        $CI=&get_instance();
		$CI->db->select('*');
		$CI->db->from('user_access u');
		$CI->db->where('access_id',$menu_id);
		$CI->db->where('user_id',$user);

		if($CI->db->get()->num_rows())
			return true;

		$linked = $follow_linked ? get_linked_page($page) : null;
		return $linked ? has_view_access($user,$linked,false) : false;
    }

    function get_menu_id_for_page($page){
		$CI=&get_instance();
		$CI->db->select('*');
		$CI->db->from('menu_access m');
		$CI->db->where('menu_url',$page);
		$menu_id = $CI->db->get()->row('menu_id');

		if($menu_id == ''){
			$CI->db->select('*');
			$CI->db->from('edit_menu e');
			$CI->db->join('menu_access m','e.parent_menu=m.menu_name','left');
			$CI->db->where('e.page_name',$page);
			$menu_id = $CI->db->get()->row('menu_id');
		}
		return $menu_id;
	}

    function get_check_item_status_checked($user_id,$menu_id)
    {
        $CI =& get_instance();
        $query=$CI->db->query("select count(*) as count from user_access where resource_type='M' and user_id='$user_id' and access_id=$menu_id");
        return $query->row('count');
    }
    function get_check_extra_access($user_id) {
    $CI =& get_instance();
    $CI->db->select('access_id');
    $CI->db->where('user_id', $user_id);
    $query = $CI->db->get('user_privileges');
    $access_ids = array_column($query->result_array(), 'access_id'); // Get only access_id values
    return $access_ids;
}
function has_access_id($access_id) {
    $CI =& get_instance();
    $privileges = $CI->session->userdata('user_privileges');

    if (!empty($privileges)) {
        foreach ($privileges as $priv) {
            if (isset($priv->access_id) && $priv->access_id == $access_id) {
                return true;
            }
        }
    }
    return false;
}

function numberToWords($number) {
   $words = array(
        0 => 'Zero', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
        5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
        10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen',
        14 => 'Fourteen', 15 => 'Fifteen', 16 => 'Sixteen',
        17 => 'Seventeen', 18 => 'Eighteen', 19 => 'Nineteen', 20 => 'Twenty',
        30 => 'Thirty', 40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
        70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
    );

    if ($number < 21) return $words[$number];
    elseif ($number < 100) {
        return $words[10 * floor($number / 10)] . ($number % 10 ? '-' . $words[$number % 10] : '');
    } elseif ($number < 1000) {
        return $words[floor($number / 100)] . ' Hundred' . ($number % 100 ? ' and ' . numberToWords($number % 100) : '');
    } elseif ($number < 1000000) {
        return numberToWords(floor($number / 1000)) . ' Thousand' . ($number % 1000 ? ' ' . numberToWords($number % 1000) : '');
    } else {
        return "number too large";
    }
}
function numberToWordsAED($number)
{
    $number = number_format((float)$number, 2, '.', '');
    $parts = explode('.', $number);

    $dirhams = (int)$parts[0];
    $fils    = (int)$parts[1];

    $words = numberToWords($dirhams) . ' Dirhams';

    if ($fils > 0) {
        $words .= ' and ' . numberToWords($fils) . ' Fils';
    }

    return $words . ' Only';
}

function numberToWordsCurrency(float $amount, ?string $currency = 'AED'): string
{
    // If $currency is null, empty string, or missing, default to 'AED'
    $currencyKey = !empty($currency) ? strtoupper(trim($currency)) : 'AED';

    // Configure currency label mapping
    $currencies = [
        'AED' => ['main' => 'Dirham', 'main_plural' => 'Dirhams', 'sub' => 'Fil', 'sub_plural' => 'Fils'],
        'EUR' => ['main' => 'Euro',   'main_plural' => 'Euros',   'sub' => 'Cent', 'sub_plural' => 'Cents'],
        'USD' => ['main' => 'Dollar', 'main_plural' => 'Dollars', 'sub' => 'Cent', 'sub_plural' => 'Cents'],
    ];

    $labels =$currencies[$currencyKey] ?? $currencies['AED'];

    $amount = round($amount, 2);
    $units = floor($amount);
    $fraction = round(($amount - $units) * 100);

    // Converts integer to words (using PHP's built-in NumberFormatter if intl extension is active)
    $formatter = new NumberFormatter('en', NumberFormatter::SPELLOUT);

    $unitsWords = ucfirst($formatter->format($units));
    $mainLabel = ($units == 1) ? $labels['main'] : $labels['main_plural'];

    $result = "{$unitsWords} {$mainLabel}";

    if ($fraction > 0) {
        $fractionWords = $formatter->format($fraction);
        $subLabel = ($fraction == 1) ? $labels['sub'] : $labels['sub_plural'];
        $result .= " and " . ucfirst($fractionWords) . " {$subLabel}";
    }

    return $result . " Only";
}
?>