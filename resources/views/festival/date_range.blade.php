@extends('layouts.app')
@use('App\Libraries\HelperLib')

@push('styles')
	<!--link href="{{ asset('styles/festival/main.css') }}" rel="stylesheet"-->
@endpush

@push('scripts')
    <script src="{{ HelperLib::versionAsset('scripts/festival/main.js') }}" defer></script>
@endpush

@section('content')

<form x-data="dateRangeForm(@js($viewModel->dateRange))" action="{{route('festival.date_range.setting')}}" method="post" novalidate @submit.prevent="validate()">
	@csrf
	
	<section class="date-range-data container">
		<p class="red-border red-text"><i>udon</i> 有打勾表示資料庫已有設定(Table:BusinessDate)</p>
		<ul class="list border">
			<template x-for="(dateRange, businessDate) in list" :key="businessDate">
			<li>
				<label class="checkbox">
					<input type="checkbox" name="businessDate[]" :value="businessDate" x-model="setting">
					<span></span>
				</label>
				<div class="max">
					<h5 class="small bold" x-text="dateRange.vacaDate"></h5>
					<div><span x-text="businessDate"></span> <span x-text="dateRange.weekDay"></span></div>
				</div>
				<label></label>
			</li>
			</template>
		</ul>
		
		<div class="space"></div>
		<nav class="toolbar">
			<button type="submit" class="button btn-save btn-primary slow-ripple">更新</button>
			<!--button @click="reset() "type="button" class="button btn-cancel border slow-ripple">重置</button-->
		</nav>
	</section>
</form>

@endsection