@extends('layouts.app')
@use('App\Libraries\HelperLib')

@push('styles')
    <link href="{{ HelperLib::versionAsset('styles/festival/main.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ HelperLib::versionAsset('scripts/festival/main.js') }}" defer></script>
@endpush

@section('content')

<section x-data="passwordForm(@js($viewModel->storeList), @js($viewModel->factories), @js($viewModel->formAction), @js($viewModel->formData))" class="password-list container">
	<form method="post" action="" id="passwordForm" enctype="multipart/form-data" novalidate x-ref="passwordForm">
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
			
			<nav class="group">
				<button type="button" class="btn-search large left-round" @click="validate('query')">
					<i>search</i>
					<span>查詢</span>
				</button>
				<button type="button" class="small-round large orange white-text" @click="validate('setDefault')">
					<i>password</i>
					<span>設為預設密碼</span>
				</button>
			</nav>
			
			<template x-if="formData.exportAction">
				<a type="button" :href="`javascript:window.location.href='${formData.exportAction}'`" class="button red white-text large">
					<i>download_2</i>
					<span>匯出</span>
				</a>
			</template>
		</nav>
		<ul>
			<li class="red-text medium-text">預設密碼為【電話後4碼 + 4個a】</li>
		</ul>
	</form>
	
	<div class="space"></div>

	<div class="store-list">
		<section class="scrollbar" x-show="formData.exportAction">
			<table class="stripes">
				<caption x-text="`${factories[formData.factory]} ${Object.keys(storeList).length}家店`" class="align-left"></caption>
				<thead>
					<tr>
						<th>地區</th>
						<th>門店代碼</th>
						<th>門店名稱</th>
						<th>門店電話</th>
						<th>督導</th>
						<th>密碼</th>
					</tr>
				</thead>
				
				<tbody>
					<template x-for="(item, idx) in storeList" :key="idx">
						<tr>
							<td x-text="item.storeArea"></td>
							<td x-text="item.storeId"></td>
							<td x-text="item.storeName"></td>
							<td x-text="item.storePhone"></td>
							<td x-text="item.storeSupervisor"></td>
							<td x-text="item.storePassword"></td>
						</tr>
					</template>
				</tbody>
			</table>
		</section>
	</div>	
</section>
		
<!--  -->
@endsection