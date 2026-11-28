@extends('layouts.app')
@use('App\Libraries\HelperLib')

@push('styles')
    <link href="{{ HelperLib::versionAsset('styles/festival/main.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ HelperLib::versionAsset('scripts/festival/main.js') }}" defer></script>
@endpush

@section('content')

<section x-data="carSetting(@js($viewModel->factories), @js($viewModel->carNoList), @js($viewModel->dateConfig))" class="carNo-list container">
	<form method="post" action="{{route('festival.car_backup.save')}}" id="uploadForm" enctype="multipart/form-data" novalidate @submit.prevent="validate()">
		@csrf
		<nav class="group split">
			<div class="field suffix border fill">
				<select x-model="formData.date">
					<option value="0" selected>選擇日期</option>
					<template x-for="(config, date) in dateConfig">
						<option x-text="`${date} (${config.vacaDate})`" :value="date"></option>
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
				<button type="button" class="btn-search large left-round">
					<i>search</i>
					<span>查詢車次</span>
				</button>
				<button class="small-round large red white-text">
					<i>swap_driving_apps</i>
					<span>設為新車次</span>
				</button>
				<button type="button" class="large right-round green white-text">
					<i>reset_settings</i>
					<span>還原車次</span>
				</button>
			</nav>
		</nav>
		<output class="red-text small-text">先查詢確認再執行設定或還原, 若原車次與新車次相同, 表示尚未還原</output>	
	</form>
	
	<div class="space"></div>

	<div class="carNos">
		<div class="tabs cyan-text">
			<template x-for="(name, code) in factories" :key="code">
				<a :class="{'active':activeTab == code}" :data-ui=`#${code}` @click="activeTab = code" x-text="name"></a>
			</template>
		</div>
		
		<template x-for="(factoryName, factoryCode) in factories" :key="factoryCode">
			<div class="page padding" :class="{'active': activeTab === factoryCode }">
				<section class="scrollbar">
					<table class="stripes">
						<thead>
							<tr>
								<th>門店代碼</th>
								<th>門店名稱</th>
								<th>原車次</th>
								<th>新車次</th>
							</tr>
						</thead>
						
						<template x-for="(carNos, date) in carNoList[factoryCode]" :key="date">
							<tbody x-show="date == activeDate">
								<template x-for="(item, idx) in carNos" :key="idx">
									<tr>
										<td x-text="item.storeNo"></td>
										<td x-text="item.storeName"></td>
										<td x-text="item.originalCarNo"></td>
										<td x-text="item.carNo" class="bold red-text"></td>
									</tr>
								</template>
							</tbody>
						</template>
					</table>
				</section>
			</div>
		</template>
	</div>	
</section>
		
<!--  -->
@endsection