/* JS */

document.addEventListener('alpine:init', () => {
	/*春節日期*/
	Alpine.data('dateRangeForm', (data) => ({
		list: {...data.list},
		setting: Object.values(data.setting),
		errors: new Set(),
		
		init() {
			
		},
		
		validate() {
			this.$store.app.isLoading = true;
			setTimeout(() => {
				ui('#searchPanel');
				this.$el.submit();
			}, 50);
		},
    }));
	
	/*春節菜單*/
	Alpine.data('productForm', (brands, factories, dateConfig) => ({
		dateConfig: {...dateConfig},
		brands: {...brands},
		factories: {...factories},
		isUpdate: false,
		uploadFileName: '',
		formData: {
			brand: 1,
			factory: [],
			dates: []
		},
		errors: new Set(),
		
		init() {
		},
		
		get factoryList(){
			return this.factories[this.formData.brand];
		},
		
		validateFile(event) {
			const file = event.target.files[0];
			
			if (! file)
			{
				this.errors.clear();
				return;
			}

			// 定義 .xlsx 的標準 MIME 類型
			const xlsxType = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
			
			if (file.type === xlsxType) 
				return true;
			else 
			{
				Alpine.store('toast').notify('上傳檔案格式須為Excel');
				event.target.value = ''; 
				this.uploadFileName = '';
				this.errors.clear();
			}
		},
		
		validateUpload(){
			this.errors.clear();
			
			if (this.$refs.fileInput.value == '')
				this.errors.add('uploadFile');
			
			if (this.formData.factory.length == 0)
			{
				this.errors.add('factory');
				Alpine.store('toast').notify('請勾選工廠');
			}
			
			if (this.formData.dates.length == 0)
			{
				this.errors.add('dates');
				Alpine.store('toast').notify('請勾選日期');
			}
			/* if (this.$refs.cols.value == '')
				this.errors.add('cols');
			
			if (! /^\d+$/.test(this.$refs.cols.value))
				this.errors.add('cols'); */
			
			/* if (! /^\d+:\d+:\d+$/.test(this.$refs.cols.value))
				this.errors.add('cols'); */
			
			if (this.errors.size == 0)
			{
				this.$store.app.isLoading = true;
				setTimeout(() => {
					ui('#uploadForm');
					this.$el.submit();
				}, 50);
			}
			else
				return false;
				
		},
		
		clearFileInput(){
			this.errors.clear();
			this.formData.factory = [];
			this.formData.dates = [];
			this.$refs.fileInput.value = '';
			this.uploadFileName = '';
			this.$refs.cols.value = '';
			ui(this.$refs.fileInput); //這樣才會refresh ui
		},
		
    }));
	
	/*春節車次備份*/
	Alpine.data('carBackupForm', (brands, factories) => ({
		brands: {...brands},
		factories: {...factories},
		isUpdate: false,
		uploadFileName: '',
		formData: {
			brand: 1,
			factory: '',
		},
		errors: new Set(),
		
		init() {
		},
		
		get factoryList(){
			return this.factories[this.formData.brand];
		},
		
		validateFile(event) {
			const file = event.target.files[0];
			
			if (! file)
			{
				this.errors.clear();
				return;
			}

			// 定義 .xlsx 的標準 MIME 類型
			const xlsxType = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
			
			if (file.type === xlsxType) 
				return true;
			else 
			{
				Alpine.store('toast').notify('上傳檔案格式須為Excel');
				event.target.value = ''; 
				this.uploadFileName = '';
				this.errors.clear();
			}
		},
		
		validateUpload(){
			this.errors.clear();
			
			if (this.$refs.fileInput.value == '')
				this.errors.add('uploadFile');
			
			if (this.formData.factory == '')
			{
				this.errors.add('factory');
				Alpine.store('toast').notify('請勾選工廠');
			}
			
			if (this.errors.size == 0)
			{
				this.$store.app.isLoading = true;
				setTimeout(() => {
					ui('#uploadForm');
					this.$el.submit();
				}, 50);
			}
			else
				return false;
				
		},
		
		clearFileInput(){
			this.errors.clear();
			this.formData.factory = [];
			this.$refs.fileInput.value = '';
			this.uploadFileName = '';
			this.$refs.cols.value = '';
			ui(this.$refs.fileInput); //這樣才會refresh ui
		},
		
    }))
	
	/*春節車次備份*/
	Alpine.data('carBackupList', (factories, carNoList, dateConfig) => ({
		factories: {...factories},
		carNoList: {...carNoList},
		dateConfig: {...dateConfig},
		
		activeTab:'TW_TP', 
		activeDate:'0',
		
		init() {
		},
		
		get factoryList(){
			return this.factories[this.formData.brand];
		},
		
		validateFile(event) {
			const file = event.target.files[0];
			
			if (! file)
			{
				this.errors.clear();
				return;
			}

			// 定義 .xlsx 的標準 MIME 類型
			const xlsxType = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
			
			if (file.type === xlsxType) 
				return true;
			else 
			{
				Alpine.store('toast').notify('上傳檔案格式須為Excel');
				event.target.value = ''; 
				this.uploadFileName = '';
				this.errors.clear();
			}
		},
		
		validateUpload(){
			this.errors.clear();
			
			if (this.$refs.fileInput.value == '')
				this.errors.add('uploadFile');
			
			if (this.formData.factory == '')
			{
				this.errors.add('factory');
				Alpine.store('toast').notify('請勾選工廠');
			}
			
			if (this.errors.size == 0)
			{
				this.$store.app.isLoading = true;
				setTimeout(() => {
					ui('#uploadForm');
					this.$el.submit();
				}, 50);
			}
			else
				return false;
				
		},
		
		clearFileInput(){
			this.errors.clear();
			this.formData.factory = [];
			this.$refs.fileInput.value = '';
			this.uploadFileName = '';
			this.$refs.cols.value = '';
			ui(this.$refs.fileInput); //這樣才會refresh ui
		},
		
    }))
	
	
	/*春節車次設定*/
	Alpine.data('carSetting', (carNoList, factories, dateConfig, formAction, formData) => ({
		factories: {...factories},
		carNoList: {...carNoList},
		dateConfig: {...dateConfig},
		formAction: {...formAction},
		
		formData: {...formData},
		activeTab:'TW_TP', 
		activeDate:'0',
		errors: new Set(),
		
		init() {
			this.activeTab = Object.keys(this.carNoList)[0];
		},
		
		get activeFactoryList(){
			const list = Object.fromEntries(Object.entries(this.factories).filter(([key]) => key in this.carNoList));
			return list;
		},
		
		validate(formAction){
			
			this.errors.clear();
			
			if (this.formData.date == '0')
			{
				this.errors.add('date');
				Alpine.store('toast').notify('請選擇日期');
				return false;
			}
			
			if (this.formData.factory == '')
			{
				this.errors.add('factory');
				Alpine.store('toast').notify('請勾選工廠');
				return false;
			}
			
			if (this.formAction[formAction] == '' || this.formAction[formAction] == undefined)
			{
				Alpine.store('toast').notify('Form action not set');
				return false;
			}
			
			if (this.errors.size == 0)
			{
				this.$refs.settingForm.action = this.formAction[formAction];
				this.$store.app.isLoading = true;
				setTimeout(() => {
					ui('#settingForm');
					this.$refs.settingForm.submit();
				}, 50);
			}
			else
				return false;
				
		},
		
		clearFileInput(){
			this.errors.clear();
			this.formData.date = '0';
			this.formData.factory = [];
		},
		
    }))
	
	/*春節總量預估*/
	Alpine.data('estimateForm', (estimates, factories, dateConfig, formData) => ({
		productList: {...(estimates?.productList ?? {})},
		dayEstimates: {...(estimates?.dayEstimates ?? {})},
		factories: {...factories},
		dateConfig: {...dateConfig},
		currentDate: formData.date,
		
		formData: {...formData},
		errors: new Set(),
		
		init() {
		},
		
		get dateList(){
			/* if (this.currentDate)
				return {0: this.currentDate};
			else */
				return Object.keys(this.dateConfig);
		},
		
		validate(){
			
			this.errors.clear();
			
			if (this.formData.factory == '')
			{
				this.errors.add('factory');
				Alpine.store('toast').notify('請勾選工廠');
				return false;
			}
			
			this.$store.app.isLoading = true;
			setTimeout(() => {
				ui('#estimateForm');
				this.$refs.estimateForm.submit();
			}, 50);
		},
    }))
	
	/*春節訂購狀態*/
	Alpine.data('statusForm', (storeList, factories, dateConfig, formData) => ({
		factories: {...factories},
		dateConfig: {...dateConfig},
		storeList: {...storeList},
		statusFilter: [],
		
		formData: {...formData},
		errors: new Set(),
		
		init() {
		},
		
		//先暫不用
		get filterStoreList(){
			return this.storeList;
			
			const keywords = Object.values(this.statusFilter || {});
			
			if (keywords.length == 0)
				return this.storeList;
			
			const storeList = Object.values(this.storeList || {});
			
			const result = storeList.filter(store => {
				const items = Object.values(store.dayStatus || {});
				const match = items.filter(item => keywords.includes(item.desc ?? ''));
				
				return match.length > 0;
			});
			 
			return result;
		},
		
		validate(){
			
			this.errors.clear();
			
			if (this.formData.factory == '')
			{
				this.errors.add('factory');
				Alpine.store('toast').notify('請勾選工廠');
				return false;
			}
			
			this.$store.app.isLoading = true;
			setTimeout(() => {
				ui('#statusForm');
				this.$refs.statusForm.submit();
			}, 50);
		},
    }))
	
	/*門店帳密*/
	Alpine.data('passwordForm', (storeList, factories, formAction, formData) => ({
		factories: {...factories},
		storeList: {...storeList},
		formAction: {...formAction},
		formData: {...formData},
		errors: new Set(),
		
		init() {
		},
		
		validate(action){
			
			this.errors.clear();
			
			if (this.formData.factory == '')
			{
				this.errors.add('factory');
				Alpine.store('toast').notify('請勾選工廠');
				return false;
			}
			
			if (action == 'query')
				this.$refs.passwordForm.action = this.formAction.query;
			else if (action == 'setDefault')
				this.$refs.passwordForm.action = this.formAction.default;
			
			this.$store.app.isLoading = true;
			
			setTimeout(() => {
				ui('#passwordForm');
				this.$refs.passwordForm.submit();
			}, 50);
		},
    }))
});

