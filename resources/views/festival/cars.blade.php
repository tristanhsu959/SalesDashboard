@extends('layouts.app')
@use('App\Libraries\HelperLib')

@push('styles')
    <link href="{{ HelperLib::versionAsset('styles/festival/main.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ HelperLib::versionAsset('scripts/festival/main.js') }}" defer></script>
@endpush

@section('content')

<section x-data="carSetting(@js($viewModel->carNoList), @js($viewModel->factories), @js($viewModel->dateConfig), @js($viewModel->formAction), @js($viewModel->formData))" class="carNo-list container">
	<form method="post" action="" id="settingForm" enctype="multipart/form-data" novalidate @submit.prevent="validate()" x-ref="settingForm">
		@csrf
		<nav class="group split">
			<div class="field suffix border fill">
				<select name="queryDate" x-model="formData.date">
					<option value="0">選擇日期</option>
					<template x-for="(config, date) in dateConfig">
						<option x-text="`${date} (${config.vacaDate})`" :value="date" :selected="date == formData.date"></option>
					</template>
				</select>
				<i>arrow_drop_down</i>
			</div>
			<div class="field middle-align">
				<nav>
					<template x-for="(name, id) in factories" :key="id">
						<label class="checkbox field-red">
							<input type="checkbox" name="factory[]" x-model="formData.factory" :value="id">
							<span x-text="name"></span>
						</label>
					</template>
				</nav>
			</div>
			
			<nav class="group">
				<button type="button" class="btn-search large left-round" @click="validate('query')">
					<i>search</i>
					<span>查詢車次</span>
				</button>
				<button type="button" class="small-round large red white-text" @click="validate('setting')">
					<i>swap_driving_apps</i>
					<span>設為新車次</span>
				</button>
				<button type="button" class="large right-round green white-text" @click="validate('restore')">
					<i>reset_settings</i>
					<span>還原車次</span>
				</button>
			</nav>
		</nav>
		<ul>
			<li class="red-text small-text">先查詢確認, 再執行設定新車次或還原</li>
			<li class="red-text small-text">原車次等於新車次表示已設定, 反之表示已還原</li>
			<li class="red-text small-text">實際車次不等於原車次表示備份的車次與目前系統設定值不同, 須重新匯入或進系統修正, 否則還原時一律以備份的為主</li>
		</ul>	
	</form>
	
	<div class="space"></div>

	<div class="carNos">
		<div class="tabs cyan-text">
			<template x-for="(name, code) in activeFactoryList" :key="code">
				<a :class="{'active':activeTab == code}" :data-ui=`#${code}` @click="activeTab = code" x-text="name"></a>
			</template>
		</div>
		
		<template x-for="(factoryData, factoryCode) in carNoList" :key="factoryCode">
			<div class="page padding" :class="{'active': activeTab === factoryCode }">
				<section class="scrollbar">
					<table class="stripes">
						<thead>
							<tr>
								<th>門店代碼</th>
								<th>門店名稱</th>
								<th>實際車次</th>
								<th>原車次</th>
								<th>新車次</th>
							</tr>
						</thead>
						
						<tbody>
							<template x-for="(item, idx) in factoryData" :key="idx">
								<tr>
									<td x-text="item.storeNo"></td>
									<td x-text="item.storeName"></td>
									<td>
										<span x-text="item.realCarNo" class="bold red-text"></span>
										<i x-show="!item.isMatch" class="orange-text fill">warning</i>
									</td>
									<td x-text="item.originalCarNo"></td>
									<td x-text="item.carNo" class="bold purple-text"></td>
								</tr>
							</template>
						</tbody>
					</table>
				</section>
			</div>
		</template>
	</div>	
</section>
		
<!--  -->
@endsection