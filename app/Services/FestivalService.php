<?php

namespace App\Services;

use App\Facades\AppManager;
use App\Repositories\FestivalRepository;
use App\Libraries\ResponseLib;
use App\Libraries\HelperLib;
use App\Enums\Brand;
use App\Enums\Factory;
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
use OpenSpout\Reader\XLSX\Reader;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style; 
use OpenSpout\Common\Entity\Style\CellAlignment;

#當主Service
class FestivalService
{
	const CACHE_FESTIVAL_ESTIMATE 	= 'festival:estimate';
	const CACHE_FESTIVAL_STATUS		= 'festival:status';
	const CACHE_FESTIVAL_PASSWORD	= 'festival:password';
	
	public function __construct(protected FestivalRepository $_repository)
	{
	}
	
	/* ====================== 主流程 By Name ====================== */
	/* Date Range
	 * @params: 
	 * @return: array
	 */
	public function getDateRange()
	{
		try
		{
			$data['list'] = config('web.purchase.festival.dateRange');
			$data['setting'] = [];
			
			$setting = $this->_repository->getDateRange();
			$data['setting'] = collect($setting)->flatten()->all();
			
			return ResponseLib::initialize($data)->success();
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize($data)->fail('讀取春節日期失敗');
		}
	}
	
	/* Date Range
	 * @params: array
	 * @return: array
	 */
	public function setDateRange($businessDate)
	{
		try
		{
			$data['list'] = config('web.purchase.festival.dateRange');
			$data['setting'] = [];
			
			$this->_repository->setDateRange($businessDate, $data['list']);
			$setting = $this->_repository->getDateRange();
			$data['setting'] = collect($setting)->flatten()->all();
			
			return ResponseLib::initialize($data)->success();
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize($data)->fail('設定春節日期失敗');
		}
	}
	
	/* brand and factory
	 * @params: 
	 * @return: array
	 */
	public function getBrandFactory($brand = NULL)
	{
		$data = [];
		$data[Brand::BAFANG->value] = [Factory::TP->value => Factory::TP->label(), Factory::KH->value => Factory::KH->label()];
		$data[Brand::BUYGOOD->value] = [Factory::TS->value => Factory::TS->label(), Factory::RL->value => Factory::RL->label()];
		
		if (empty($brand))
			return $data;
		else
			return $data[$brand];
	}
	
	/* Enabled Products
	 * @params: 
	 * @return: array
	 */
	public function getProducts()
	{
		try
		{
			$products = [];
			$dateRange = array_keys(config('web.purchase.festival.dateRange'));
			$factoryList = collect($this->getBrandFactory())->collapse()->keys();
			
			foreach($factoryList as $factory)
			{
				$products[$factory] = $this->_repository->getProducts($factory);
			}
			
			$products = collect($products)->map(function($items, $key){
				return collect($items)->groupBy('preDate')->toArray();
			});
			
			#補全日期
			$products = $products->map(function($items, $key) use($dateRange){
				$dataDate = array_keys($items);
				$temp = [];
				
				foreach($dateRange as $date)
				{
					if (in_array($date, $dataDate))
						$temp[$date] = $items[$date];
					else
						$temp[$date] = [];
				}
				
				return $temp;
			});
			
			return ResponseLib::initialize($products)->success();
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize()->fail('讀取春節預購產品失敗');
		}
	}
	
	/* Enabled Products
	 * @params: 
	 * @return: array
	 */
	public function setProducts($brand, $factory, $dates, $uploadFile)
	{
		try
		{
			$rawProducts 	= $this->_readProductContent($uploadFile);
			$products		= $this->_parsingProductData($rawProducts, $dates);
			
			if (empty($factory))
				$factoryList = array_keys($this->getBrandFactory($brand));
			
			foreach($factory as $factoryCode)
			{
				$this->_repository->updateProducts($factoryCode, $products);
			}
			
			return ResponseLib::initialize()->success();
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize()->fail('設定春節預購產品失敗');
		}
	}
	
	/* Read Excel Data
	 * @params: object
	 * @return: array
	 */
	private function _readProductContent($uploadFile)
	{
		$realPath = $uploadFile->getRealPath();
		
        $reader = new Reader();
        $reader->open($realPath);

        $result = [];
		
		#結果放成同一維array即可
        foreach ($reader->getSheetIterator() as $sheet) 
		{
            foreach ($sheet->getRowIterator() as $index => $row) 
			{
				#排除Header
				if ($index == 1)
					continue;
				
				/* $rowData = $row->toArray();
                $result[] = $rowData; */ 
				
				$cells = $row->getCells();
				
				foreach ($cells as $key => $cell) 
				{
					#取得儲存格的實際值
					if ($key == 0)
						$result[] = str_pad((string) $cell->getValue(), 4, '0', STR_PAD_LEFT);
				}
            }
        }
		
		$reader->close();
		
		return $result;
	}
	
	/* Parsing data for product
	 * @params: object
	 * @return: array
	 */
	private function _parsingProductData($content, $dates)
	{
		$data = [];
		
		foreach($dates as $date)
		{
			$data[$date] = collect($content)->filter(function ($item, $key){
				if (empty($item))
					return FALSE;
				
				if (! ctype_digit($item)) #非簡碼格式
					return FALSE;
				
				return TRUE;
			})->sort()->toArray();
		}
		
		return $data;
	}
	
	/* 車次備份
	 * @params: 
	 * @return: array
	 */
	public function getCarBackup()
	{
		try
		{
			$carNos = $this->_repository->getCarNosBackup();
			$backupFactory = collect($carNos)->pluck('factory')->unique()->toArray();
			
			$dbCarNos = [];
			
			foreach($backupFactory as $factory)
			{
				#舊系統DB
				$factoryCarNos = $this->_repository->getCarNosFromOrderDB($factory);
				$dbCarNos[$factory] = collect($factoryCarNos)->mapWithKeys(function($item, $key){
					return [$item['storeNo'] => $item['carNo']];
				})->toArray();
			}
			
			$carList = collect($carNos)->groupBy('factory')->map(function($items, $key) use($dbCarNos){
				$realSetting = data_get($dbCarNos, $key, []);
				
				return collect($items)->map(function($item, $key) use($realSetting){
					$item['realCarNo'] 	= data_get($realSetting, $item['storeNo'], '');
					$item['isMatch']	= $item['originalCarNo'] == $item['realCarNo'];
					
					return $item;
				})->groupBy('assignDate')->toArray();
				
			})->toArray();
			
			return ResponseLib::initialize($carList)->success();
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize()->fail('讀取春節車次備份失敗');
		}
	}
	
	/* 車次備份
	 * @params: 
	 * @return: array
	 */
	public function updateCarBackup($brand, $factory, $uploadFile)
	{
		try
		{
			$dateRange 	= array_keys(config('web.purchase.festival.dateRange'));
			$rawCars	= $this->_readCarContent($uploadFile, $dateRange);
			$carNos		= $this->_parsingCarNo($rawCars, $factory);
			
			$this->_repository->backupCarNos($factory, $carNos);
			
			return ResponseLib::initialize()->success('設定完成');
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize()->fail('備份春節車次失敗');
		}
	}
	
	/* Read Excel Data
	 * @params: object
	 * @return: array
	 */
	private function _readCarContent($uploadFile, $dateRange)
	{
		$realPath = $uploadFile->getRealPath();
		
        $reader = new Reader();
        $reader->open($realPath);

        $sheetData = [];
		
		foreach ($reader->getSheetIterator() as $sheet) 
		{
			$result = [];
			$sheetDate = $sheet->getName();
			
			if (! in_array($sheetDate, $dateRange))
				continue;
			
            foreach ($sheet->getRowIterator() as $index => $row) 
			{
				#排除Header
				if ($index == 1)
					continue;
				
				$result[] = $row->toArray();
            }
			
			$sheetData[$sheetDate] = $result;
        }
		
		$reader->close();
		
		if (empty($sheetData))
			throw new Exception('備份春節車次失敗');
			
		return $sheetData;
	}
	
	/* Parsing data for car no
	 * @params: object
	 * @return: array
	 */
	private function _parsingCarNo($rawCars, $factory)
	{
		$data = [];
		
		$data = collect($rawCars)->map(function ($items, $date) use($factory){
			
			return collect($items)->map(function($item, $key) use($factory, $date){
				$temp['factory'] 		= $factory;
				$temp['storeNo'] 		= (string)$item[0];
				$temp['storeName'] 		= $item[1];
				$temp['originalCarNo']	= $item[2];
				$temp['carNo']			= (string)$item[3];
				$temp['assignDate']		= $date;
				
				return $temp;
			})->toArray();
		});
		
		return $data;
	}
	
	
	/* 車次設定查詢
	 * @params: 
	 * @return: array
	 */
	public function queryCarNos($queryDate, $factoryList)
	{
		try
		{
			#取兩個不同來源
			$backupCarNos = $this->_repository->getCarNosFromBackup($queryDate, $factoryList);
			if(empty($backupCarNos))
				return ResponseLib::initialize()->fail('查無春節車次設定');
			
			$backupCarNos = collect($backupCarNos)->groupBy('factory');
			
			#只取有備份的
			$backupFactory = $backupCarNos->keys()->all();
			$dbCarNos = [];
			
			foreach($backupFactory as $factory)
			{
				#舊系統DB
				$carNos = $this->_repository->getCarNosFromOrderDB($factory); #true for testing
				$dbCarNos[$factory] = collect($carNos)->mapWithKeys(function($item, $key){
					return [$item['storeNo'] => $item['carNo']];
				})->toArray();
			}
			
			#整合
			$result = $backupCarNos->map(function($items, $key) use($dbCarNos){
				$realSetting = data_get($dbCarNos, $key, []);
				
				return collect($items)->map(function($item, $key) use($realSetting){
					$item['realCarNo'] = data_get($realSetting, "{$item['storeNo']}", '');
					$item['isMatch'] = $item['originalCarNo'] == $item['realCarNo'];
					return $item;
				})->toArray();
				
			})->toArray();
			
			return ResponseLib::initialize($result)->success();
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize()->fail('查詢春節車次設定失敗');
		}
	}
	
	/* 新車次設定
	 * @params: 
	 * @return: array
	 */
	public function settingCarNos($queryDate, $factoryList)
	{
		try
		{
			#取兩個不同來源
			$backupCarNos = $this->_repository->getCarNosFromBackup($queryDate, $factoryList);
			
			if (empty($backupCarNos))
				return ResponseLib::initialize()->fail('目前無春節車次備份可設定');
			
			$backupCarNos = collect($backupCarNos)->groupBy('factory')->map(function($items, $key){
				
				return collect($items)->map(function($item, $key){
					$temp['storeNo']	= $item['storeNo'];
					$temp['carNo'] 		= $item['carNo'];
				
					return $temp;
				})->toArray();
				
			})->toArray();
			
			foreach($backupCarNos as $factory => $factoryData)
			{
				#舊系統DB
				$result = $this->_repository->setNewCarNosToOrderDB($factory, $factoryData);
			}
			
			return ResponseLib::initialize()->success();
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize()->fail('設定春節車次設定失敗');
		}
	}
	
	/* 車次還原
	 * @params: 
	 * @return: array
	 */
	public function restoreCarNos($queryDate, $factoryList)
	{
		try
		{
			#取兩個不同來源
			$backupCarNos = $this->_repository->getCarNosFromBackup($queryDate, $factoryList);
			
			if (empty($backupCarNos))
				return ResponseLib::initialize()->fail('目前無春節車次備份可還原');
			
			$backupCarNos = collect($backupCarNos)->groupBy('factory')->map(function($items, $key){
				
				return collect($items)->map(function($item, $key){
					$temp['storeNo']		= $item['storeNo'];
					$temp['originalCarNo'] 	= $item['originalCarNo'];
				
					return $temp;
				})->toArray();
				
			})->toArray();
			
			foreach($backupCarNos as $factory => $factoryData)
			{
				#舊系統DB
				$result = $this->_repository->restoreCarNosToOrderDB($factory, $factoryData);
			}
			
			return ResponseLib::initialize()->success();
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize()->fail('還原春節車次設定失敗');
		}
	}
	
	
	/* 預估量查詢
	 * @params: 
	 * @return: array
	 */
	public function getEstimates($factory)
	{
		try
		{
			$excepts	= config('web.purchase.festival.storeExcepts');
			
			$result = [];
			$result['factory'] = $factory;
			
			$estimates	= $this->_repository->getEstimates($factory, $excepts);
			$products 	= $this->_repository->getEstimateProducts($factory);
			
			$result['productList'] = collect($products)->mapWithKeys(function($item, $key){
				$temp['no'] 	= $item['productNo'];
				$temp['name'] 	= $item['productName'];
				$temp['unit'] 	= $item['unit'];
				
				return ["_{$item['productNo']}" => $temp];
			})->toArray();
			
			#依日期,productNo
			$result['dayEstimates'] = collect($estimates)->groupBy('preDate')->map(function($items, $date){
				return collect($items)->groupBy('productNo')->map(function($items, $key){
					return collect($items)->pluck('totalQty')->sum();
				})->sortKeys()->toArray();

			})->toArray();
			
			return ResponseLib::initialize($result)->success();
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize()->fail('查詢預估量失敗');
		}
	}
	
	/* Export estimate data
	 * @params: array
	 * @return: array
	 */
	public function exportEstimatData($data)
	{
		try
		{
			if (empty($data))
				return ResponseLib::initialize()->fail('資料已過期，請重新查詢後下載');
			
			$result = $this->_buildEstimateExport($data);
			
			$factoryName = (Factory::tryFrom($data['factory']))->label();
			
			#Write export to file
			$now = now()->format('Y-m-d');
			$fileName = Str::replaceArray('?', [$factoryName, $now], '春節預購_總量_?_?.xlsx');
			$filePath = Storage::disk('export')->path($fileName);
			
			$writer = new Writer();
			$writer->openToFile($filePath);
			
			$centerStyle = (new Style())->setCellAlignment(CellAlignment::CENTER);
			
			$sheet = $writer->getCurrentSheet();
			$sheet->setName('春節預購');
				
			foreach($result as $data)
			{
				$row =  Row::fromValues($data, $centerStyle);
				$writer->addRow($row);
			}
			
			$writer->close();
			return ResponseLib::initialize($fileName)->success();
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize('檔案下載失敗，請重新查詢')->fail();
		}
	}
	
	/* Build data for export
	 * @params: array
	 * @return: array
	 */
	private function _buildEstimateExport($data)
	{
		$productList	= $data['productList'];
		$dayEstimates 	= $data['dayEstimates'];
		$dateRange		= array_keys(config('web.purchase.festival.dateRange'));
		
		$header = collect(['產品代碼', '產品名稱'])->merge($dateRange)->merge(['單位'])->all();
		
		#已改為一次一個工廠
		$sheet = [];
		$sheet[] = $header;
		
		foreach($productList as $product)
		{
			$productNo = $product['no'];
			
			$row = [];
			$row[] = $productNo;
			$row[] = $product['name'];
			
			foreach($dateRange as $date)
			{
				$qty = data_get($dayEstimates, "{$date}.{$productNo}", 0);
				$row[] = intval($qty);
			}
			$row[] = $product['unit'];
			
			$sheet[] = $row;
		}
		
		return $sheet;
	}
	
	/* 訂貨狀態
	 * @params: 
	 * @return: array
	 */
	public function getOrderStatus($factory)
	{
		try
		{
			#取單一工廠全部天數
			$dateRange 	= config('web.purchase.festival.dateRange');
			$excepts	= config('web.purchase.festival.storeExcepts');
			$statusData = $this->_repository->getOrderStatus($factory, $dateRange);
			$storeInfo	= $this->_repository->getOrderStatusInfo();
			
			$storeInfo = collect($storeInfo)->mapWithKeys(function($item, $key){
				$temp['area'] 		= $item['area'];
				$temp['supervisor'] = $item['supervisor'];
				
				return [$item['storeId'] => $temp];
			})->toArray();
			
			$storeList = [];
			
			$storeList = collect($statusData)->filter(function($item, $key) use($excepts){
				return ! in_array($item['storeId'], $excepts);
			})->groupBy('storeId')->map(function($items, $key) use($storeInfo){
				
				$temp['storeId']	= $items->pluck('storeId')->first();
				$temp['storeName'] 	= $items->pluck('storeName')->first();
				$temp['area']		= data_get($storeInfo, "{$temp['storeId']}.area", '');
				$temp['supervisor']	= data_get($storeInfo, "{$temp['storeId']}.supervisor", '');
				$temp['carNo']		= $items->pluck('carNo')->first();
				
				$temp['dayStatus'] = collect($items)->mapWithKeys(function($item, $key){
					$onBusiness = boolval($item['onBusiness']);
					$qty		= intval($item['qty']);
					
					$data['onBusiness'] = $onBusiness;
					
					if ($onBusiness && $qty > 0)
					{
						$data['status'] = TRUE; #判別正常/異常
						$data['desc']	= '營業';
					}
					else if ($onBusiness && $qty <= 0)
					{
						$data['status'] = FALSE;
						$data['desc']	= '營業-未訂貨';
					}
					else if (! $onBusiness && $qty > 0)
					{
						$data['status'] = FALSE;
						$data['desc']	= '店休-已訂貨';
					}
					else if (! $onBusiness && $qty <= 0)
					{
						$data['status'] = TRUE;
						$data['desc']	= '店休';
					}
					
					return [$item['preOrderDate'] => $data];
				})->toArray();
				
				return $temp;
			})->values()->toArray();
			
			return ResponseLib::initialize($storeList)->success();
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize()->fail('讀取春節訂購狀態失敗');
		}
	}
	
	/* Export status data
	 * @params: array
	 * @return: array
	 */
	public function exportStatusData($factory, $data, $allStore = FALSE)
	{
		try
		{
			if (empty($data))
				return ResponseLib::initialize()->fail('資料已過期，請重新查詢後下載');
			
			$factoryName = Factory::tryFrom($factory)->label();
			
			if ($allStore)
				$fileName = $this->_buildAllStatusExport($factoryName, $data); #all shop
			else
				$fileName = $this->_buildOnBusinessStatusExport($factoryName, $data); #only on business	
			
			return ResponseLib::initialize($fileName)->success();
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize('檔案下載失敗，請重新查詢')->fail();
		}
	}
	
	/* Build data for export
	 * @params: array
	 * @return: array
	 */
	private function _buildOnBusinessStatusExport($factoryName, $data)
	{
		#依日期分sheet
		$dateRange	= array_keys(config('web.purchase.festival.dateRange'));
		$header 	= ['門店代碼', '門店名稱', '原車次', '新車次'];
		
		$sheets = [];
		foreach($dateRange as $date)
		{
			$sheetData = [];
			$sheetData[] = $header;
			
			foreach($data as $store)
			{
				$onBusiness = $store['dayStatus'][$date]['onBusiness'];
				$status = $store['dayStatus'][$date]['status'];
				
				if ($onBusiness == FALSE OR $status == FALSE)
					continue;
				
				$row = [];
			
				$row[] = $store['storeId'];
				$row[] = $store['storeName'];
				$row[] = $store['carNo'];
				$row[] = '';
				
				$sheetData[] = $row;
			}
			
			$sheets[$date] = $sheetData; 
		}
		
		#Write export to file
		$now = now()->format('Y-m-d');
		$fileName = Str::replaceArray('?', [$factoryName, $now], '春節營業店家_?_?.xlsx');
		$filePath = Storage::disk('export')->path($fileName);
			
		$writer = new Writer();
		$writer->openToFile($filePath);
			
		$centerStyle = (new Style())->setCellAlignment(CellAlignment::CENTER);
			
		$index = 0;
		foreach($sheets as $date => $sheetData)
		{
			$sheet = ($index == 0) ? $writer->getCurrentSheet() : $writer->addNewSheetAndMakeItCurrent();
			$sheet->setName($date);
			
			foreach($sheetData as $sheetRow)
			{
				$row =  Row::fromValues($sheetRow, $centerStyle);
				$writer->addRow($row);
			}
			
			$index++;
		}
		
		$writer->close();
		
		return $fileName;
	}
	
	/* Build data for export
	 * @params: array
	 * @return: array
	 */
	private function _buildAllStatusExport($factoryName, $data)
	{
		#業務用不用sheet
		$dateRange	= array_keys(config('web.purchase.festival.dateRange'));
		$header 	= array_merge(['區域', '門店代碼', '門店名稱', '督導'], $dateRange);
		
		$sheetData = [];
		$sheetData[] = $header;
		
		foreach($data as $store)
		{
			$row = [];
			$row[] = $store['area'];
			$row[] = $store['storeId'];
			$row[] = $store['storeName'];
			$row[] = $store['supervisor'];
			
			foreach($dateRange as $date)
			{
				$onBusiness = $store['dayStatus'][$date]['onBusiness'];
				$status = $store['dayStatus'][$date]['status'];
				$row[] = data_get($store, "dayStatus.{$date}.desc", '');
			}
			
			$sheetData[] = $row;
		}
			
		#Write export to file
		$now = now()->format('Y-m-d');
		$fileName = Str::replaceArray('?', [$factoryName, $now], '春節所有店家營業狀態_?_?.xlsx');
		$filePath = Storage::disk('export')->path($fileName);
			
		$writer = new Writer();
		$writer->openToFile($filePath);
			
		$centerStyle = (new Style())->setCellAlignment(CellAlignment::CENTER);
			
		$sheet = $writer->getCurrentSheet();
		$sheet->setName($factoryName);
			
		foreach($sheetData as $sheetRow)
		{
			$row =  Row::fromValues($sheetRow, $centerStyle);
			$writer->addRow($row);
		}
		
		$writer->close();
		
		return $fileName;
	}
	
	/* 門店帳密
	 * @params: 
	 * @return: array
	 */
	public function getAllStorePassword($factory)
	{
		try
		{
			$excepts	= config('web.purchase.festival.storeExcepts');
			
			$storeList = $this->_repository->getAllStorePassword($factory, $excepts);
			
			return ResponseLib::initialize($storeList)->success();
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize()->fail('讀取門店設定失敗');
		}
	}
	
	/* 門店帳密
	 * @params: 
	 * @return: array
	 */
	public function setStorePassword($factory)
	{
		try
		{
			$excepts = config('web.purchase.festival.storeExcepts');
			$storeList = $this->_repository->getAllStorePassword($factory, $excepts);
			
			#過濾去尚未設定的, 尾碼不是4個a
			$data = collect($storeList)->filter(function($item, $key){
				return ! empty($item['storePhone']);
			})->filter(function($item, $key){
				if (! Str::endsWith($item['storePassword'], 'aaaaa'))
					return TRUE;
				
				if (strlen($item['storePassword']) > 8)
					return TRUE;
				
				$phone4Char = Str::of($item['storePhone'])->replace('-', '')->substr(-4)->toString();
				
				if ($item['storePassword'] != "{$phone4Char}aaaa")
					return TRUE;
				
			})->map(function($item, $key){
				$temp['AccNo'] 		= $item['storeId'];
				$temp['AccName']	= $item['storeName'];
				
				$phone4Char = Str::of($item['storePhone'])->replace('-', '')->substr(-4)->toString();
				$temp['Password'] 	= "{$phone4Char}aaaa";
				
				return $temp;
			})->toArray();
			
			$result = $this->_repository->setStorePassword($factory, $data);
			
			return ResponseLib::initialize()->success();
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize()->fail('設定門店密碼失敗');
		}
	}
	
	/* Export status data
	 * @params: array
	 * @return: array
	 */
	public function exportPasswordData($factory, $data)
	{
		try
		{
			if (empty($data))
				return ResponseLib::initialize()->fail('資料已過期，請重新查詢後下載');
			
			$factoryName = Factory::tryFrom($factory)->label();
			
			$sheetData = [];
			$sheetData[] = ['地區', '門店代碼', '門店名稱', '門店電話', '督導', '密碼'];
			
			foreach($data as $store)
			{
				$row = [];
			
				$row[] = $store['storeArea'];
				$row[] = $store['storeId'];
				$row[] = $store['storeName'];
				$row[] = $store['storePhone'];
				$row[] = $store['storeSupervisor'];
				$row[] = $store['storePassword'];
				
				$sheetData[] = $row;
			}
				
			#Write export to file
			$now = now()->format('Y-m-d');
			$fileName = Str::replaceArray('?', [$now], '門店春節預購帳號_?.xlsx');
			$filePath = Storage::disk('export')->path($fileName);
			
			$writer = new Writer();
			$writer->openToFile($filePath);
			
			$centerStyle = (new Style())->setCellAlignment(CellAlignment::CENTER);
			
			$sheet = $writer->getCurrentSheet();
			$sheet->setName($factoryName);
			
			foreach($sheetData as $sheetRow)
			{
				$row =  Row::fromValues($sheetRow, $centerStyle);
				$writer->addRow($row);
			}
				
			$writer->close();
			return ResponseLib::initialize($fileName)->success();
		}
		catch(Exception $e)
		{
			Log::channel('appServiceLog')->error($e->getMessage(), [ __class__, __function__, __line__]);
			return ResponseLib::initialize('檔案下載失敗，請重新查詢')->fail();
		}
	}
}
