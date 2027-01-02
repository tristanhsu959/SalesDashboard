@extends('layouts.app')
@use('App\Libraries\HelperLib')

@push('styles')
    <link href="{{ HelperLib::versionAsset('styles/festival/main.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ HelperLib::versionAsset('scripts/festival/main.js') }}" defer></script>
@endpush

@section('content')

<section x-data="statusForm(@js($viewModel->storeList), @js($viewModel->factories), @js($viewModel->dateConfig), @js($viewModel->formData))" class="estimate-list container">
	<form method="post" action="{{route('festival.order_status.query')}}" id="statusForm" enctype="multipart/form-data" novalidate @submit.prevent="validate()" x-ref="statusForm">
		@csrf
		<nav class="group">
			<div class="field suffix border fill">
				<select name="factory" x-model="formData.factory">
					<option value="">選擇工廠</option>
					<template x-for="(name, code) in factories">
						<option x-text="name" :value="code" :selected="code == formData.factory"></option>
					</template>
				</select>
				<i>arrow_drop_down</i>
			</div>
			
			<button type="submit" class="light-blue white-text large">
				<i>search</i>
				<span>查詢</span>
			</button>
			<template x-if="formData.exportAction">
				<a type="button" :href="`javascript:window.location.href='${formData.exportAction}'`" class="button red white-text large">
					<i>download_2</i>
					<span>匯出營業店家及車次</span>
				</a>
			</template>
			<template x-if="formData.exportAction">
				<a type="button" :href="`javascript:window.location.href='${formData.exportActionAll}'`" class="button purple white-text large">
					<i>download_2</i>
					<span>匯出所有店家營業狀態</span>
				</a>
			</template>
			<!--template x-if="formData.exportAction">
				<div class="field middle-align">
					<nav>
						<output>篩選：</output>
						<label class="checkbox">
							<input type="checkbox" value="營業" x-model="statusFilter">
							<span>營業</span>
						</label>
						<label class="checkbox">
							<input type="checkbox" value="營業-未訂貨" x-model="statusFilter">
							<span>營業-未訂貨</span>
						</label>
						<label class="checkbox">
							<input type="checkbox" value="店休-已訂貨" x-model="statusFilter">
							<span>店休-已訂貨</span>
						</label>
						<label class="checkbox">
							<input type="checkbox" value="店休" x-model="statusFilter">
							<span>店休</span>
						</label>
					</nav>
				</div>
			</template-->
		</nav>
		<ul>
			<li class="red-text medium-text">匯出營業店家及車次：只有設為營業且有訂貨量才會匯出(訂單組用)</li>
			<li class="red-text medium-text">匯出所有店家營業狀態：匯出所有店家營業狀態及相關資訊(業務用)</li>
		</ul>
	</form>
	
	<div class="space"></div>

	<div class="store-list">
		<section class="scrollbar" x-show="formData.exportAction">
			<table class="stripes">
				<caption x-text="`${factories[formData.factory]} ${Object.keys(filterStoreList).length}家店`" class="align-left"></caption>
				<thead>
					<tr>
						<th>區域</th>
						<th>門店代碼</th>
						<th>門店名稱</th>
						<th>督導</th>
						<!--th>原車次</th-->
						<template x-for="(desc, date) in dateConfig" :key="date">
							<th x-html="`${date}<br>${desc['vacaDate']}`"></th>
						</template>
					</tr>
				</thead>
				
				<tbody>
					<template x-for="(sItem, sKey) in filterStoreList" :key="sKey">
						<tr>
							<td x-text="sItem.area"></td>
							<td x-text="sItem.storeId"></td>
							<td x-text="sItem.storeName"></td>
							<td x-text="sItem.supervisor"></td>
							<!--td x-text="sItem.carNo"></td-->
							<template x-for="(desc, preDate) in dateConfig" :key="preDate">
								<td>
									<!--i x-show="sItem.dayStatus?.[preDate]?.['onBusiness'] ?? true" class="green-text fill">check_circle</i>
									<i x-show="!sItem.dayStatus?.[preDate]?.['onBusiness'] ?? true" class="red-text fill">block</i-->
									<i x-show="sItem.dayStatus?.[preDate]?.['onBusiness'] ?? true" class="green-text fa-solid fa-shop "></i>
									<i x-show="!sItem.dayStatus?.[preDate]?.['onBusiness'] ?? true" class="red-text fa-solid fa-shop-slash"></i>
									<span x-html="sItem.dayStatus?.[preDate]?.['desc'] ?? ''"></span>
									<i x-show="!sItem.dayStatus?.[preDate]?.['status'] ?? true" class="orange-text fill">warning</i>
								</td>
							</template>
						</tr>
					</template>
				</tbody>
			</table>
		</section>
	</div>	
</section>
		
@endsection