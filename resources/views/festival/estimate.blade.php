@extends('layouts.app')
@use('App\Libraries\HelperLib')

@push('styles')
    <link href="{{ HelperLib::versionAsset('styles/festival/main.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ HelperLib::versionAsset('scripts/festival/main.js') }}" defer></script>
@endpush

@section('content')

<section x-data="estimateForm(@js($viewModel->estimates), @js($viewModel->factories), @js($viewModel->dateConfig), @js($viewModel->formData))" class="estimate-list container">
	<form method="post" action="{{route('festival.estimate.query')}}" id="estimateForm" enctype="multipart/form-data" novalidate @submit.prevent="validate()" x-ref="estimateForm">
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
					<span>匯出</span>
				</a>
			</template>
		</nav>
		<ul>
			<li class="red-text medium-text">尚未轉成正式訂單前，可在此查詢</li>
		</ul>
	</form>
	
	<div class="space"></div>

	<div class="estimate-data">
		<section class="scrollbar" x-show="!formData.exportAction">
			<blockquote class="red-text red-border blue-grey1">查無訂購資料</blockquote>
		</section>
		<section class="scrollbar" x-show="formData.exportAction">
			<table class="stripes">
				<thead>
					<tr>
						<th>產品代碼</th>
						<th>產品名稱</th>
						<template x-for="(date, key) in dateList" :key="date">
							<th x-text="date"></th>
						</template>
						<th>單位</th>
					</tr>
				</thead>
				
				<tbody>
					<template x-for="(pItem, pKey) in productList" :key="pKey">
						<tr>
							<td x-text="pItem.no"></td>
							<td x-text="pItem.name"></td>
							<template x-for="(preDate, key) in dateList" :key="preDate">
								<td x-html="dayEstimates[preDate]?.[pItem.no] ?? 0"></td>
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