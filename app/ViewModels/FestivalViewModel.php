<?php

namespace App\ViewModels;

use App\ViewModels\Attributes\attrStatus;
use App\ViewModels\Attributes\attrActionBar;
use App\ViewModels\Attributes\attrAllowAction;
use App\ViewModels\Attributes\attrResponse;
use App\Enums\Brand;
use App\Enums\Factory;
use App\Enums\Functions;
use App\Enums\FormAction;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Fluent;

class FestivalViewModel extends Fluent
{
	use attrStatus, attrActionBar, attrAllowAction, attrResponse;
	
	public function __construct()
	{
		$this->function		= NULL;
		$this->action 		= FormAction::LIST; 
		$this->backRoute 	= '';
		$this->success();
	}
	
	/* initialize
	 * @params: enum
	 * @params: string
	 * @params: string
	 * @return: void
	 */
	public function initialize($function)
	{
		$this->function = $function;
		$this->result 	= [];
		
		$this->dateConfig	= config('web.purchase.festival.dateRange'); #有包含初幾
		$this->brands 		= Brand::toArray();
		$this->factories	= Factory::toArray();
	}
	
	public function initCarFormAction()
	{
		#僅車次設定用
		$this->set('formAction.query', route('festival.car.query'));
		$this->set('formAction.setting', route('festival.car.setting'));
		$this->set('formAction.restore', route('festival.car.restore'));
	}
	
	public function initPasswordFormAction()
	{
		#僅車次設定用
		$this->set('formAction.query', route('festival.password.query'));
		$this->set('formAction.default', route('festival.password.default'));
	}
}