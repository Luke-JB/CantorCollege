$(document).ready(function(){
    $(".showMore").click(function(){
        $(".moreContent").addClass("highlight");
        $(".moreContent").slideToggle("fast", "linear", function(){
        });
    });
    $(".showMore2").click(function(){
        $(".moreContent2").addClass("highlight");
        $(".moreContent2").slideToggle("fast", "linear", function(){
        });
    });
    $(".showMore3").click(function(){
        $(".moreContent3").addClass("highlight");
        $(".moreContent3").slideToggle("fast", "linear", function(){
        });
    });
});