/* JS */

document.addEventListener('alpine:init', () => {
	/*帳號*/
	Alpine.data('accountForm', (accountList, factories, formAction, formData) => ({
		accountList: {...accountList},
		factories: {...factories},
		formAction: {...formAction},
		formData: {...formData},
		
		errors: new Set(),
		
		init() {
		},
		
		search(){
			console.log(this.formData.factory);
			this.errors.clear();
			
			if (this.formData.factory == '')
			{
				this.errors.add('factory');
				Alpine.store('toast').notify('請勾選工廠');
				return false;
			}
			
			this.$refs.accountForm.action = this.formAction.search;
			this.$refs.fieldFactory.value = '';
			this.$refs.fieldId.value = '';
			this.$store.app.isLoading = true;
			
			setTimeout(() => {
				ui('#accountForm');
				this.$refs.accountForm.submit();
			}, 50);
		},
		
		extension(factory, id){
			this.errors.clear();
			
			this.$refs.accountForm.action = this.formAction.extension;
			this.$refs.fieldFactory.value = factory;
			this.$refs.fieldId.value = id;
			this.$store.app.isLoading = true;
			
			setTimeout(() => {
				ui('#accountForm');
				this.$refs.accountForm.submit();
			}, 50);
		},
    }))
});

