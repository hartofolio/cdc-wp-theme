(function($) {
    $.fn.goTo = function() {
        $('html, body').animate({
            scrollTop: $(this).offset().top + 'px'
        }, 400);
        return this; // for chaining...
    }
})(jQuery);

$(document).ready(function(){
	/*---------------
	REPEAT INPUTS
	----------------*/
    var maxGroup = 10;    
    //add more fields group
    $(".addMore").click(function(){
        if($('body').find('.fieldGroup').length < maxGroup){
            var fieldHTML = '<div class="form-group fieldGroup">'+$(".fieldGroupCopy").html()+'</div>';
            $('body').find('.fieldGroup:last').after(fieldHTML);
        }else{
            alert('Maximum '+maxGroup+' groups are allowed.');
        }
    });    
    //remove fields group
    $("body").on("click",".remove",function(){ 
        $(this).parents(".fieldGroup").remove();
    });
	
	/*---------------
	COUNT SHIPPING
	----------------*/
	$('#shippingCost').on('submit', function (e) {

		e.preventDefault();
		$('body').addClass('is_calculating');
		$.ajax({
			type: 'post',
			url: calculator,
			data: $('#shippingCost').serialize(),
			success: function (result) {
				$("#result").html(result);// display result from getResult.php
				//alert('success');
				$('#result').goTo();
				setTimeout($('body').removeClass('is_calculating'), 800);
			}
		});

	});
	
	/*---------------
	COUNT DISCOUNT
	----------------*/
	//$( '#discgo' ).click(function() {
	$('#discountCost').on('submit', function (e) {
		e.preventDefault();
		//$('body').addClass('is_calculating');
		var code = $('#discountCost > input[type="text"]').val();
		var subtotal = $('#discountCost > input[type="hidden"]').val();
		code = code.replace(/\s+/g, '');
		if(code != ''){
			hasils = new Array();
			$.ajax({
				type: 'post',
				//url: discount,
				//data: $('#discountCost').serialize(),
				data: {
					'action': code,
					'subtotal' : subtotal,
				},
				dataType: "json",
				success: function (hasil) {
					hasils = hasil;
					console.info(hasils);
					var err 		= hasil.error;
					var cleanErr	= $(err).text();
					var final_cost 	= hasil.finalcost;
					var msg 		= hasil.message;
					var ok 			= hasil.sukses;
					
					$('input#order_final_price').prop('readonly',false);
					$('input#order_final_price').attr('value', final_cost);
					$('input#order_final_price').prop('readonly',true);
					
					if(ok){ $('input#order_discount_code').attr('value', code); } else { $('input#order_discount_code').attr('value', ''); }					
					$('#pricing-message').html('<p>' + msg + '</p>');
					$("#disc-msg").html(err);// display result from getResult.php
					//alert(cleanErr);
				},
			});
		} else {
			alert('Enter Coupon Code');
		}
	});
	
});