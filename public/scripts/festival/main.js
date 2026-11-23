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
	
	Alpine.data('statisticsStore', (store, detail) => ({
		store: {...store},
		
		init() { 
		},
		
		get filterStore() {
			const searchKeyword = Alpine.store('sales').filter.toLowerCase();
			
			const list = Object.values(this.store.data);
			
			const result = list.filter(store => 
				String(store.shopId || '').toLowerCase().includes(searchKeyword) ||
				String(store.areaName || '').toLowerCase().includes(searchKeyword) ||
				String(store.storeKey || '').toLowerCase().includes(searchKeyword) ||
				String(store.storeName || '').toLowerCase().includes(searchKeyword)
			);
			
			return result;
		},
	
    }));
	
	Alpine.data('storeDetail', () => ({
		detail: {
			storeKey: '',
			storeName: '',
			header: {},
			products: {},
		},
		
		init() { 
		},
		
		openDetail(eventData) {
			this.detail.storeKey 	= eventData.id;
			this.detail.storeName 	= eventData.name;
			this.detail.header 		= eventData.details.header;
			this.detail.products 	= eventData.details.data;
				
			ui('#salesDetail');
		},
	
    }));
});

