<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\FestivalService;
use App\ViewModels\FestivalViewModel;
use App\Enums\Brand;
use App\Enums\Factory;
use App\Enums\FormAction;
use App\Enums\Functions;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LegacyOrderAccountController extends Controller
{
	#過渡期舊系統用, 故會先都寫在一起不拆分Controller, 以方便未來移除
	public function __construct(protected FestivalService $_service, protected FestivalViewModel $_viewModel)
	{
	}
	
	################春節區間-Start
	public function dateRange(Request $request)
	{
		$response = $this->_service->getDateRange();
		
		$this->_viewModel->initialize(Functions::FESTIVAL_DATE_RANGE);
		$this->_viewModel->dateRange($response);
		
		if ($response->status === FALSE)
			$this->_viewModel->fail($response->msg);
		else
			$this->_viewModel->success();
		
		$this->_viewModel->dateRange = $response->data;
		
		return view('festival.date_range')->with('viewModel', $this->_viewModel);
	}
	
	public function dateRangeSetting(Request $request)
	{
		$businessDate =  $request->array('businessDate');
		$response = $this->_service->setDateRange($businessDate);
		
		if ($response->status === FALSE)
			$this->_viewModel->fail($response->msg);
		else
			$this->_viewModel->success();
		
		$this->_viewModel->initialize(Functions::FESTIVAL_DATE_RANGE);
		$this->_viewModel->dateRange = $response->data;
		
		return view('festival.date_range')->with('viewModel', $this->_viewModel);
	}
	################春節區間-end
	
	################春節菜單產品-Start
	public function product(Request $request)
	{
		$response = $this->_service->getProducts();
		
		$this->_viewModel->initialize(Functions::FESTIVAL_PRODUCT);
		$this->_viewModel->brandFactory = $this->_service->getBrandFactory();
		
		if ($response->status === FALSE)
			$this->_viewModel->fail($response->msg);
		else
			$this->_viewModel->success();
		
		$this->_viewModel->productList = $response->data;
		
		return view('festival.products')->with('viewModel', $this->_viewModel);
	}
	
	public function productSetting(Request $request)
	{
		$brand 		= $request->input('brand');
		$factory 	= $request->array('factory');
		$dates 		= $request->array('dates');
		$uploadFile	= $request->file('uploadFile');
		
		$validator = Validator::make($request->all(), [
            'uploadFile' => 'required|file|mimes:xlsx|max:10240',
        ]);
 
        if ($validator->fails()) 
		{
			$this->_viewModel->fail('上傳檔案格式錯誤或無法辨識');
			return view('festival.products')->with('viewModel', $this->_viewModel);
		}
		
		$response = $this->_service->setProducts($brand, $factory, $dates, $uploadFile);
		
		if ($response->status === FALSE)
			$this->_viewModel->fail($response->msg);
		else
			$this->_viewModel->success();
		
		$response = $this->_service->getProducts();
		
		$this->_viewModel->initialize(Functions::FESTIVAL_PRODUCT);
		$this->_viewModel->brandFactory = $this->_service->getBrandFactory();
		$this->_viewModel->productList = $response->data;
		
		return view('festival.products')->with('viewModel', $this->_viewModel);
	}
	################春節菜單產品-end
	
	################春節車次Backup-Start
	/* 春節車次Backup
	 * @params: request
	 * @return: view
	 */
	public function carBackup(Request $request)
	{
		$this->_viewModel->initialize(Functions::FESTIVAL_CAR_BACKUP);
		$this->_viewModel->brandFactory = $this->_service->getBrandFactory();
		
		$response = $this->_service->getCarBackup();
		
		if ($response->status === FALSE)
			$this->_viewModel->fail($response->msg);
		else
			$this->_viewModel->success();
		
		$this->_viewModel->carNoList = $response->data;
		
		return view('festival.car_backup')->with('viewModel', $this->_viewModel);
	}
	
	/* 春節車次Backup
	 * @params: request
	 * @return: view
	 */
	public function carBackupSave(Request $request)
	{
		$brand 		= $request->input('brand');
		$factory 	= $request->input('factory');
		$uploadFile	= $request->file('uploadFile');
		
		$validator = Validator::make($request->all(), [
            'uploadFile' => 'required|file|mimes:xlsx|max:10240',
        ]);
 
        if ($validator->fails()) 
		{
			$this->_viewModel->fail('上傳檔案格式錯誤或無法辨識');
			return view('festival.car_backup')->with('viewModel', $this->_viewModel);
		}
		
		$response = $this->_service->updateCarBackup($brand, $factory, $uploadFile);
		
		if ($response->status === FALSE)
			$this->_viewModel->fail($response->msg);
		else
			$this->_viewModel->success($response->msg);
		
		$response = $this->_service->getCarBackup();
		
		$this->_viewModel->initialize(Functions::FESTIVAL_CAR_BACKUP);
		$this->_viewModel->brandFactory = $this->_service->getBrandFactory();
		$this->_viewModel->carNoList = $response->data;
		
		return view('festival.car_backup')->with('viewModel', $this->_viewModel);
	}
	################春節車次Backup-end
	
	
	################春節車次變更-Start
	/* 春節車次變更
	 * @params: request
	 * @return: view
	 */
	public function cars(Request $request)
	{
		$this->_viewModel->initialize(Functions::FESTIVAL_CARS);
		$this->_viewModel->brandFactory = $this->_service->getBrandFactory();
		$this->_viewModel->initCarFormAction();
		$this->_viewModel->set('formData.date', '0');
		$this->_viewModel->set('formData.factory', []);
		$this->_viewModel->carNoList = [];
		
		return view('festival.cars')->with('viewModel', $this->_viewModel);
	}
	
	/* 春節車次查詢
	 * @params: request
	 * @return: view
	 */
	public function carQuery(Request $request)
	{
		$queryDate 		= $request->input('queryDate');
		$factoryList 	= $request->array('factory');
		
		$response = $this->_service->queryCarNos($queryDate, $factoryList);
		
		if ($response->status === FALSE)
			$this->_viewModel->fail($response->msg);
		else
			$this->_viewModel->success();
		
		$this->_viewModel->initialize(Functions::FESTIVAL_CARS);
		$this->_viewModel->brandFactory = $this->_service->getBrandFactory();
		$this->_viewModel->initCarFormAction();
		$this->_viewModel->set('formData.date', $queryDate);
		$this->_viewModel->set('formData.factory', $factoryList);
		
		$this->_viewModel->carNoList = $response->data;
		
		return view('festival.cars')->with('viewModel', $this->_viewModel);
	}
	
	/* 春節車次設定
	 * @params: request
	 * @return: view
	 */
	public function carSetting(Request $request)
	{
		$queryDate 		= $request->input('queryDate');
		$factoryList 	= $request->array('factory');
		
		$response = $this->_service->settingCarNos($queryDate, $factoryList);
		
		if ($response->status === FALSE)
			$this->_viewModel->fail($response->msg);
		else
			$this->_viewModel->success('新車次設定完成');
		
		$this->_viewModel->initialize(Functions::FESTIVAL_CARS);
		$this->_viewModel->brandFactory = $this->_service->getBrandFactory();
		$this->_viewModel->initCarFormAction();
		$this->_viewModel->set('formData.date', $queryDate);
		$this->_viewModel->set('formData.factory', $factoryList);
		
		$response = $this->_service->queryCarNos($queryDate, $factoryList);
		$this->_viewModel->carNoList = $response->data;
		
		return view('festival.cars')->with('viewModel', $this->_viewModel);
	}
	
	/* 春節車次還原
	 * @params: request
	 * @return: view
	 */
	public function carRestore(Request $request)
	{
		$queryDate 		= $request->input('queryDate');
		$factoryList 	= $request->array('factory');
		
		$response = $this->_service->restoreCarNos($queryDate, $factoryList);
		
		if ($response->status === FALSE)
			$this->_viewModel->fail($response->msg);
		else
			$this->_viewModel->success('車次還原完成');
		
		$this->_viewModel->initialize(Functions::FESTIVAL_CARS);
		$this->_viewModel->brandFactory = $this->_service->getBrandFactory();
		$this->_viewModel->initCarFormAction();
		$this->_viewModel->set('formData.date', $queryDate);
		$this->_viewModel->set('formData.factory', $factoryList);
		
		$response = $this->_service->queryCarNos($queryDate, $factoryList);
		$this->_viewModel->carNoList = $response->data;
		
		return view('festival.cars')->with('viewModel', $this->_viewModel);
	}
	################春節車次變更-end
	
	################春節總量預估-Start
	/* 春節總量預估
	 * @params: request
	 * @return: view
	 */
	public function estimate(Request $request)
	{
		$this->_viewModel->initialize(Functions::FESTIVAL_ESTIMATE);
		$this->_viewModel->set('formData.date', '0');
		$this->_viewModel->set('formData.exportAction', '');
		$this->_viewModel->estimateList = [];
		
		return view('festival.estimate')->with('viewModel', $this->_viewModel);
	}
	
	/* 春節總量預估
	 * @params: request
	 * @return: view
	 */
	public function estimateQuery(Request $request)
	{
		$factory = $request->input('factory');
		
		$response = $this->_service->getEstimates($factory);
		
		if ($response->status === FALSE)
			$this->_viewModel->fail($response->msg);
		else
			$this->_viewModel->success();
		
		$this->_viewModel->initialize(Functions::FESTIVAL_ESTIMATE);
		$this->_viewModel->set('formData.factory', $factory);
		$this->_viewModel->set('formData.exportAction', ''); #default
		
		$this->_viewModel->estimates = $response->data;
		
		if (! empty($response->data['dayEstimates']))
		{
			$request->session()->put(FestivalService::CACHE_FESTIVAL_ESTIMATE, $response->data);
			$routeUrl = route('festival.estimate.export', ['token' => bin2hex(FestivalService::CACHE_FESTIVAL_ESTIMATE)]);
			$this->_viewModel->set('formData.exportAction', $routeUrl); #hex2bin
		}
		
		return view('festival.estimate')->with('viewModel', $this->_viewModel);
	}
	
	/* 春節總量預估Export
	 * @params: request
	 * @return: view
	 */
	public function estimateExport(Request $request)
	{
		$this->_viewModel->initialize(Functions::FESTIVAL_ESTIMATE);
		$this->_viewModel->set('formData.factory', '');
		$this->_viewModel->set('formData.exportAction', ''); #default
		
		$sessionKey	= hex2bin($request->input('token'));
		$exportData = $request->session()->get($sessionKey, []);
		$response 	= $this->_service->exportEstimatData($exportData);
		
		if ($response->status === FALSE)
		{
			$this->_viewModel->set('formData.factory', $exportData['factory']);
			$this->_viewModel->fail($response->msg);
			return view('festival.estimate')->with('viewModel', $this->_viewModel);
		}
		else
		{
			$fileName = $response->data; 
			$filePath = Storage::disk('export')->path($fileName);
			
			if (file_exists($filePath)) {
				return response()->download($filePath)->deleteFileAfterSend();
			}
		}
	}
	################春節總量預估-End
	
	
	################春節訂購狀態-Start
	/* 春節訂購狀態
	 * @params: request
	 * @return: view
	 */
	public function orderStatus(Request $request)
	{
		$this->_viewModel->initialize(Functions::FESTIVAL_STATUS);
		$this->_viewModel->brandFactory = $this->_service->getBrandFactory();
		$this->_viewModel->set('formData.factory', '');
		$this->_viewModel->set('formData.exportAction', '');
		$this->_viewModel->storeList = [];
		
		return view('festival.order_status')->with('viewModel', $this->_viewModel);
	}
	
	/* 春節訂購狀態-Query
	 * @params: request
	 * @return: view
	 */
	public function orderStatusQuery(Request $request)
	{
		$factory = $request->input('factory');
		
		$response = $this->_service->getOrderStatus($factory);
		
		if ($response->status === FALSE)
			$this->_viewModel->fail($response->msg);
		else
			$this->_viewModel->success();
		
		$this->_viewModel->initialize(Functions::FESTIVAL_STATUS);
		$this->_viewModel->set('formData.factory', $factory);
		$this->_viewModel->set('formData.exportAction', ''); #default
		
		$this->_viewModel->storeList = $response->data;
		
		#不可直接判別 $response->data
		if (! empty($response->data[0]))
		{
			$request->session()->put(FestivalService::CACHE_FESTIVAL_STATUS, $response->data);
			$routeUrl = route('festival.order_status.export', ['token' => bin2hex(FestivalService::CACHE_FESTIVAL_STATUS), 'factory'=>$factory, 'allStore' => false]);
			$this->_viewModel->set('formData.exportAction', $routeUrl); #hex2bin
			
			$routeUrlAll = route('festival.order_status.export', ['token' => bin2hex(FestivalService::CACHE_FESTIVAL_STATUS), 'factory'=>$factory, 'allStore' => true]);
			$this->_viewModel->set('formData.exportActionAll', $routeUrlAll); #hex2bin
		}
		
		return view('festival.order_status')->with('viewModel', $this->_viewModel);
	}
	
	/* 春節訂購狀態Export
	 * @params: request
	 * @return: view
	 */
	public function orderStatusExport(Request $request)
	{
		$token		= $request->input('token');
		$factory	= $request->input('factory');
		$allStore	= $request->boolean('allStore');
		
		$this->_viewModel->initialize(Functions::FESTIVAL_STATUS);
		$this->_viewModel->set('formData.factory', $factory);
		$this->_viewModel->set('formData.exportAction', ''); #default
		
		$sessionKey	= hex2bin($token);
		$exportData = $request->session()->get($sessionKey, []);
		$response 	= $this->_service->exportStatusData($factory, $exportData, $allStore);
		
		if ($response->status === FALSE)
		{
			$this->_viewModel->fail($response->msg);
			return view('festival.order_status')->with('viewModel', $this->_viewModel);
		}
		else
		{
			$fileName = $response->data; 
			$filePath = Storage::disk('export')->path($fileName);
			
			if (file_exists($filePath)) {
				return response()->download($filePath)->deleteFileAfterSend();
			}
		}
	}
	################春節訂購狀態-End
	
	################門店預設帳密-Start
	/* 門店預設帳密
	 * @params: request
	 * @return: view
	 */
	public function passwordSet(Request $request)
	{
		$this->_viewModel->initialize(Functions::FESTIVAL_PASSWORD);
		$this->_viewModel->initPasswordFormAction();
		$this->_viewModel->brandFactory = $this->_service->getBrandFactory();
		$this->_viewModel->set('formData.factory', '');
		$this->_viewModel->set('formData.exportAction', '');
		$this->_viewModel->storeList = [];
		
		return view('festival.set_password')->with('viewModel', $this->_viewModel);
	}
	
	/* 門店預設帳密-Query or Set
	 * @params: request
	 * @return: view
	 */
	public function passwordQuery(Request $request)
	{
		$factory = $request->input('factory');
		
		$response = $this->_service->getAllStorePassword($factory);
		
		if ($response->status === FALSE)
			$this->_viewModel->fail($response->msg);
		else
			$this->_viewModel->success();
		
		$this->_viewModel->initialize(Functions::FESTIVAL_PASSWORD);
		$this->_viewModel->initPasswordFormAction();
		$this->_viewModel->set('formData.factory', $factory);
		$this->_viewModel->set('formData.exportAction', ''); #default
		
		$this->_viewModel->storeList = $response->data;
		
		if (! empty($this->_viewModel->storeList))
		{
			$request->session()->put(FestivalService::CACHE_FESTIVAL_PASSWORD, $response->data);
			$routeUrl = route('festival.password.export', ['token' => bin2hex(FestivalService::CACHE_FESTIVAL_PASSWORD), 'factory'=>$factory]);
			$this->_viewModel->set('formData.exportAction', $routeUrl); #hex2bin */
		}
		
		return view('festival.set_password')->with('viewModel', $this->_viewModel);
	}
	
	/* 門店預設帳密-Query or Set
	 * @params: request
	 * @return: view
	 */
	public function passwordDefault(Request $request)
	{
		$factory = $request->input('factory');
		
		$response = $this->_service->setStorePassword($factory);
		
		if ($response->status === FALSE)
			$this->_viewModel->fail($response->msg);
		else
			$this->_viewModel->success();
		
		$response = $this->_service->getAllStorePassword($factory);

		$this->_viewModel->initialize(Functions::FESTIVAL_PASSWORD);
		$this->_viewModel->initPasswordFormAction();
		$this->_viewModel->set('formData.factory', $factory);
		$this->_viewModel->set('formData.exportAction', ''); #default
		
		$this->_viewModel->storeList = $response->data;
		
		if (! empty($this->_viewModel->storeList))
		{
			$request->session()->put(FestivalService::CACHE_FESTIVAL_PASSWORD, $response->data);
			$routeUrl = route('festival.password.export', ['token' => bin2hex(FestivalService::CACHE_FESTIVAL_PASSWORD), 'factory'=>$factory]);
			$this->_viewModel->set('formData.exportAction', $routeUrl); #hex2bin */
		}
		
		return view('festival.set_password')->with('viewModel', $this->_viewModel);
	}
	
	/* 門店預設帳密Export
	 * @params: request
	 * @return: view
	 */
	public function passwordExport(Request $request)
	{
		$factory	= $request->input('factory');
		$token		= $request->input('token');
		
		$this->_viewModel->initialize(Functions::FESTIVAL_PASSWORD);
		$this->_viewModel->initPasswordFormAction();
		$this->_viewModel->set('formData.factory', $factory);
		$this->_viewModel->set('formData.exportAction', ''); #default
		
		$sessionKey	= hex2bin($token);
		
		$exportData = $request->session()->get($sessionKey, []);
		$response 	= $this->_service->exportPasswordData($factory, $exportData);
		
		if ($response->status === FALSE)
		{
			$this->_viewModel->fail($response->msg);
			return view('festival.set_password')->with('viewModel', $this->_viewModel);
		}
		else
		{
			$fileName = $response->data; 
			$filePath = Storage::disk('export')->path($fileName);
			
			if (file_exists($filePath)) {
				return response()->download($filePath)->deleteFileAfterSend();
			}
		}
	}
	################門店預設帳密-End
}
