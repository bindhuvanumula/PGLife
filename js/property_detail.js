$(document).ready(function(){
$(document).on("click", ".is-interested-image", function(){
var icon = $(this);
$.post("api/toggle_interested.php", { property_id: icon.attr("property_id") })
.done(function(response){
if(!response.status){ alert(response.message || "Unable to update shortlist."); return; }
icon.toggleClass("fas", response.is_interested);
icon.toggleClass("far", !response.is_interested);
icon.closest(".interested-container").find(".interested-user-count").text(response.interested_count);
})
.fail(function(xhr){
var response = xhr.responseJSON;
alert(response && response.message ? response.message : "Please log in to shortlist a property.");
});
});
$("#booking-form").on("submit",function(e){
e.preventDefault();
$.ajax({
url:"booking_submit.php",
type:"POST",
data:$(this).serialize(),
dataType:"json",
success:function(response){
if(response.status){
$("#booking-form").hide();
$("#booking-success").show();
}else{
alert(response.message);
}
},
error:function(xhr){
alert("Something went wrong. Please try again.");
}
});
});
});
