$(document).ready(function(){
    $("#toggleSidebar").click(function(){
        $(".sidebar").toggleClass("closed");

        // تغيير اتجاه السهم
        if ($(".sidebar").hasClass("closed")) {
            $("#toggleSidebar").html("→");
        } else {
            $("#toggleSidebar").html("←");
        }
    });
});