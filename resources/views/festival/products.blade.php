@extends('layouts.app')
@use('App\Libraries\HelperLib')

@push('styles')
    <link href="{{ HelperLib::versionAsset('styles/festival/main.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ HelperLib::versionAsset('scripts/festival/main.js') }}" defer></script>
@endpush

@section('content')

<dialog class="top update-form" id="import" x-data="productForm(@js($viewModel->brands), @js($viewModel->brandFactory), @js($viewModel->dateConfig))">
	<h5>匯入菜單</h5>
	<div class="space"></div>	
	<form method="post" action="{{route('festival.product.setting')}}" id="uploadForm" enctype="multipart/form-data" novalidate @submit.prevent="validateUpload()">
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
					<label class="checkbox field-blue">
						<input type="checkbox" name="factory[]" x-model="formData.factory" :value="id">
						<span x-text="name"></span>
					</label>
				</template>
				<label class="red-text">會套用所有勾選的工廠</label>
			</nav>
			<nav>
				<template x-for="(desc, date) in dateConfig" :key="date">
					<label class="checkbox field-orange">
						<input type="checkbox" name="dates[]" x-model="formData.dates" :value="date">
						<span x-text="`${date}(${desc.vacaDate})`"></span>
					</label>
				</template>
				<label class="red-text">會套用所有勾選的日期</label>
			</nav>
		</div>
		
		<!--div class="field middle-align no-margin">
			<nav>
				<template x-for="(name, id) in factoryList" :key="id">
					<label class="checkbox field-blue">
						<input type="checkbox" name="factory[]" :value="id">
						<span x-text="name"></span>
					</label>
				</template>
				<label class="red-text">未勾選會更新全部廠</label>
			</nav>
		</div-->
		
		<div class="field label prefix border s6" :class="Helper.hasError(errors, 'uploadFile')">
			<i>file_open</i>
			<input type="file" name="uploadFile" accept=".xlsx" @change="validateFile($event);" x-ref="fileInput">
			<input type="text" :value="uploadFileName">
			<label>上傳產品Excel</label>
		</div>
		<ul>
			<li class="red-text medium-text">Excel格式(列)：第一列：標題(不讀取)，第二列開始為資料</li>
			<li class="red-text medium-text">Excel格式(欄)：第一欄：產品簡碼，第二欄：產品名稱(可省略)</li>
			<li class="red-text medium-text">只會讀取第一個Sheet，不同日期有不同菜單，要個別匯入</li>
		</ul>	
			<!--div class="field label border s3" :class="Helper.hasError(errors, 'cols')">
				<input type="text" name="cols" value="" x-ref="cols" @input="errors.delete('cols')" >
				<label>產品代碼欄寬</label>
				<output>每組代碼欄數,須計入空白欄</output>
			</div-->
		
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

	
<section x-data="{factories:@js($viewModel->factories), productList:@js($viewModel->productList), dateConfig:@js($viewModel->dateConfig), activeTab:'TW_TP'}" class="product-list container">
	<button type="button" class="large" data-ui="#import">
		<i>upload_file</i>
		<span>匯入菜單</span>
	</button>
	<div class="products scroll">
		<div class="tabs cyan-text">
			<template x-for="(name, code) in factories" :key="code">
				<a :class="{'active':activeTab == code}" :data-ui=`#${code}` @click="activeTab = code" x-text="name"></a>
			</template>
		</div>
		
		<template x-for="(list, factory) in productList" :key="factory">
			<div class="page padding" :class="{'active': activeTab === factory }">
				<section class="scrollbar">
					<table class="col-table">
						<!--thead>
							<tr>
								<template x-for="(desc, date) in dateConfig" :key="date">
									<th>
										<span x-text="date"></span>
										<span class="badge none" x-text="list[date].length"></span>
									</th>
								</template>
							</tr>
						</thead-->
						<tbody>
							<template x-for="(dateItems, date) in list" :key="date">
							<tr>
								<th>
									<span x-text="`${date} ${dateConfig[date]['vacaDate']}`"></span>
									<span class="badge none" x-text="list[date].length"></span>
								</th>
								<template x-for="(item, idx) in dateItems" :key="idx">
									<td>
										<span x-text="item.productNo"></span>
										<span x-text="item.productName"></span>
									</td>
								</template>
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