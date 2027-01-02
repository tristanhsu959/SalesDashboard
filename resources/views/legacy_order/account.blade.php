@extends('layouts.app')
@use('App\Libraries\HelperLib')

@push('styles')
    <!--link href="{{ HelperLib::versionAsset('styles/festival/main.css') }}" rel="stylesheet"-->
@endpush

@push('scripts')
    <script src="{{ HelperLib::versionAsset('scripts/legacy_order/account.js') }}" defer></script>
@endpush

@section('content')

<section x-data="accountForm(@js($viewModel->accountList), @js($viewModel->factories), @js($viewModel->formAction), @js($viewModel->formData))" class="container">
	<form method="post" :action="formAction.search" enctype="multipart/form-data" novalidate @submit.prevent="search()" x-ref="accountForm">
		@csrf
		<input type="hidden" name="fieldFactory" value="" x-ref="fieldFactory">
		<input type="hidden" name="fieldId" value="" x-ref="fieldId">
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
			
			<button type="button" class="btn-search large light-blue white-text round" @click="search()">
				<i>search</i>
				<span>查詢</span>
			</button>
		</nav>
	</form>
	
	<div class="space"></div>
	
	<div class="account-list">
		<section class="scrollbar" x-show="Object.values(accountList).length > 0">
			<table class="stripes">
				<thead>
					<tr>
						<th>使用者帳號</th>
						<th>使用者名稱</th>
						<th>密碼更新日期</th>
						<th>設定</th>
					</tr>
				</thead>
				
				<tbody>
					<template x-for="(item, idx) in accountList" :key="idx">
						<tr>
							<td x-text="item.account"></td>
							<td x-text="item.name"></td>
							<td x-text="item.pwdUpdateTime"></td>
							<td>
								<button type="button" class="pink white-text round" @click="extension(formData.factory, item.id)">
									<i>password</i>
									<span>延期</span>
								</button>
							</td>
						</tr>
					</template>
				</tbody>
			</table>
		</section>
	</div>
</section>
		
<!--  -->
@endsection