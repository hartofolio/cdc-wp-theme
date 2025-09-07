//jQuery( function( $ ) {
	jQuery( '#the-list' ).on( 'click', 'a.editinline', function( e ) {
		e.preventDefault();
		var editTime = jQuery(this).data( 'edit-status' );
		inlineEditPost.revert();
		//$( '.generatewpeditstts' ).val( editTime ? editTime : '' );
		jQuery('.generatewpeditstts option').removeAttr('selected');
		jQuery('.generatewpeditstts option[value="'+editTime+'"]').attr('selected','selected');
	});
//});