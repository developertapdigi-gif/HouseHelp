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

