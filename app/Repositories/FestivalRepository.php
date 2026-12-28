<?php

namespace App\Repositories;

use App\Enums\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;


class FestivalRepository extends Repository
{
	public function __construct()
	{
		
	}
	
	/* 春節區間
	 * @params: 
	 * @return: array
	 */
	public function getDateRange()
	{
		$db = $this->connectOrderTP();
		$result = $db
			->table('BussinessDate')
			->select('Bussiness_Date as businessDate')
			->orderBy('Day')
			->get()
			->toArray();
		
		return $result;
	}
	
	/* 春節區間
	 * @params: array
	 * @return: array
	 */
	public function setDateRange($businessDate, $config)
	{
		$data = collect($businessDate)->map(function($item, $key) use($config){
			$data = data_get($config, $item);
			
			$temp['Bussiness_Date'] = $item;
			$temp['Day'] 			= $key + 1;
			$temp['Week_Day'] 		= $data['weekDay'];
			$temp['Vaca_Date'] 		= "{$data['vacaDate']}({$data['weekDay']})";
			
			return $temp;
		})->toArray();
		
		#資料都相同, 但四個DB都要Insert
		$db = $this->connectOrderTP();
		$this->_setBusinessDate($db, $data);
		
		$db = $this->connectOrderKH();
		$this->_setBusinessDate($db, $data);
		
		$db = $this->connectOrderTS();
		$this->_setBusinessDate($db, $data);
		
		$db = $this->connectOrderRL();
		$this->_setBusinessDate($db, $data);
		
		return TRUE;
	}
	
	/* 春節區間
	 * @params: array
	 * @return: array
	 */
	private function _setBusinessDate($db, $data)
	{
		$db->table('BussinessDate')->truncate();
		
		$result = $db
			->table('BussinessDate')
			->insert($data);
		
		return $result;
	}
	
	/* 春節產品
	 * @params: array
	 * @return: array
	 */
	public function getProducts($factory, $firstDate = NULL)
	{
		#因不同DB故分工廠抓
		$products = [];
		
		$db = $this->_getConnectionByFactory($factory);
		
		$result = $db->table('Vaca_Menu as m')
					->join('ProductBase as p', 'p.ProductNo', '=', 'm.Sku_Code') #有可能已下架
					->where('Enable', '=', 1)
					->when(!empty($firstDate), function($query) use($firstDate){
						$query->where('m.Pre_Date', $firstDate);
					})
					->select('m.Pre_Date as preDate', 'm.Sku_Code as productNo', 'p.ProductName as productName')
					->orderBy('m.Pre_Date')
					->orderBy('m.Sku_Code')
					->get()
					->toArray();
					
		return $result;
	}
	
	/* 春節產品
	 * @params: array
	 * @return: array
	 */
	public function updateProducts($factory, $products)
	{
		$productByDate = collect($products)->map(function($shortCodes, $date) {
			
			return collect($shortCodes)->map(function($code, $key) use($date){
				$temp['Pre_Date'] 	= $date;
				$temp['Sku_Code']	= $code;
				$temp['Enable']		= 1;
				
				return $temp;
			})->toArray();
				
		})->toArray();
		
		#一天一天新增, 避免批次太多
		$db = $this->_getConnectionByFactory($factory);
		
		foreach($productByDate as $date => $dataSet)
		{
			$db->table('Vaca_Menu')->where('Pre_Date', '=', $date)->delete();
			
			$result = $db->table('Vaca_Menu')->insert($dataSet);
		}
		
		return TRUE;
	}
	
	/* 春節產品
	 * @params: string
	 * @return: array
	 */
	private function _getConnectionByFactory($factory)
	{
		return match ($factory) 
		{
			Factory::TP->value	=> $this->connectOrderTP(),
			Factory::KH->value	=> $this->connectOrderKH(),
			Factory::TS->value	=> $this->connectOrderTS(),
			Factory::RL->value	=> $this->connectOrderRL(),
		};
	}
	
	/* 春節車次
	 * @params: array
	 * @return: array
	 */
	public function getCarNosBackup()
	{
		$db = $this->connectSalesDashboard();
		
		$result = $db->table('festival_car_no')->get()->toArray();
		
		return $result;
	}
	
	/* 春節車次
	 * @params: array
	 * @return: array
	 */
	public function backupCarNos($factory, $carNos)
	{
		$db = $this->connectSalesDashboard();
		
		#整個工廠覆蓋
		$db->table('festival_car_no')->where('factory', '=', $factory)->delete();
		
		foreach($carNos as $data)
		{
			$db->table('festival_car_no')->insert($data);
		}
		
		return TRUE;
	}
	
	/* 春節車次
	 * @params: array
	 * @return: array
	 */
	public function getCarNosFromBackup($queryDate, $factoryList)
	{
		#Local db
		$db = $this->connectSalesDashboard();
		
		$result = $db->table('festival_car_no')
					->where('assignDate', '=', $queryDate)
					->whereIn('factory', $factoryList)
					->get()
					->toArray();
		
		return $result;
	}
	
	/* 春節車次
	 * @params: array
	 * @return: array
	 */
	public function getCarNosFromOrderDB($factoryCode)
	{
		#Local db 一律全取
		$db = $this->_getConnectionByFactory($factoryCode);
		
		$result = $db->table('AccBase')
					->where('Store_Flag', '=', 0)
					->whereNull('CloseDate')
					->select('AccNo as storeNo', 'CarNo as carNo')
					->get()
					->toArray();
		
		return $result;
	}
	
	/* 春節車次-Setting
	 * @params: array
	 * @return: array
	 */
	public function setNewCarNosToOrderDB($factoryCode, $factoryData)
	{
		#Local db 一律全取
		$db = $this->_getConnectionByFactory($factoryCode);
		
		$db->transaction(function () use ($db, $factoryData) {
			foreach ($factoryData as $row) {
				$db->table('AccBase')
					->where('AccNo', '=', $row['storeNo'])
					->update([
						'CarNo' => $row['carNo']
					]);
			}
		});
	
		return TRUE;
	}
	
	/* 春節車次-Setting
	 * @params: array
	 * @return: array
	 */
	public function restoreCarNosToOrderDB($factoryCode, $factoryData)
	{
		#Local db 一律全取
		$db = $this->_getConnectionByFactory($factoryCode);
		
		#for testing
		$db->transaction(function () use ($db, $factoryData) {
			foreach ($factoryData as $row) {
				$db->table('AccBase')
					->where('AccNo', '=', $row['storeNo'])
					->update([
						'CarNo' => $row['originalCarNo']
					]);
			}
		});
	
		return TRUE;
	}
	
	
	/* 預估量
	 * @params: array
	 * @return: array
	 */
	public function getEstimates($factory, $excepts)
	{
		$result = [];
		
		$db = $this->_getConnectionByFactory($factory);
		
		$result = $db->table('PreOrder_Master as m')
					->join('PreOrder_Detail as d', 'd.PreOrder_SN', '=', 'm.SN')
					->join('AccBase as a', 'a.AccNo', '=', 'm.Accno') #有在StoreList的訂單
					->where('d.Qty', '>', 0)
					->whereNotIn('a.AccNo', $excepts)
					->select('m.Pre_Date as preDate' , 'd.Sku_Code as productNo')
					->addSelect(DB::Raw('SUM(QTY) as totalQty'))
					->groupBy('m.Pre_Date')
					->groupBy('d.Sku_Code')
					->orderBy('d.Sku_Code')
					->get()
					->toArray();
					#->ddRawSQL();

		return $result;
	}
	
	/* 預估量Products
	 * @params: array
	 * @return: array
	 */
	public function getEstimateProducts($factory)
	{
		#取所有日期,不重複Product
		$result = [];
		
		$db = $this->_getConnectionByFactory($factory);
		
		$result = $db->table('Vaca_menu as m')
					->join('ProductBase as p', 'p.ProductNo', '=', 'm.Sku_Code')
					->select('p.ProductNo as productNo', 'p.ProductName as productName', 'p.Unit as unit')
					->groupBy('p.ProductNo')
					->groupBy('p.ProductName')
					->groupBy('p.Unit')
					->get()
					->toArray();
					#->ddRawSQL();

		return $result;
	}
	
	/* 訂購狀態
	 * @params: array
	 * @return: array
	 */
	public function getOrderStatus($factory, $queryDate)
	{
		$result = [];
		
		$db = $this->_getConnectionByFactory($factory);
		
		$subQuery = $db->table('PreOrder_Detail')
					->selectRaw('COALESCE(SUM(Qty), 0)') 
					->whereColumn('PreOrder_SN', 'pm.SN');
	
		$result = $db->table('AccBase as ab')
					->join('PreOrder_Master as pm', 'pm.Accno', '=', 'ab.AccNo')
					->whereNull('ab.CloseDate')
					->where('ab.area', '!=', '')
					->where('ab.TtAccNo', '!=', '')
					->select('ab.AccNo as storeId', 'ab.AccName as storeName', 'ab.CarNo as carNo')
					->addSelect('pm.OnBussiness as onBusiness', 'pm.Pre_Date as preOrderDate')
					->selectSub($subQuery, 'qty')
					->get()
					->toArray();
		
		return $result;
	}
	
	/* 訂購狀態-Info
	 * @params: array
	 * @return: array
	 */
	public function getOrderStatusInfo()
	{
		#Table:PreOrder status只有TP有
		$factory = Factory::TP->value;
		
		$result = [];
		$db = $this->_getConnectionByFactory($factory);
		
		$result = $db->table('Pre_Order_Status')
					->select('ACCNO as storeId', 'district as area', 'Inspector as supervisor')
					->groupBy('ACCNO', 'district', 'Inspector')
					->get()
					->toArray();
		
		return $result;
	}
	
	/* 門店帳密
	 * @params: array
	 * @return: array
	 */
	public function getAllStorePassword($factory, $excepts)
	{
		$result = [];
		
		$db = $this->_getConnectionByFactory($factory);
		
		$result = $db->table('AccBase as ab')
					->whereNull('ab.CloseDate')
					->where('ab.area', '!=', '')
					->where('ab.TtAccNo', '!=', '')
					->whereNotIn('ab.AccNo', $excepts)
					->select('ab.AccNo as storeId', 'ab.AccName as storeName', 'ab.Area as storeArea', 'ab.StorePhone as storePhone', 'ab.Inspector as storeSupervisor', 'ab.Password as storePassword')
					->get()
					->toArray();
		
		return $result;
	}
	
	/* 門店帳密
	 * @params: array
	 * @return: array
	 */
	public function setStorePassword($factory, $data)
	{
		if (empty($data))
			return TRUE;
		
		$result = [];
		
		$db = $this->_getConnectionByFactory($factory);
		
		$result = $db->table('AccBase')->upsert(
			$data,
			['AccNo'],
			['Password']
		);
		
		return $result;
	}
}
