<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\LegacyOrderAccountService;
use App\ViewModels\LegacyOrderAccountViewModel;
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
	public function __construct(protected LegacyOrderAccountService $_service, protected LegacyOrderAccountViewModel $_viewModel)
	{
	}
	
	/* 舊系統帳號延期
	 * @params: request
	 * @return: view
	 */
	public function showSearch(Request $request)
	{
		$this->_viewModel->initialize(Functions::LEGACY_ORDER_ACCOUNT);
		$this->_viewModel->searchFormData();
		
		return view('legacy_order.account')->with('viewModel', $this->_viewModel);
	}
	
	/* 舊系統帳號延期-Query
	 * @params: request
	 * @return: view
	 */
	public function search(Request $request)
	{
		$factory = $request->input('factory');
		
		$response = $this->_service->getList($factory);
		
		if ($response->status === FALSE)
			$this->_viewModel->fail($response->msg);
		else
			$this->_viewModel->success();
		
		$this->_viewModel->initialize(Functions::LEGACY_ORDER_ACCOUNT);
		$this->_viewModel->searchFormData($factory);
		$this->_viewModel->accountList = $response->data;
		
		return view('legacy_order.account')->with('viewModel', $this->_viewModel);
	}
	
	/* 舊系統帳號延期-Set
	 * @params: request
	 * @return: view
	 */
	public function extension(Request $request)
	{
		$factory = $request->input('fieldFactory');
		$id = $request->input('fieldId');
		
		$response = $this->_service->extensionAccount($factory, $id);
		
		if ($response->status === FALSE)
			$this->_viewModel->fail($response->msg);
		else
			$this->_viewModel->success($response->msg);
		
		$response = $this->_service->getList($factory);
		
		$this->_viewModel->initialize(Functions::LEGACY_ORDER_ACCOUNT);
		$this->_viewModel->searchFormData($factory);
		$this->_viewModel->accountList = $response->data;
		
		return view('legacy_order.account')->with('viewModel', $this->_viewModel);
	}
	
	
}
