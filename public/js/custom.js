(function ($) {
  if(window.innerWidth < 767.98){
      $('#sidebar').addClass('active');
  }
  $(window).resize(function(){   
      if(window.innerWidth < 767.98){
          $('#sidebar').addClass('active');
      }
  });
  $('#sidebarCollapse').on('click', function () {
      $('#sidebar').toggleClass('active');
      $('#sidebarCollapse').toggleClass('mobile-collapse');
  });
})(jQuery);


$(window).resize(function(){

if(window.innerWidth < 991.98){
    $('#sidebar').addClass('active');
}


});
$(document).ready(function() {

    if(window.innerWidth < 991.98){
        $('#sidebar').addClass('active');
    }
   

    });