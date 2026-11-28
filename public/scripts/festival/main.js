/* JS */

document.addEventListener('alpine:init', () => {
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
	
	Alpine.data('carNoList', (factories, carNoList, dateConfig) => ({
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
	
	Alpine.data('carSetting', (factories, carNoList, dateConfig) => ({
		factories: {...factories},
		carNoList: {...carNoList},
		dateConfig: {...dateConfig},
		
		formData: {
			date: '0',
			factory: [],
		},
		activeTab:'TW_TP', 
		activeDate:'0',
		
		init() {
		},
		
		validate(){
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
	
	
	
	
	
	
});

