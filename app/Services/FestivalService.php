<?php

namespace App\Services;

use App\Facades\AppManager;
use App\Repositories\FestivalRepository;
use App\Libraries\ResponseLib;
use App\Libraries\HelperLib;
use App\Enums\Functions;
use App\Enums\Area;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Fluent;
use Carbon\CarbonPeriod;
use Exception;
use OpenSpout\Writer\Common\Creator\WriterEntityFactory;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Row;

#當主Service
class FestivalService
{
	private $_result = [];
	
	public function __construct(protected FestivalRepository $_repository)
	{
	}
	
	/* ====================== 主流程 By Name ====================== */
	/* Search data
	 * @params: 
	 * @return: array
	 */
	public function getDateRange()
	{
		try
		{
			$this->_result['list'] = config('web.purchase.festival.dateRange');
			
			$setting = $this->_repository->getDateRange();
			$this->_result['setting'] = collect($setting)->flatten()->all();
			
			return $this->_result;
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			throw new Exception('讀取春節日期失敗');
		}
	}
	
	/* Search data
	 * @params: array
	 * @return: array
	 */
	public function setDateRange($businessDate)
	{
		try
		{
			$config		= config('web.purchase.festival.dateRange');
			$setting 	= $this->_repository->setDateRange($businessDate, $config);
			
			$this->_result['list'] 		= $config;
			$this->_result['setting'] 	= $this->_repository->getDateRange();
			
			return $this->_result;
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			throw new Exception('設定春節日期失敗');
		}
	}
	
	
	/* Init input params
	 * @params: enums
	 * @params: string
	 * @params: string
	 * @params: array
	 * @params: string
	 * @return: array
	 */
	private function _initParams($brand, $searchType, $searchProductTypes, $searchFactoryIds, $searchOffShelf, $searchShortCode, $searchProductName)
	{
		$params = new Fluent();
		
		#這裏是call appmanager不是current user
		$allowOpCenterIds	= PurchaseManager::getAllowOpCenters($brand);
		$allowAreaIds		= PurchaseManager::getAllowAreas(); #整併查詢參數
		
		$functions 	= $this->parsingFunction($brand);
		$cacheKey	= HelperLib::buildCacheKey([$functions->value, $allowOpCenterIds, $allowAreaIds, $searchType, $searchProductTypes, $searchFactoryIds, $searchOffShelf, $searchShortCode, $searchProductName]);
		
		#是否有查詢
		$hasPreorder = in_array('preorder', $searchProductTypes);
		$hasSupplier = in_array('supplier', $searchProductTypes);
		
		$params->brand($brand)->allowOpCenterIds($allowOpCenterIds)->allowAreaIds($allowAreaIds)
				->type($searchType)->hasPreorder($hasPreorder)->hasSupplier($hasSupplier)
				->factoryIds($searchFactoryIds)->hasOffShelf($searchOffShelf)
				->shortCode($searchShortCode)->productName($searchProductName)
				->cacheKey($cacheKey);
	
		return $params;
	}
	
	/* Export data
	 * @params: enum
	 * @params: date
	 * @params: date
	 * @return: array
	 */
	public function export($token)
	{
		$cacheKey = hex2bin($token);
		
		if (! Cache::has($cacheKey))
			return ResponseLib::initialize()->fail('資料已過期，請重新查詢後下載');
		
		$currentUser = AppManager::getCurrentUser();
		Log::channel('appServiceLog')->info(Str::replaceArray('?', [$currentUser->getAvailableName(), $cacheKey], '[?]Export purchase product info data-?'));
		
		$sourceData = Cache::get($cacheKey);
		$type = $sourceData['type'];
		
		if ($sourceData['type'] == 'info')
			$service = app(InfoService::class);
		else
			return ResponseLib::initialize()->fail('下載檔案發生錯誤，請重新查詢後下載');
		
		return $service->export($sourceData);
	}
}
