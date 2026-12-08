const settings = window.wc.wcSettings.getSetting( 'vanryx_data', {} );
const label = window.wp.htmlEntities.decodeEntities( settings.title ) || window.wp.i18n.__( 'Vanryx', 'vanryx-woocommerce' );
const Content = () => {
	return window.wp.element.createElement(
		'div',
		null,
		window.wp.element.createElement('img', {
			src: settings.icon,
			alt: 'Vanryx',
			style: { width: '32px', marginRight: '10px', verticalAlign: 'middle' }
		}),
		window.wp.htmlEntities.decodeEntities(settings.description || '')
	);
};
const Vanryx = {
	name: 'vanryx',
	label: label,
	content: window.wp.element.createElement( Content, null ),
	edit: window.wp.element.createElement( Content, null ),
	canMakePayment: () => true,
	ariaLabel: label,
	supports: {
		features: settings.supports,
	},
};
window.wc.wcBlocksRegistry.registerPaymentMethod( Vanryx );
