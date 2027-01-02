<?php

namespace App\Services;

use App\Facades\AppManager;
use App\Repositories\LegacyOrderAccountRepository;
use App\Libraries\ResponseLib;
use App\Libraries\HelperLib;
use App\Enums\Factory;
use App\Enums\Functions;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Fluent;
use Carbon\CarbonPeriod;
use Exception;

#當主Service
class LegacyOrderAccountService
{
	public function __construct(protected LegacyOrderAccountRepository $_repository)
	{
	}
	
	/* ====================== 主流程 By Name ====================== */
	/* Date Range
	 * @params: 
	 * @return: array
	 */
	public function getList($factory)
	{
		try
		{
			$list = [];
			
			$list = $this->_repository->getAccountList($factory);
			
			$list = collect($list)->map(function($item, $key){
				$item['pwdUpdateTime'] = Carbon::parse($item['pwdUpdateTime'])->format('Y-m-d H:i:s');
				
				return $item;
			})->sortBy('name')->values()->toArray();
			
			return ResponseLib::initialize($list)->success();
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize($list)->fail('讀取舊訂貨系統帳號清單失敗');
		}
	}
	
	/* extension account
	 * @params: array
	 * @return: array
	 */
	public function extensionAccount($factory, $id)
	{
		try
		{
			$time = now()->format('Y-m-d H:i:s');
			$this->_repository->extensionAccount($factory, $id, $time);
			return ResponseLib::initialize()->success('設定完成');
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize($data)->fail('設定帳號延期失敗');
		}
	}
	
	
}
