@extends('layouts.app')
@use('App\Libraries\HelperLib')

@push('styles')
    <link href="{{ HelperLib::versionAsset('styles/festival/main.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ HelperLib::versionAsset('scripts/festival/main.js') }}" defer></script>
@endpush

@section('content')

<dialog x-data="carBackupForm(@js($viewModel->brands), @js($viewModel->brandFactory))" class="update-form container top" id="import">
	<h5>備份車次</h5>
	<div class="space"></div>	
	<form method="post" action="{{route('festival.car_backup.save')}}" id="uploadForm" enctype="multipart/form-data" novalidate @submit.prevent="validateUpload()">
		@csrf
		<div class="field middle-align no-margin">
			<nav>
				<template x-for="(name, id) in brands" :key="id">
					<label class="radio field-red">
						<input type="radio" name="brand" x-model="formData.brand" :value="id"">
						<span x-text="name"></span>
					</label>
				</template>
			</nav>
			<nav>
				<template x-for="(name, id) in factoryList" :key="id">
					<label class="radio field-blue">
						<input type="radio" name="factory" x-model="formData.factory" :value="id">
						<span x-text="name"></span>
					</label>
				</template>
				<label class="red-text">會套用所有勾選的工廠</label>
			</nav>
		</div>
		
		<div class="field label prefix border s6" :class="Helper.hasError(errors, 'uploadFile')">
			<i>file_open</i>
			<input type="file" name="uploadFile" accept=".xlsx" @change="validateFile($event);" x-ref="fileInput">
			<input type="text" :value="uploadFileName">
			<label>上傳車次Excel</label>
		</div>
		<ul>
			<li class="red-text small-text">依Excel內容全覆蓋，每個Sheet須以日期命名，如：2027-02-04</li>
			<li class="red-text small-text">Excel格式(列)：第一列：標題(不讀取)，第二列開始為資料</li>
			<li class="red-text small-text">Excel格式(欄)：第一欄：門店代號，第二欄：門店名稱，第三欄：原車次，第四欄：新車次</li>
		</ul>
		
		<nav class="group split">
			<button type="submit" class="left-round light-green large">
				<i>upload_file</i>
				<span>更新</span>
			</button>
			<button type="button" class="right-round black large btn-clear" @click="clearFileInput()">
				<i>backspace</i>
			</button>
		</nav>
	</form>
</dialog>
	
<section x-data="carBackupList(@js($viewModel->factories), @js($viewModel->carNoList), @js($viewModel->dateConfig))" class="product-list container">
	<nav>
		<button type="button" class="large" data-ui="#import">
			<i>upload_file</i>
			<span>備份車次</span>
		</button>
		<nav class="group split">
			<button type="button" class="left-round light-blue large" disabled>
				<span>查看設定</span>
			</button>
			<div class="field suffix border fill">
				<select x-model="activeDate">
					<option value="0" selected>選擇日期</option>
					<template x-for="(config, date) in dateConfig">
						<option x-text="`${date} (${config.vacaDate})`" :value="date"></option>
					</template>
				</select>
				<i>arrow_drop_down</i>
			</div>
		</nav>
	</nav>
	<ul>
		<li class="red-text small-text">列表的實際車次為系統資料庫設定值，原車次及新車次是Excel匯入的數據</li>
		<li class="red-text small-text">列表的實際車次若不等於原車次，表示備份的車次與目前系統設定值不同，須確認後重新匯入</li>
		<li class="red-text small-text"><b class="purple-text">春節車次設定</b>會依據此備份資料執行車次變更及還原</li>
	</ul>
	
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
								<th>實際車次</th>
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
										<td>
											<span x-text="item.realCarNo" class="bold red-text"></span>
											<i x-show="!item.isMatch" class="orange-text fill">warning</i>
										</td>
										<td x-text="item.originalCarNo"></td>
										<td x-text="item.carNo" class="bold pink-text"></td>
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