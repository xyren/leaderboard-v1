<?php


define('FLAGS_CURRENCY', [
	'myr' => 'en',
	'cny' => 'cn',
	'idr' => 'id',
	'thb' => 'th',
	'vnd' => 'vn',
]);

define('LANGUAGE_RANK', [
	'en' => 'EN',
	'cn' => 'ZH',
	'id' => 'ID',
	'th' => 'TH',
	'vn' => 'VN',
	'my' => 'MY',
]);

define('FLAGS', [
	'na' => 'NA',
	'en' => 'us',
	'my' => 'Malaysia',
	'sg' => 'Singapore',
	'vn' => 'Viet Nam',
	'id' => 'Indonesia',
	'th' => 'Thailand',
]);


define('COUNTRY_RANK', [
	'NA' => 'EN',
	'US' => 'EN',
	'Malaysia' => 'MY',
	'Singapore' => 'ZH',
	'Viet Nam' => 'VN',
	'Indonesia' => 'ID',
	'Thailand' => 'TH',
]);

function display_flag($flag) {


	if (in_array($flag, FLAGS) ){

		$key = array_search($flag, FLAGS);

		return 'assets/img/'. $key. '-flag.svg';
	}
	return 'assets/img/logo.svg';

}

function translateRank($rank, $lang = 'EN') {
    $formats = [
        'EN' => ['suffix' => ['st', 'nd', 'rd', 'th'], 'position' => 'after'],
        'VN' => ['prefix' => 'Thứ ', 'position' => 'before'],
        'TH' => ['prefix' => 'ที่ ', 'position' => 'before'],
        'ID' => ['prefix' => 'ke-', 'position' => 'before'],
        'ZH' => ['prefix' => '第%d名', 'position' => 'before'],
        'MY' => ['prefix' => 'Ke-', 'position' => 'before'] // Malaysia
    ];

    $config = $formats[$lang] ?? $formats['EN'];

    // Special Case: Malaysia 1st is "Pertama"
    if ($lang === 'MY' && $rank == 1) {
        return "Pertama";
    }

    // Special Case: Malaysia 1st is "Pertama"
    if ($lang === 'ZH') {
        return sprintf($config['prefix'], $rank) ;
    }
    

    // English logic remains the same
    if ($lang === 'EN') {
        if (!in_array(($rank % 100), [11, 12, 13])) {
            switch ($rank % 10) {
                case 1: return $rank . 'st';
                case 2: return $rank . 'nd';
                case 3: return $rank . 'rd';
            }
        }
        return $rank . 'th';
    }

    return ($config['prefix'] ?? '') . $rank . ($config['suffix'] ?? '');
}

// Output Examples:
// echo translateRank(1, 'MY'); // Pertama
// echo translateRank(2, 'MY'); // Ke-2
// echo translateRank(3, 'MY'); // Ke-3


function unEncrypt($un) {
	$str = mb_str_split(strval($un));
	for ($i = 2; $i < count($str) - 1; $i += 5) {
		($str[$i]) ? $str[$i] = '*' : '';
		($str[$i + 1]) ? $str[$i + 1] = '*' : '';
		// ($str[$i + 2]) ? $str[$i + 2] = '*' : '';
	}
	return implode("", $str);
}


function buildGroupCaption($txt) {
	if ($txt == 'data')
		return;

	return '<tr class="table-caption"><td colspan="'. sizeof(COLUMN) .'">'. $txt .'</td></tr>';
	// return '<caption><div class="group-caption uppercase">'. $txt .'</div></caption>';
}

function buildColumnHead() {
	$out = '<tr class="table-header">';
	foreach (COLUMN as $value) {
		$out .= '<td class="'. $value .' " translate="TXT_COLUMN_'.$value.'">'.$value.'</td>';
	}
	$out .= '</tr>';
	return $out;
}

function buildList($group, $groups) {
	// echo "rank,username,points,currency,group,prize\n";

	$c = 1;
	// $out = '<tbody>';
	$list = '';


	$rankRow = false;
	if (in_array('rank', COLUMN))
		$rankRow = true;

	// remove will fixed issue on no-rank value
	// usort($group, function($a, $b) {
	//     return $a[0] - $b[0]; // Sort in ascending order based on the first element
	// });

	$groupOut = [];

	foreach ($group as $row) {

		if (is_array($row) && !empty($row[1])) {

			$username = unEncrypt($row[1]);
			
			if (empty($row[0])){
				$rank = '&nbsp;';
				$row[0] = 0;
			} else {
				$rank = '<span class="num rank-'. $row[0] .'">'. $row[0] .'</span>';
			}
			
			$points = $row[2];
			$tickets = $row[2];
			$currency = strtolower($row[3]);
			$group = $row[4];
			$prize = empty($row[5]) ? '--' : $row[5];

			$username_flag = '<div class="un-box" style="width: 177px;">
					<img src="assets/images/flags/'. FLAGS_CURRENCY[$currency] .'.svg">
					<span>'. $username .'</span>
				</div>';

			if ($rankRow == true) {
				$list .= '<tr class="rank-'. $row[0] .'">';	// rank based on csv			
			} else {
				$list .= '<tr>';
			}

			foreach (COLUMN as $value) {
				$list .= '<td class="'. $value .'">'.$$value.'</td>';
			}
			$list .= '</tr>';
		}
							
		if (PROMO['list_count_max'] <= $c){
			break;
		}
		$c++;
	}

	$out = '';
	if ( !empty($list)){
		$out .= buildGroupCaption($groups);
		$out .= buildColumnHead(); 
		$out .= $list;
	}

	// $out .= '</tbody>';

	return $out;	
}
