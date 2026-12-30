<?php
use App\Enums\Brand;

#銷售
return [
	Brand::BAFANG->value => [
		#八方X美廉社中秋活動
		'moonFestival' => [
			'name' => '中秋節活動',
			'startDate'	=> '2026-09-02',
			'endDate'	=> '2026-10-05',
			'comboId' => 'PS10009079',
			'productList' => [
				'PS00000001' => '招牌鍋貼',
				'PS00000002' => '韭菜鍋貼',
				'PS00000003' => '韓式辣味鍋貼',
			],
			'productShortList' => [
				'PS00000001' => '招',
				'PS00000002' => '韭',
				'PS00000003' => '辣',
			],
		],
		
		#魔物獵人聯名活動(Config可能需不同模式,可能只能計算套餐數量)
		'monsterHunter' => [
			'name' => '魔物獵人聯名活動',
			'startDate'	=> '2026-12-26',
			'endDate'	=> '2027-01-24',
			'comboIds' => ['PS10000383', 'PS10000384', 'PS10000385'],
			'productList' => [
				'PS10000383' => '阿金師特製雙人套餐',
				'PS10000384' => '竹輕亭特製套餐',
				'PS10000385' => '冒險者的全熟肉補給餐',
			],
			'productShortList' => [
				'PS10000383' => '阿金師',
				'PS10000384' => '竹輕亭',
				'PS10000385' => '冒險者',
			],
		],
	],
	
	Brand::BUYGOOD->value => [
	],
	Brand::FJVEGGIE->value => [
	],
];


#阿金師特製雙人套餐
		/* 'monsterHunterHeadChef' => [
			'startDate'	=> '2026-12-26',
			'endDate'	=> '2027-01-24',
			'comboId' => 'PS10000383',
			'productList' => [
				'PS00000001' => '招牌鍋貼',
				'PS00000002' => '韭菜鍋貼',
				'PS00000003' => '韓式辣味鍋貼',
			],
			'productShortList' => [
				'PS00000001' => '招',
				'PS00000002' => '韭',
				'PS00000003' => '辣',
			],
		], */
		
		#竹輕亭特製套餐
		/* 'monsterHunterCanteen' => [
			'startDate'	=> '2026-12-26',
			'endDate'	=> '2027-01-24',
			'comboId' => 'PS10000384',
			'productList' => [
				'PS00000001' => '招牌鍋貼',
				'PS00000002' => '韭菜鍋貼',
				'PS00000003' => '韓式辣味鍋貼',
			],
			'productShortList' => [
				'PS00000001' => '招',
				'PS00000002' => '韭',
				'PS00000003' => '辣',
			],
		], */
		
		#冒險者的全熟肉補給餐
		/* 'monsterHunterAdventurers' => [
			'startDate'	=> '2026-12-26',
			'endDate'	=> '2027-01-24',
			'comboId' => 'PS10000385',
			'productList' => [
				'PS00000001' => '招牌鍋貼',
				'PS00000002' => '韭菜鍋貼',
				'PS00000003' => '韓式辣味鍋貼',
			],
			'productShortList' => [
				'PS00000001' => '招',
				'PS00000002' => '韭',
				'PS00000003' => '辣',
			],
		], */