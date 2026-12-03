@extends('layouts.app')
@use('App\Libraries\HelperLib')

@push('styles')
    <link href="{{ HelperLib::versionAsset('styles/festival/main.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ HelperLib::versionAsset('scripts/festival/main.js') }}" defer></script>
@endpush

@section('content')

<section x-data="estimateForm(@js($viewModel->estimates), @js($viewModel->dateConfig), @js($viewModel->formData))" class="estimate-list container">
	<form method="post" action="{{route('festival.estimate.query')}}" id="estimateForm" enctype="multipart/form-data" novalidate @submit.prevent="validate()" x-ref="estimateForm">
		@csrf
		<nav class="group">
			<div class="field suffix border fill">
				<select name="queryDate" x-model="formData.date">
					<option value="0">全部</option>
					<template x-for="(config, date) in dateConfig">
						<option x-text="`${date} (${config.vacaDate})`" :value="date" :selected="date == formData.date"></option>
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
					<span>匯出</span>
				</a>
			</template>
		</nav>
	</form>
	
	<div class="space"></div>

	<div class="estimate-data">
		<section class="scrollbar" x-show="formData.exportAction">
			<table class="stripes">
				<thead>
					<tr>
						<th>產品代碼</th>
						<th>產品名稱</th>
						<template x-for="(desc, date) in dateConfig" :key="date">
							<th x-text="date"></th>
						</template>
						<th>單位</th>
					</tr>
				</thead>
				
				<tbody>
					<template x-for="(pItem, pKey) in estimates.productList" :key="pKey">
						<tr>
							<td x-text="pItem.productNo"></td>
							<td x-text="pItem.productName"></td>
							<template x-for="(desc, preDate) in dateConfig" :key="preDate">
								<td x-html="estimates.dateQty?.[preDate]?.[pItem.productNo] ?? 0"></td>
							</template>
							<td x-text="pItem.unit"></td>
						</tr>
					</template>
				</tbody>
			</table>
		</section>
	</div>	
</section>
		
<!--  -->
@endsection